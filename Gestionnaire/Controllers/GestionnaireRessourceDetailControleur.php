<?php
declare(strict_types=1);

namespace Prismelium\Controllers;

use DateTimeImmutable;
use PDOException;
use Prismelium\Controleur;
use Prismelium\GardeGestionnaire;
use Prismelium\Models\GestionnaireRessourceDetailModele;
use RuntimeException;

final class GestionnaireRessourceDetailControleur extends Controleur
{
    public function index(): void
    {
        $manager = GardeGestionnaire::requireManager();
        $teamId = filter_var($manager['Id_Equipe'] ?? null, FILTER_VALIDATE_INT);
        $resourceId = filter_var($_GET['id'] ?? $_POST['resource_id'] ?? null, FILTER_VALIDATE_INT);
        if ($teamId === false || $teamId < 1 || $resourceId === false || $resourceId < 1) {
            http_response_code(404);
            exit(\lang_text('Ressource introuvable.'));
        }

        $model = new GestionnaireRessourceDetailModele();
        $resource = $model->findResource((int) $resourceId);
        if ($resource === null) {
            http_response_code(404);
            exit(\lang_text('Ressource introuvable.'));
        }

        $actionError = '';
        $notice = '';
        $selectedExperimentId = filter_var(
            $_GET['experiment_id'] ?? $_POST['experiment_id'] ?? null,
            FILTER_VALIDATE_INT
        );
        if (
            ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST'
            && array_key_exists('experiment_id', $_GET)
            && ($selectedExperimentId === false || $selectedExperimentId < 1)
        ) {
            http_response_code(400);
            $actionError = 'La sélection de l’expérimentation est invalide.';
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            $selectedExperimentId = filter_var($_POST['experiment_id'] ?? null, FILTER_VALIDATE_INT);
            if (!\csrf_is_valid($_POST['csrf_token'] ?? null)) {
                http_response_code(400);
                $actionError = 'La requête a expiré. Rechargez la page et réessayez.';
            } elseif (!is_string($_POST['action'] ?? null) || $_POST['action'] !== 'save_sessions') {
                http_response_code(400);
                $actionError = 'L’action demandée est invalide.';
            } elseif ($selectedExperimentId === false || $selectedExperimentId < 1) {
                http_response_code(400);
                $actionError = 'Sélectionnez une expérimentation.';
            } else {
                $submittedSessions = $_POST['session_ids'] ?? [];
                if (!is_array($submittedSessions)) {
                    http_response_code(400);
                    $actionError = 'La sélection des séances est invalide.';
                } else {
                    $sessionIds = [];
                    foreach ($submittedSessions as $sessionId) {
                        $validSessionId = filter_var($sessionId, FILTER_VALIDATE_INT);
                        if ($validSessionId === false || $validSessionId < 1) {
                            http_response_code(400);
                            $actionError = 'La sélection des séances est invalide.';
                            break;
                        }
                        $sessionIds[] = (int) $validSessionId;
                    }
                    if ($actionError === '') {
                        try {
                            $model->saveSessionReservations(
                                (int) $teamId,
                                (int) $resourceId,
                                (int) $selectedExperimentId,
                                $sessionIds
                            );
                            $this->redirect(
                                'index.php?page=gestionnaire-ressource-detail&id=' . (int) $resourceId
                                . '&experiment_id=' . (int) $selectedExperimentId . '&notice=saved'
                            );
                        } catch (PDOException $exception) {
                            error_log('Resource session assignment failed: ' . $exception->getMessage());
                            $actionError = 'Les réservations de la ressource n’ont pas pu être enregistrées.';
                        } catch (RuntimeException $exception) {
                            $actionError = $exception->getMessage();
                        }
                    }
                }
            }
        }

        $experiments = $model->experimentsForTeam((int) $teamId);
        $selectedExperiment = null;
        $sessions = [];
        if ($selectedExperimentId !== false && $selectedExperimentId !== null && $selectedExperimentId > 0) {
            $selectedExperiment = $model->findExperimentForTeam((int) $teamId, (int) $selectedExperimentId);
            if ($selectedExperiment === null) {
                if ($actionError === '') {
                    http_response_code(404);
                    exit(\lang_text('Expérimentation introuvable.'));
                }
            } else {
                $sessions = array_map(
                    static function (array $session): array {
                        return [
                            'id' => (int) $session['Id_Ses'],
                            'date' => (new DateTimeImmutable((string) $session['Date_Ses']))->format('d/m/Y'),
                            'start' => substr((string) $session['Debut_Ses'], 0, 5),
                            'end' => substr((string) $session['Fin_Ses'], 0, 5),
                            'status' => (string) $session['Statut_Ses'],
                            'reserved' => (bool) $session['IsReserved'],
                        ];
                    },
                    $model->sessionsForExperiment(
                        (int) $teamId,
                        (int) $resourceId,
                        (int) $selectedExperimentId
                    )
                );
            }
        }

        $notice = (($_GET['notice'] ?? '') === 'saved')
            ? \lang_text('Les réservations ont été mises à jour.')
            : '';

        $this->render('gestionnaire/Views/ressourceDetailView', [
            'resource' => [
                'id' => (int) $resource['Id_Res'],
                'name' => (string) $resource['Nom_Res'],
                'type' => (string) $resource['Type_Res'],
                'weight' => $resource['Poids_Res'] === null ? null : (string) $resource['Poids_Res'],
                'storage' => trim((string) ($resource['Stockage_Res'] ?? '')),
                'available' => (bool) $resource['Dispo_Res'],
            ],
            'experiments' => $experiments,
            'associatedExperiments' => $model->associatedExperiments((int) $teamId, (int) $resourceId),
            'selectedExperiment' => $selectedExperiment,
            'sessions' => $sessions,
            'actionError' => $actionError,
            'notice' => $notice,
            'csrfToken' => \csrf_token(),
        ]);
    }
}
