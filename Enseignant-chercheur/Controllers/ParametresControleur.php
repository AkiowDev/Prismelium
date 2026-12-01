<?php
declare(strict_types=1);

namespace Prismelium\Controllers;

use PDOException;
use Prismelium\Controleur;
use Prismelium\Models\UtilisateurModele;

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
        $_SESSION['theme_mode'] = $user['Mode_User'] === 'Sombre' ? 'Sombre' : 'Clair';
        $_SESSION['language_code'] = $user['Lang_Interface_User'] === 'EN' ? 'EN' : 'FR';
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
            } else {
                if (!in_array((int) $user['Id_Role'], [1, 3], true)) {
                    http_response_code(403);
                    $error = 'Le mode d’affichage n’est pas disponible pour ce compte.';
                    $this->render('parametres/liste', [
                        'themeMode' => $_SESSION['theme_mode'],
                        'languageCode' => $_SESSION['language_code'],
                        'csrfToken' => \csrf_token(),
                        'actionError' => $error,
                        'notice' => $notice,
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
        ]);
    }
}
