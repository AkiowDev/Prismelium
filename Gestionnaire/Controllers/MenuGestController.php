<?php
declare(strict_types=1);

namespace Prismelium\Controllers;

use DateTimeImmutable;
use Prismelium\Controleur;
use Prismelium\GardeGestionnaire;
use Prismelium\Models\MenuGestModele;

final class MenuGestController extends Controleur
{
    public function index(): void
    {
        $user = GardeGestionnaire::requireManager();
        $model = new MenuGestModele();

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

        $this->render('gestionnaire/Views/menuGestView', [
            'user' => $user,
            'planningDays' => $planningDays,
        ]);
    }
}
