<?php
declare(strict_types=1);

namespace Prismelium\Models;

use DateTimeImmutable;
use PDO;
use RuntimeException;

final class GestionPlanningModele
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? \prismelium_pdo();
    }

    public function experimentsForTeam(int $teamId): array
    {
        $query = $this->pdo->prepare(
            "SELECT Id_Exp, Nom_Exp, Date_Debut_Exp, Date_Fin_Exp
             FROM EXPERIMENTATION
             WHERE Id_Equipe = :team_id AND Statut_Exp <> 'Archivée'
             ORDER BY Date_Debut_Exp DESC, Id_Exp DESC"
        );
        $query->execute(['team_id' => $teamId]);

        return $query->fetchAll();
    }

    public function sessionsForWeek(
        int $teamId,
        int $experimentId,
        DateTimeImmutable $weekStart
    ): array {
        $weekEnd = $weekStart->modify('+8 days');
        $query = $this->pdo->prepare(
            'SELECT s.Id_Ses, s.Date_Ses, s.Debut_Ses, s.Fin_Ses,
                    s.Statut_Ses, s.Nb_Place_Max, e.Nom_Exp
             FROM `SESSION` s
             INNER JOIN EXPERIMENTATION e ON e.Id_Exp = s.Id_Exp
             WHERE e.Id_Equipe = :team_id
               AND e.Id_Exp = :experiment_id
               AND s.Date_Ses >= :week_start
               AND s.Date_Ses < :week_end
             ORDER BY s.Date_Ses, s.Debut_Ses, s.Id_Ses'
        );
        $query->execute([
            'team_id' => $teamId,
            'experiment_id' => $experimentId,
            'week_start' => $weekStart->format('Y-m-d'),
            'week_end' => $weekEnd->format('Y-m-d'),
        ]);

        return $query->fetchAll();
    }

    public function findSessionForTeam(int $sessionId, int $teamId): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT s.Id_Ses, s.Id_Exp, s.Date_Ses, s.Debut_Ses, s.Fin_Ses,
                    s.Statut_Ses, s.Nb_Place_Max
             FROM `SESSION` s
             INNER JOIN EXPERIMENTATION e ON e.Id_Exp = s.Id_Exp
             WHERE s.Id_Ses = :session_id AND e.Id_Equipe = :team_id'
        );
        $query->execute(['session_id' => $sessionId, 'team_id' => $teamId]);
        $session = $query->fetch();

        return $session ?: null;
    }

    public function createSession(
        int $teamId,
        int $experimentId,
        string $date,
        string $startTime,
        string $endTime,
        int $maxPlaces
    ): void {
        $query = $this->pdo->prepare(
            "INSERT INTO `SESSION`
                (Date_Ses, Debut_Ses, Fin_Ses, Statut_Ses, Nb_Place_Max, Id_Exp)
             SELECT :session_date, :start_time, :end_time, 'En attente', :max_places, Id_Exp
             FROM EXPERIMENTATION
             WHERE Id_Exp = :experiment_id
               AND Id_Equipe = :team_id
               AND Statut_Exp <> 'Archivée'"
        );
        $query->execute([
            'session_date' => $date,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'max_places' => $maxPlaces,
            'experiment_id' => $experimentId,
            'team_id' => $teamId,
        ]);
        if ($query->rowCount() !== 1) {
            throw new RuntimeException('Cette expérimentation n’est plus accessible.');
        }
    }

    public function updateSession(
        int $teamId,
        int $experimentId,
        int $sessionId,
        string $date,
        string $startTime,
        string $endTime,
        int $maxPlaces
    ): void {
        $session = $this->findSessionForTeam($sessionId, $teamId);
        if ($session === null || (int) $session['Id_Exp'] !== $experimentId) {
            throw new RuntimeException('Cette séance n’est plus accessible.');
        }

        $query = $this->pdo->prepare(
            'SELECT COUNT(*) FROM INSCRIPTION WHERE Id_Ses = :session_id'
        );
        $query->execute(['session_id' => $sessionId]);
        if ($maxPlaces < (int) $query->fetchColumn()) {
            throw new RuntimeException('Le nombre de places ne peut pas être inférieur aux inscriptions déjà reçues.');
        }

        $query = $this->pdo->prepare(
            'UPDATE `SESSION` s
             INNER JOIN EXPERIMENTATION e ON e.Id_Exp = s.Id_Exp
             SET s.Date_Ses = :session_date,
                 s.Debut_Ses = :start_time,
                 s.Fin_Ses = :end_time,
                 s.Nb_Place_Max = :max_places
             WHERE s.Id_Ses = :session_id
               AND e.Id_Equipe = :team_id
               AND e.Id_Exp = :experiment_id'
        );
        $query->execute([
            'session_date' => $date,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'max_places' => $maxPlaces,
            'session_id' => $sessionId,
            'team_id' => $teamId,
            'experiment_id' => $experimentId,
        ]);
        $updatedSession = $query->rowCount() === 0
            ? $this->findSessionForTeam($sessionId, $teamId)
            : $session;
        if ($updatedSession === null || (int) $updatedSession['Id_Exp'] !== $experimentId) {
            throw new RuntimeException('Cette séance n’est plus accessible.');
        }
    }

    public function deleteSession(int $teamId, int $experimentId, int $sessionId): void
    {
        $query = $this->pdo->prepare(
            'DELETE s
             FROM `SESSION` s
             INNER JOIN EXPERIMENTATION e ON e.Id_Exp = s.Id_Exp
             WHERE s.Id_Ses = :session_id
               AND e.Id_Equipe = :team_id
               AND e.Id_Exp = :experiment_id'
        );
        $query->execute([
            'session_id' => $sessionId,
            'team_id' => $teamId,
            'experiment_id' => $experimentId,
        ]);
        if ($query->rowCount() !== 1) {
            throw new RuntimeException('Cette séance n’est plus accessible.');
        }
    }
}
