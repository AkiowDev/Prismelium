<?php
declare(strict_types=1);

namespace Prismelium\Controllers;

use DateTimeImmutable;
use Prismelium\Controleur;
use Prismelium\Models\MenuGestModele;

final class MenuGestController extends Controleur
{
    public function index(): void
    {
        $userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
        if ($userId === false || $userId < 1) {
            $this->redirect('index.php?page=connexion');
        }

        $model = new MenuGestModele();
        $user = $model->findUserById((int) $userId);
        if ($user === null) {
            session_unset();
            session_destroy();
            $this->redirect('index.php?page=connexion');
        }

        if ((int) $user['Id_Role'] !== 2) {
            http_response_code(403);
            exit(\lang_text('Cette page est réservée aux gestionnaires.'));
        }

        $_SESSION['user_role'] = 2;
        $_SESSION['theme_mode'] = $user['Mode_User'] === 'Sombre' ? 'Sombre' : 'Clair';
        $_SESSION['language_code'] = $user['Lang_Interface_User'] === 'EN' ? 'EN' : 'FR';

        $planningDays = [];
        $teamId = filter_var($user['Id_Equipe'], FILTER_VALIDATE_INT);
        if ($teamId !== false && $teamId > 0) {
            $dateFormat = 'd/m/Y';
            foreach ($model->getUpcomingPlanning((int) $teamId) as $day) {
                $date = new DateTimeImmutable((string) $day['Date_Ses']);
                $planningDays[] = [
                    'date' => $date->format($dateFormat),
                    'events' => (int) $day['SessionCount'],
                    'current' => $date->format('Y-m-d') === date('Y-m-d'),
                ];
            }
        }

        $this->render('menuGestView', [
            'user' => $user,
            'planningDays' => $planningDays,
        ]);
    }
}
