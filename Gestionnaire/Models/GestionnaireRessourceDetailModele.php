<?php
declare(strict_types=1);

namespace Prismelium\Models;

use PDO;
use RuntimeException;
use Throwable;

final class GestionnaireRessourceDetailModele
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? \prismelium_pdo();
    }

    public function findResource(int $resourceId): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT Id_Res, Nom_Res, Dispo_Res, Type_Res, Poids_Res, Stockage_Res
             FROM RESSOURCE
             WHERE Id_Res = :resource_id'
        );
        $query->execute(['resource_id' => $resourceId]);
        $resource = $query->fetch();

        return $resource === false ? null : $resource;
    }

    public function experimentsForTeam(int $teamId): array
    {
        $query = $this->pdo->prepare(
            'SELECT Id_Exp, Nom_Exp, Statut_Exp
             FROM EXPERIMENTATION
             WHERE Id_Equipe = :team_id
             ORDER BY Date_Debut_Exp DESC, Id_Exp DESC'
        );
        $query->execute(['team_id' => $teamId]);

        return $query->fetchAll();
    }

    public function findExperimentForTeam(int $teamId, int $experimentId): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT Id_Exp, Nom_Exp, Statut_Exp
             FROM EXPERIMENTATION
             WHERE Id_Equipe = :team_id AND Id_Exp = :experiment_id'
        );
        $query->execute([
            'team_id' => $teamId,
            'experiment_id' => $experimentId,
        ]);
        $experiment = $query->fetch();

        return $experiment === false ? null : $experiment;
    }

    public function associatedExperiments(int $teamId, int $resourceId): array
    {
        $query = $this->pdo->prepare(
            'SELECT e.Id_Exp, e.Nom_Exp, COUNT(DISTINCT s.Id_Ses) AS SessionCount
             FROM RESERVATION rs
             INNER JOIN `SESSION` s ON s.Id_Ses = rs.Id_Ses
             INNER JOIN EXPERIMENTATION e ON e.Id_Exp = s.Id_Exp
             WHERE rs.Id_Res = :resource_id AND e.Id_Equipe = :team_id
             GROUP BY e.Id_Exp, e.Nom_Exp
             ORDER BY e.Nom_Exp'
        );
        $query->execute([
            'resource_id' => $resourceId,
            'team_id' => $teamId,
        ]);

        return $query->fetchAll();
    }

    public function sessionsForExperiment(int $teamId, int $resourceId, int $experimentId): array
    {
        $query = $this->pdo->prepare(
            'SELECT s.Id_Ses, s.Date_Ses, s.Debut_Ses, s.Fin_Ses, s.Statut_Ses, s.Nb_Place_Max,
                    CASE WHEN rs.Id_Res IS NULL THEN 0 ELSE 1 END AS IsReserved
             FROM EXPERIMENTATION e
             INNER JOIN `SESSION` s ON s.Id_Exp = e.Id_Exp
             LEFT JOIN RESERVATION rs
                    ON rs.Id_Ses = s.Id_Ses AND rs.Id_Res = :resource_id
             WHERE e.Id_Equipe = :team_id AND e.Id_Exp = :experiment_id
             ORDER BY s.Date_Ses, s.Debut_Ses, s.Id_Ses'
        );
        $query->execute([
            'resource_id' => $resourceId,
            'team_id' => $teamId,
            'experiment_id' => $experimentId,
        ]);

        return $query->fetchAll();
    }

    public function saveSessionReservations(
        int $teamId,
        int $resourceId,
        int $experimentId,
        array $selectedSessionIds
    ): void {
        $this->pdo->beginTransaction();
        try {
            $resource = $this->pdo->prepare(
                'SELECT Dispo_Res FROM RESSOURCE WHERE Id_Res = :resource_id FOR UPDATE'
            );
            $resource->execute(['resource_id' => $resourceId]);
            $resourceAvailability = $resource->fetchColumn();
            if ($resourceAvailability === false) {
                throw new RuntimeException('Cette ressource est introuvable.');
            }

            $experiment = $this->findExperimentForTeam($teamId, $experimentId);
            if ($experiment === null) {
                throw new RuntimeException('Cette expérimentation n’est pas accessible.');
            }

            $sessionQuery = $this->pdo->prepare(
                'SELECT s.Id_Ses
                 FROM `SESSION` s
                 INNER JOIN EXPERIMENTATION e ON e.Id_Exp = s.Id_Exp
                 WHERE e.Id_Equipe = :team_id AND e.Id_Exp = :experiment_id
                 FOR UPDATE'
            );
            $sessionQuery->execute([
                'team_id' => $teamId,
                'experiment_id' => $experimentId,
            ]);
            $availableSessionIds = array_map('intval', $sessionQuery->fetchAll(PDO::FETCH_COLUMN));
            $validSessionIds = array_fill_keys($availableSessionIds, true);
            $selectedSessionIds = array_values(array_unique(array_map('intval', $selectedSessionIds)));

            foreach ($selectedSessionIds as $sessionId) {
                if (!isset($validSessionIds[$sessionId])) {
                    throw new RuntimeException('Une séance sélectionnée n’appartient pas à cette expérimentation.');
                }
            }
            if (!(bool) $resourceAvailability && $selectedSessionIds !== []) {
                throw new RuntimeException('Une ressource indisponible ne peut pas être réservée.');
            }

            $delete = $this->pdo->prepare(
                'DELETE rs
                 FROM RESERVATION rs
                 INNER JOIN `SESSION` s ON s.Id_Ses = rs.Id_Ses
                 INNER JOIN EXPERIMENTATION e ON e.Id_Exp = s.Id_Exp
                 WHERE rs.Id_Res = :resource_id
                   AND e.Id_Equipe = :team_id
                   AND e.Id_Exp = :experiment_id'
            );
            $delete->execute([
                'resource_id' => $resourceId,
                'team_id' => $teamId,
                'experiment_id' => $experimentId,
            ]);

            $insert = $this->pdo->prepare(
                'INSERT INTO RESERVATION (Id_Res, Id_Ses) VALUES (:resource_id, :session_id)'
            );
            foreach ($selectedSessionIds as $sessionId) {
                $insert->execute([
                    'resource_id' => $resourceId,
                    'session_id' => $sessionId,
                ]);
            }

            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }
}
