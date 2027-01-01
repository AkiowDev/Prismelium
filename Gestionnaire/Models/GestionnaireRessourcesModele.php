<?php
declare(strict_types=1);

namespace Prismelium\Models;

use PDO;

final class GestionnaireRessourcesModele
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? \prismelium_pdo();
    }

    public function listForTeam(int $teamId, string $searchTerm): array
    {
        $query = $this->pdo->prepare(
            "SELECT r.Id_Res, r.Nom_Res, r.Dispo_Res, r.Type_Res, r.Poids_Res,
                    r.Stockage_Res,
                    GROUP_CONCAT(DISTINCT e.Nom_Exp ORDER BY e.Nom_Exp SEPARATOR ', ') AS ExperimentNames
             FROM RESSOURCE r
             LEFT JOIN RESERVATION rs ON rs.Id_Res = r.Id_Res
             LEFT JOIN `SESSION` s ON s.Id_Ses = rs.Id_Ses
             LEFT JOIN EXPERIMENTATION e
                    ON e.Id_Exp = s.Id_Exp AND e.Id_Equipe = :team_id
             WHERE r.Nom_Res LIKE :search_name
                OR r.Type_Res LIKE :search_type
                OR COALESCE(r.Stockage_Res, '') LIKE :search_storage
             GROUP BY r.Id_Res, r.Nom_Res, r.Dispo_Res, r.Type_Res,
                      r.Poids_Res, r.Stockage_Res
             ORDER BY r.Nom_Res"
        );
        $search = '%' . $searchTerm . '%';
        $query->execute([
            'team_id' => $teamId,
            'search_name' => $search,
            'search_type' => $search,
            'search_storage' => $search,
        ]);

        return $query->fetchAll();
    }
}
