<?php
declare(strict_types=1);

namespace Prismelium\Controllers;

use Prismelium\Controleur;
use Prismelium\GardeGestionnaire;
use Prismelium\Models\GestionnaireRessourcesModele;

final class GestionnaireRessourcesControleur extends Controleur
{
    public function index(): void
    {
        $manager = GardeGestionnaire::requireManager();
        $teamId = filter_var($manager['Id_Equipe'] ?? null, FILTER_VALIDATE_INT);
        $teamId = $teamId !== false && $teamId > 0 ? (int) $teamId : 0;
        $searchTerm = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');

        $resources = array_map(
            static function (array $resource): array {
                $experimentNames = trim((string) ($resource['ExperimentNames'] ?? ''));
                $available = (bool) $resource['Dispo_Res'];

                return [
                    'id' => (int) $resource['Id_Res'],
                    'name' => (string) $resource['Nom_Res'],
                    'type' => (string) $resource['Type_Res'],
                    'weight' => $resource['Poids_Res'] === null ? null : (string) $resource['Poids_Res'],
                    'storage' => trim((string) ($resource['Stockage_Res'] ?? '')),
                    'usage' => $experimentNames !== ''
                        ? $experimentNames
                        : \lang_text($available ? 'LIBRE' : 'Indisponible'),
                ];
            },
            (new GestionnaireRessourcesModele())->listForTeam($teamId, $searchTerm)
        );

        $this->render('gestionnaire/Views/ressourcesView', [
            'resources' => $resources,
            'searchTerm' => $searchTerm,
        ]);
    }
}
