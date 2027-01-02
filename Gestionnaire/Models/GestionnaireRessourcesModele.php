<?php
declare(strict_types=1);

namespace Prismelium\Models;

use PDO;
use RuntimeException;
use Throwable;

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

    public function create(
        string $name,
        string $type,
        ?string $weight,
        ?string $storage,
        bool $available
    ): void {
        $query = $this->pdo->prepare(
            'INSERT INTO RESSOURCE (Nom_Res, Dispo_Res, Type_Res, Poids_Res, Stockage_Res)
             VALUES (:name, :available, :type, :weight, :storage)'
        );
        $query->execute([
            'name' => $name,
            'available' => $available ? 1 : 0,
            'type' => $type,
            'weight' => $weight,
            'storage' => $storage,
        ]);
    }

    public function update(
        int $resourceId,
        string $name,
        string $type,
        ?string $weight,
        ?string $storage,
        bool $available
    ): void {
        $query = $this->pdo->prepare(
            'UPDATE RESSOURCE
             SET Nom_Res = :name,
                 Dispo_Res = :available,
                 Type_Res = :type,
                 Poids_Res = :weight,
                 Stockage_Res = :storage
             WHERE Id_Res = :resource_id'
        );
        $query->execute([
            'name' => $name,
            'available' => $available ? 1 : 0,
            'type' => $type,
            'weight' => $weight,
            'storage' => $storage,
            'resource_id' => $resourceId,
        ]);
        if ($query->rowCount() === 0 && !$this->exists($resourceId)) {
            throw new RuntimeException('Cette ressource est introuvable.');
        }
    }

    public function delete(int $resourceId): void
    {
        $this->pdo->beginTransaction();
        try {
            $resource = $this->pdo->prepare(
                'SELECT Id_Res FROM RESSOURCE WHERE Id_Res = :resource_id FOR UPDATE'
            );
            $resource->execute(['resource_id' => $resourceId]);
            if ($resource->fetchColumn() === false) {
                throw new RuntimeException('Cette ressource est introuvable.');
            }

            $reservations = $this->pdo->prepare(
                'SELECT COUNT(*) FROM RESERVATION WHERE Id_Res = :resource_id'
            );
            $reservations->execute(['resource_id' => $resourceId]);
            if ((int) $reservations->fetchColumn() > 0) {
                throw new RuntimeException(
                    'Cette ressource est encore réservée. Retirez d’abord ses réservations.'
                );
            }

            $delete = $this->pdo->prepare(
                'DELETE FROM RESSOURCE WHERE Id_Res = :resource_id'
            );
            $delete->execute(['resource_id' => $resourceId]);
            $this->pdo->commit();
        } catch (Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $exception;
        }
    }

    private function exists(int $resourceId): bool
    {
        $query = $this->pdo->prepare(
            'SELECT 1 FROM RESSOURCE WHERE Id_Res = :resource_id'
        );
        $query->execute(['resource_id' => $resourceId]);

        return $query->fetchColumn() !== false;
    }
}
