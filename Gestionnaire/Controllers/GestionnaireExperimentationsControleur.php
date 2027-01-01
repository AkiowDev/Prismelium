<?php
declare(strict_types=1);

namespace Prismelium\Controllers;

use DateTimeImmutable;
use Prismelium\Controleur;
use Prismelium\GardeGestionnaire;
use Prismelium\Models\GestionnaireExperimentationsModele;

final class GestionnaireExperimentationsControleur extends Controleur
{
    public function index(): void
    {
        $manager = GardeGestionnaire::requireManager();
        $searchTerm = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
        $teamId = filter_var($manager['Id_Equipe'], FILTER_VALIDATE_INT);
        $experiments = $teamId !== false && $teamId > 0
            ? (new GestionnaireExperimentationsModele())->listForTeam((int) $teamId, $searchTerm)
            : [];

        $this->render('gestionnaire/Views/experimentationsView', [
            'experiments' => $experiments,
            'searchTerm' => $searchTerm,
        ]);
    }

    public function detail(): void
    {
        $manager = GardeGestionnaire::requireManager();
        $teamId = filter_var($manager['Id_Equipe'] ?? null, FILTER_VALIDATE_INT);
        $experimentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($teamId === false || $teamId < 1 || $experimentId === false || $experimentId < 1) {
            http_response_code(404);
            exit(\lang_text('Expérimentation introuvable.'));
        }

        $model = new GestionnaireExperimentationsModele();
        $experiment = $model->findForTeam((int) $teamId, (int) $experimentId);
        if ($experiment === null) {
            http_response_code(404);
            exit(\lang_text('Expérimentation introuvable.'));
        }

        $experiment['Date_Debut_Exp'] = (new DateTimeImmutable((string) $experiment['Date_Debut_Exp']))->format('d/m/Y');
        $experiment['Date_Fin_Exp'] = (new DateTimeImmutable((string) $experiment['Date_Fin_Exp']))->format('d/m/Y');

        $participants = array_map(
            static function (array $participant): array {
                $status = (string) $participant['Statut_Insc'];
                return [
                    'name' => trim((string) $participant['Prenom_User'] . ' ' . (string) $participant['Nom_User']),
                    'status' => $status === 'Validee'
                        ? \lang_text('Validé')
                        : ($status === 'Refusee' ? \lang_text('Refusé') : \lang_text('En attente')),
                    'approved' => $status === 'Validee',
                ];
            },
            $model->participantsForTeam((int) $teamId, (int) $experimentId)
        );

        $resources = array_map(
            static fn (array $resource): array => [
                'name' => (string) $resource['Nom_Res'],
                'type' => (string) $resource['Type_Res'],
            ],
            $model->resourcesForTeam((int) $teamId, (int) $experimentId)
        );

        $this->render('gestionnaire/Views/experimentationDetailView', [
            'experiment' => $experiment,
            'participants' => $participants,
            'resources' => $resources,
        ]);
    }

    public function participants(): void
    {
        $manager = GardeGestionnaire::requireManager();
        $teamId = filter_var($manager['Id_Equipe'] ?? null, FILTER_VALIDATE_INT);
        $experimentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($teamId === false || $teamId < 1 || $experimentId === false || $experimentId < 1) {
            http_response_code(404);
            exit(\lang_text('Expérimentation introuvable.'));
        }

        $model = new GestionnaireExperimentationsModele();
        $experiment = $model->findForTeam((int) $teamId, (int) $experimentId);
        if ($experiment === null) {
            http_response_code(404);
            exit(\lang_text('Expérimentation introuvable.'));
        }

        $searchTerm = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
        $participants = array_map(
            static function (array $participant): array {
                $status = (string) $participant['Statut_Insc'];
                return [
                    'name' => trim((string) $participant['Prenom_User'] . ' ' . (string) $participant['Nom_User']),
                    'description' => trim((string) ($participant['Desc_User'] ?? '')),
                    'status' => $status === 'Validee'
                        ? \lang_text('Validé')
                        : ($status === 'Refusee' ? \lang_text('Refusé') : \lang_text('En attente')),
                    'date' => (new DateTimeImmutable((string) $participant['Date_Demande']))->format('d/m/Y'),
                ];
            },
            $model->participantsForTeam((int) $teamId, (int) $experimentId, $searchTerm)
        );

        $this->render('gestionnaire/Views/participantsExperimentationView', [
            'experiment' => $experiment,
            'experimentId' => (int) $experimentId,
            'participants' => $participants,
            'searchTerm' => $searchTerm,
        ]);
    }

    public function resources(): void
    {
        $manager = GardeGestionnaire::requireManager();
        $teamId = filter_var($manager['Id_Equipe'] ?? null, FILTER_VALIDATE_INT);
        $experimentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        if ($teamId === false || $teamId < 1 || $experimentId === false || $experimentId < 1) {
            http_response_code(404);
            exit(\lang_text('Expérimentation introuvable.'));
        }

        $model = new GestionnaireExperimentationsModele();
        $experiment = $model->findForTeam((int) $teamId, (int) $experimentId);
        if ($experiment === null) {
            http_response_code(404);
            exit(\lang_text('Expérimentation introuvable.'));
        }

        $searchTerm = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
        $resources = array_map(
            static fn (array $resource): array => [
                'name' => (string) $resource['Nom_Res'],
                'type' => (string) $resource['Type_Res'],
                'weight' => $resource['Poids_Res'] === null ? null : (string) $resource['Poids_Res'],
                'storage' => trim((string) ($resource['Stockage_Res'] ?? '')),
                'sessionCount' => (int) $resource['SessionCount'],
            ],
            $model->resourcesForTeam((int) $teamId, (int) $experimentId, $searchTerm)
        );

        $this->render('gestionnaire/Views/ressourcesExperimentationView', [
            'experiment' => $experiment,
            'experimentId' => (int) $experimentId,
            'resources' => $resources,
            'searchTerm' => $searchTerm,
        ]);
    }
}
