<?php
declare(strict_types=1);

namespace Prismelium\Models;

use DateTimeImmutable;
use PDO;

final class GestionnairePlanningModele
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? \prismelium_pdo();
    }

    public function experimentsForTeam(int $teamId): array
    {
        $query = $this->pdo->prepare(
            'SELECT Id_Exp, Nom_Exp
             FROM EXPERIMENTATION
             WHERE Id_Equipe = :team_id
             ORDER BY Nom_Exp, Id_Exp'
        );
        $query->execute(['team_id' => $teamId]);

        return $query->fetchAll();
    }

    public function sessionsForWeek(
        int $teamId,
        DateTimeImmutable $weekStart,
        ?int $experimentId = null
    ): array {
        $weekEnd = $weekStart->modify('+6 days');
        $sql = 'SELECT s.Id_Ses, s.Id_Exp, s.Date_Ses, s.Debut_Ses, s.Fin_Ses,
                       s.Statut_Ses, e.Nom_Exp
                FROM `SESSION` s
                INNER JOIN EXPERIMENTATION e ON e.Id_Exp = s.Id_Exp
                WHERE e.Id_Equipe = :team_id
                  AND s.Date_Ses >= :week_start
                  AND s.Date_Ses < :week_end';
        $parameters = [
            'team_id' => $teamId,
            'week_start' => $weekStart->format('Y-m-d'),
            'week_end' => $weekEnd->format('Y-m-d'),
        ];

        if ($experimentId !== null) {
            $sql .= ' AND e.Id_Exp = :experiment_id';
            $parameters['experiment_id'] = $experimentId;
        }

        $sql .= ' ORDER BY s.Date_Ses, s.Debut_Ses, e.Nom_Exp, s.Id_Ses';
        $query = $this->pdo->prepare($sql);
        $query->execute($parameters);

        return $query->fetchAll();
    }
}
