<?php
declare(strict_types=1);

namespace Prismelium\Models;

use PDO;
use RuntimeException;

final class UtilisateurModele
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? \prismelium_pdo();
    }

    public function findResearcherById(int $userId): ?array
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

    public function findUserById(int $userId): ?array
    {
        $query = $this->pdo->prepare(
            'SELECT Id_User, Id_Role, Id_Equipe, Mode_User, Lang_Interface_User
             FROM UTILISATEUR
             WHERE Id_User = :user_id'
        );
        $query->execute(['user_id' => $userId]);
        $user = $query->fetch();

        return $user ?: null;
    }

    public function updateThemeMode(int $userId, string $mode): void
    {
        if (!in_array($mode, ['Clair', 'Sombre'], true)) {
            throw new RuntimeException('Le mode d’affichage sélectionné est invalide.');
        }

        $query = $this->pdo->prepare(
            'UPDATE UTILISATEUR
             SET Mode_User = :mode
             WHERE Id_User = :user_id'
        );
        $query->execute([
            'mode' => $mode,
            'user_id' => $userId,
        ]);
    }

    public function updateLanguageCode(int $userId, string $languageCode): void
    {
        if (!in_array($languageCode, ['FR', 'EN'], true)) {
            throw new RuntimeException('The selected language is invalid.');
        }

        $query = $this->pdo->prepare(
            'UPDATE UTILISATEUR
             SET Lang_Interface_User = :language_code
             WHERE Id_User = :user_id'
        );
        $query->execute([
            'language_code' => $languageCode,
            'user_id' => $userId,
        ]);
    }
}
