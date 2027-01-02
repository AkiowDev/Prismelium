<?php
declare(strict_types=1);

namespace Prismelium\Controllers;

use PDOException;
use Prismelium\Controleur;
use Prismelium\Models\UtilisateurModele;
use RuntimeException;

final class ParametresControleur extends Controleur
{
    public function index(): void
    {
        $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if ($userId === false || $userId < 1) {
            $this->redirect('index.php?page=connexion');
        }

        $model = new UtilisateurModele();
        $user = $model->findUserById((int) $userId);
        if ($user === null) {
            session_unset();
            session_destroy();
            $this->redirect('index.php?page=connexion');
        }

        $_SESSION['user_role'] = (int) $user['Id_Role'];
        $_SESSION['user_first_name'] = (string) $user['Prenom_User'];
        $_SESSION['user_last_name'] = (string) $user['Nom_User'];
        $_SESSION['theme_mode'] = $user['Mode_User'] === 'Sombre' ? 'Sombre' : 'Clair';
        $_SESSION['language_code'] = $user['Lang_Interface_User'] === 'EN' ? 'EN' : 'FR';
        $roles = $model->listRoles();
        $teams = $model->listTeams();
        $profileValues = [
            'email' => (string) $user['Mail_User'],
            'firstName' => (string) $user['Prenom_User'],
            'lastName' => (string) $user['Nom_User'],
            'roleId' => (int) $user['Id_Role'],
            'teamId' => $user['Id_Equipe'] === null ? null : (int) $user['Id_Equipe'],
        ];
        $error = '';
        $notice = is_string($_GET['notice'] ?? null) ? $_GET['notice'] : '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!\csrf_is_valid($_POST['csrf_token'] ?? null)) {
                http_response_code(400);
                $error = 'La requête a expiré. Rechargez la page et réessayez.';
            } elseif (array_key_exists('language_code', $_POST)) {
                $languageCode = $_POST['language_code'];
                if (!is_string($languageCode) || !in_array($languageCode, ['FR', 'EN'], true)) {
                    http_response_code(400);
                    $error = 'Choisissez une langue valide.';
                } else {
                    try {
                        $model->updateLanguageCode((int) $user['Id_User'], $languageCode);
                        $_SESSION['language_code'] = $languageCode;
                        $this->redirect('index.php?page=parametres&notice=language_saved');
                    } catch (PDOException $exception) {
                        error_log('User language preference update failed: ' . $exception->getMessage());
                        $error = 'La langue n’a pas pu être enregistrée. Réessayez.';
                    }
                }
            } elseif (array_key_exists('account_profile', $_POST)) {
                $email = is_string($_POST['account_email'] ?? null)
                    ? trim($_POST['account_email'])
                    : '';
                $firstName = is_string($_POST['first_name'] ?? null)
                    ? trim($_POST['first_name'])
                    : '';
                $lastName = is_string($_POST['last_name'] ?? null)
                    ? trim($_POST['last_name'])
                    : '';
                $rawRoleId = $_POST['role_id'] ?? null;
                $roleId = is_string($rawRoleId) || is_int($rawRoleId)
                    ? filter_var($rawRoleId, FILTER_VALIDATE_INT)
                    : false;
                $rawTeamId = $_POST['team_id'] ?? null;
                $teamSelectionValid = is_string($rawTeamId) || is_int($rawTeamId);
                $teamId = null;
                if ($teamSelectionValid && $rawTeamId !== '') {
                    $validatedTeamId = filter_var($rawTeamId, FILTER_VALIDATE_INT);
                    if ($validatedTeamId === false || $validatedTeamId < 1) {
                        $teamSelectionValid = false;
                    } else {
                        $teamId = (int) $validatedTeamId;
                    }
                }
                $passwordFieldsValid = is_string($_POST['new_password'] ?? null)
                    && is_string($_POST['password_confirmation'] ?? null);
                $newPassword = is_string($_POST['new_password'] ?? null)
                    ? $_POST['new_password']
                    : '';
                $passwordConfirmation = is_string($_POST['password_confirmation'] ?? null)
                    ? $_POST['password_confirmation']
                    : '';
                $roleIds = array_map(
                    static fn (array $availableRole): int => (int) $availableRole['Id_Role'],
                    $roles
                );
                $teamIds = array_map(
                    static fn (array $availableTeam): int => (int) $availableTeam['Id_Equipe'],
                    $teams
                );

                $profileValues = [
                    'email' => $email,
                    'firstName' => $firstName,
                    'lastName' => $lastName,
                    'roleId' => $roleId === false ? (int) $user['Id_Role'] : (int) $roleId,
                    'teamId' => $teamSelectionValid
                        ? $teamId
                        : ($user['Id_Equipe'] === null ? null : (int) $user['Id_Equipe']),
                ];

                if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || strlen($email) > 100) {
                    $error = 'Cette adresse électronique est invalide.';
                } elseif ($firstName === ''
                    || mb_strlen($firstName, 'UTF-8') > 50
                    || $lastName === ''
                    || mb_strlen($lastName, 'UTF-8') > 50) {
                    $error = 'Le prénom et le nom doivent contenir entre 1 et 50 caractères.';
                } elseif ($roleId === false || !in_array((int) $roleId, $roleIds, true)) {
                    $error = 'Choisissez un rôle valide.';
                } elseif (!$teamSelectionValid || ($teamId !== null && !in_array($teamId, $teamIds, true))) {
                    $error = 'Choisissez une équipe valide.';
                } elseif (!$passwordFieldsValid) {
                    $error = 'Le nouveau mot de passe est invalide.';
                } elseif ($newPassword !== $passwordConfirmation) {
                    $error = 'Les deux mots de passe ne correspondent pas.';
                } elseif ($newPassword !== '' && (strlen($newPassword) < 8 || strlen($newPassword) > 72)) {
                    $error = 'Le mot de passe doit contenir entre 8 et 72 octets.';
                } else {
                    try {
                        $model->updateAccount(
                            (int) $user['Id_User'],
                            $email,
                            $firstName,
                            $lastName,
                            (int) $roleId,
                            $teamId,
                            $newPassword === '' ? null : $newPassword
                        );
                        session_regenerate_id(true);
                        $_SESSION['user_mail'] = $email;
                        $_SESSION['user_role'] = (int) $roleId;
                        $_SESSION['user_first_name'] = $firstName;
                        $_SESSION['user_last_name'] = $lastName;
                        $this->redirect('index.php?page=parametres&notice=account_saved');
                    } catch (RuntimeException $exception) {
                        $error = $exception->getMessage();
                    } catch (PDOException $exception) {
                        if ((int) ($exception->errorInfo[1] ?? 0) === 1062) {
                            $error = 'Cette adresse électronique est déjà utilisée.';
                        } else {
                            error_log('User account update failed: ' . $exception->getMessage());
                            $error = 'Le profil n’a pas pu être enregistré. Réessayez.';
                        }
                    }
                }
            } else {
                if (!in_array((int) $user['Id_Role'], [1, 2, 3], true)) {
                    http_response_code(403);
                    $error = 'Le mode d’affichage n’est pas disponible pour ce compte.';
                    $this->render('parametres/liste', [
                        'themeMode' => $_SESSION['theme_mode'],
                        'languageCode' => $_SESSION['language_code'],
                        'csrfToken' => \csrf_token(),
                        'actionError' => $error,
                        'notice' => $notice,
                        'profileValues' => $profileValues,
                        'roles' => $roles,
                        'teams' => $teams,
                    ]);
                    return;
                }

                $mode = $_POST['theme_mode'] ?? null;
                if (!is_string($mode) || !in_array($mode, ['Clair', 'Sombre'], true)) {
                    http_response_code(400);
                    $error = 'Choisissez un mode d’affichage valide.';
                } else {
                    try {
                        $model->updateThemeMode((int) $user['Id_User'], $mode);
                        $_SESSION['theme_mode'] = $mode;
                        $this->redirect('index.php?page=parametres&notice=saved');
                    } catch (PDOException $exception) {
                        error_log('User appearance preference update failed: ' . $exception->getMessage());
                        $error = 'Le mode d’affichage n’a pas pu être enregistré. Réessayez.';
                    }
                }
            }
        }

        $this->render('parametres/liste', [
            'themeMode' => is_string($_SESSION['theme_mode'] ?? null)
                ? $_SESSION['theme_mode']
                : 'Clair',
            'languageCode' => is_string($_SESSION['language_code'] ?? null)
                ? $_SESSION['language_code']
                : 'FR',
            'csrfToken' => \csrf_token(),
            'actionError' => $error,
            'notice' => $notice,
            'profileValues' => $profileValues,
            'roles' => $roles,
            'teams' => $teams,
        ]);
    }
}
