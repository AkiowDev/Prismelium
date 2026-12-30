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
            'SELECT Id_User, Nom_User, Prenom_User, Mail_User, Id_Role, Id_Equipe, Mode_User, Lang_Interface_User
             FROM UTILISATEUR
             WHERE Id_User = :user_id'
        );
        $query->execute(['user_id' => $userId]);
        $user = $query->fetch();

        return $user ?: null;
    }

    public function listRoles(): array
    {
        return $this->pdo
            ->query('SELECT Id_Role, Nom_Role FROM ROLE ORDER BY Id_Role')
            ->fetchAll();
    }

    public function listTeams(): array
    {
        return $this->pdo
            ->query('SELECT Id_Equipe, Nom_Equipe FROM EQUIPE ORDER BY Nom_Equipe, Id_Equipe')
            ->fetchAll();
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

    public function updateAccount(
        int $userId,
        string $email,
        string $firstName,
        string $lastName,
        int $roleId,
        ?int $teamId,
        ?string $newPassword
    ): void {
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 100) {
            throw new RuntimeException('Cette adresse électronique est invalide.');
        }
        if ($firstName === ''
            || mb_strlen($firstName, 'UTF-8') > 50
            || $lastName === ''
            || mb_strlen($lastName, 'UTF-8') > 50) {
            throw new RuntimeException('Le prénom et le nom doivent contenir entre 1 et 50 caractères.');
        }

        $role = $this->pdo->prepare('SELECT 1 FROM ROLE WHERE Id_Role = :role_id');
        $role->execute(['role_id' => $roleId]);
        if ($role->fetchColumn() === false) {
            throw new RuntimeException('Choisissez un rôle valide.');
        }

        if ($teamId !== null) {
            $team = $this->pdo->prepare('SELECT 1 FROM EQUIPE WHERE Id_Equipe = :team_id');
            $team->execute(['team_id' => $teamId]);
            if ($team->fetchColumn() === false) {
                throw new RuntimeException('Choisissez une équipe valide.');
            }
        }

        if ($newPassword !== null && (strlen($newPassword) < 8 || strlen($newPassword) > 72)) {
            throw new RuntimeException('Le mot de passe doit contenir entre 8 et 72 octets.');
        }

        $existingEmail = $this->pdo->prepare(
            'SELECT 1 FROM UTILISATEUR WHERE Mail_User = :email AND Id_User <> :user_id'
        );
        $existingEmail->execute(['email' => $email, 'user_id' => $userId]);
        if ($existingEmail->fetchColumn() !== false) {
            throw new RuntimeException('Cette adresse électronique est déjà utilisée.');
        }

        $sql = 'UPDATE UTILISATEUR
                SET Mail_User = :email,
                    Prenom_User = :first_name,
                    Nom_User = :last_name,
                    Id_Role = :role_id,
                    Id_Equipe = :team_id';
        $parameters = [
            'email' => $email,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'role_id' => $roleId,
            'team_id' => $teamId,
            'user_id' => $userId,
        ];

        if ($newPassword !== null) {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            if ($passwordHash === false) {
                throw new RuntimeException('Le mot de passe n’a pas pu être enregistré.');
            }
            $sql .= ', Mdp_User = :password_hash';
            $parameters['password_hash'] = $passwordHash;
        }

        $sql .= ' WHERE Id_User = :user_id';
        $query = $this->pdo->prepare($sql);
        $query->execute($parameters);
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
