<?php
declare(strict_types=1);

namespace Prismelium\Models;

use PDO;

final class MenuGestModele
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? \prismelium_pdo();
    }

    public function findUserById(int $userId): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT Id_User, Nom_User, Prenom_User, Id_Equipe, Id_Role, Mode_User, Lang_Interface_User
             FROM UTILISATEUR
             WHERE Id_User = :user_id'
        );
        $query->execute(['user_id' => $userId]);
        $user = $query->fetch();

        return $user ?: null;
    }

    public function getUpcomingPlanning(int $teamId): array
    {
        $query = $this->pdo->prepare(
            'SELECT s.Date_Ses, COUNT(*) AS SessionCount
             FROM `SESSION` s
             INNER JOIN EXPERIMENTATION e ON e.Id_Exp = s.Id_Exp
             WHERE e.Id_Equipe = :team_id
               AND s.Date_Ses >= CURRENT_DATE
             GROUP BY s.Date_Ses
             ORDER BY s.Date_Ses
             LIMIT 4'
        );
        $query->execute(['team_id' => $teamId]);

        return $query->fetchAll();
    }
}
