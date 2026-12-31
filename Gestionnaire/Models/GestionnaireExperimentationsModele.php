<?php
declare(strict_types=1);

namespace Prismelium\Models;

use PDO;

final class GestionnaireExperimentationsModele
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? \prismelium_pdo();
    }

    public function listForTeam(int $teamId, string $searchTerm): array
    {
        $query = $this->pdo->prepare(
            "SELECT e.Id_Exp, e.Nom_Exp
             FROM EXPERIMENTATION e
             WHERE e.Id_Equipe = :team_id
               AND e.Nom_Exp LIKE :search
               AND e.Statut_Exp <> 'Archivée'
             ORDER BY e.Date_Debut_Exp DESC, e.Id_Exp DESC"
        );
        $query->execute([
            'team_id' => $teamId,
            'search' => '%' . $searchTerm . '%',
        ]);

        return $query->fetchAll();
    }

    public function findForTeam(int $teamId, int $experimentId): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT e.Id_Exp, e.Nom_Exp, e.Desc_Exp, e.Date_Debut_Exp, e.Date_Fin_Exp,
                    e.Statut_Exp, eq.Nom_Equipe
             FROM EXPERIMENTATION e
             INNER JOIN EQUIPE eq ON eq.Id_Equipe = e.Id_Equipe
             WHERE e.Id_Equipe = :team_id AND e.Id_Exp = :experiment_id'
        );
        $query->execute([
            'team_id' => $teamId,
            'experiment_id' => $experimentId,
        ]);
        $experiment = $query->fetch();

        return $experiment === false ? null : $experiment;
    }

    public function participantsForTeam(int $teamId, int $experimentId): array
    {
        $query = $this->pdo->prepare(
            "SELECT u.Id_User, u.Nom_User, u.Prenom_User,
                    CASE
                        WHEN MAX(i.Statut_Insc = 'Validee') = 1 THEN 'Validee'
                        WHEN MAX(i.Statut_Insc IN ('En attente', 'Attente gestionnaire')) = 1 THEN 'En attente'
                        ELSE 'Refusee'
                    END AS Statut_Insc
             FROM EXPERIMENTATION e
             INNER JOIN `SESSION` s ON s.Id_Exp = e.Id_Exp
             INNER JOIN INSCRIPTION i ON i.Id_Ses = s.Id_Ses
             INNER JOIN UTILISATEUR u ON u.Id_User = i.Id_User
             WHERE e.Id_Equipe = :team_id AND e.Id_Exp = :experiment_id
             GROUP BY u.Id_User, u.Nom_User, u.Prenom_User
             ORDER BY u.Nom_User, u.Prenom_User"
        );
        $query->execute([
            'team_id' => $teamId,
            'experiment_id' => $experimentId,
        ]);

        return $query->fetchAll();
    }

    public function resourcesForTeam(int $teamId, int $experimentId): array
    {
        $query = $this->pdo->prepare(
            'SELECT DISTINCT r.Id_Res, r.Nom_Res, r.Type_Res
             FROM EXPERIMENTATION e
             INNER JOIN `SESSION` s ON s.Id_Exp = e.Id_Exp
            INNER JOIN RESERVATION rs ON rs.Id_Ses = s.Id_Ses
            INNER JOIN RESSOURCE r ON r.Id_Res = rs.Id_Res
             WHERE e.Id_Equipe = :team_id AND e.Id_Exp = :experiment_id
             ORDER BY r.Nom_Res'
        );
        $query->execute([
            'team_id' => $teamId,
            'experiment_id' => $experimentId,
        ]);

        return $query->fetchAll();
    }
}
