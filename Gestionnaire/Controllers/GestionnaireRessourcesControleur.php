<?php
declare(strict_types=1);

namespace Prismelium\Controllers;

use Prismelium\Controleur;
use Prismelium\GardeGestionnaire;
use Prismelium\Models\GestionnaireRessourcesModele;
use PDOException;
use RuntimeException;

final class GestionnaireRessourcesControleur extends Controleur
{
    public function index(): void
    {
        $manager = GardeGestionnaire::requireManager();
        $teamId = filter_var($manager['Id_Equipe'] ?? null, FILTER_VALIDATE_INT);
        $teamId = $teamId !== false && $teamId > 0 ? (int) $teamId : 0;
        $searchTerm = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
        $model = new GestionnaireRessourcesModele();
        $actionError = '';

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
            if (!\csrf_is_valid($_POST['csrf_token'] ?? null)) {
                http_response_code(400);
                $actionError = 'La requête a expiré. Rechargez la page et réessayez.';
            } else {
                $action = $_POST['action'] ?? null;
                $resourceId = filter_var($_POST['resource_id'] ?? null, FILTER_VALIDATE_INT);
                try {
                    if ($action === 'create_resource') {
                        $values = $this->resourceValues($_POST, $actionError);
                        if ($values !== null) {
                            $model->create(...$values);
                            $this->redirect('index.php?page=gestionnaire-ressources&notice=created');
                        }
                    } elseif (in_array($action, ['update_resource', 'delete_resource'], true)) {
                        if ($resourceId === false || $resourceId < 1) {
                            http_response_code(400);
                            $actionError = 'La ressource sélectionnée est invalide.';
                        } elseif ($action === 'delete_resource') {
                            $model->delete((int) $resourceId);
                            $this->redirect('index.php?page=gestionnaire-ressources&notice=deleted');
                        } else {
                            $values = $this->resourceValues($_POST, $actionError);
                            if ($values !== null) {
                                $model->update((int) $resourceId, ...$values);
                                $this->redirect('index.php?page=gestionnaire-ressources&notice=updated');
                            }
                        }
                    } else {
                        http_response_code(400);
                        $actionError = 'L’action demandée est invalide.';
                    }
                } catch (PDOException $exception) {
                    error_log('Resource management failed: ' . $exception->getMessage());
                    $actionError = $action === 'delete_resource'
                        ? 'La ressource n’a pas pu être supprimée.'
                        : 'La ressource n’a pas pu être enregistrée.';
                } catch (RuntimeException $exception) {
                    $actionError = $exception->getMessage();
                }
            }
        }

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
            $model->listForTeam($teamId, $searchTerm)
        );

        $this->render('gestionnaire/Views/ressourcesView', [
            'resources' => $resources,
            'searchTerm' => $searchTerm,
            'actionError' => $actionError,
            'notice' => \lang_text(match ($_GET['notice'] ?? '') {
                'created' => 'Ressource ajoutée.',
                'updated' => 'Ressource mise à jour.',
                'deleted' => 'Ressource supprimée.',
                default => '',
            }),
            'csrfToken' => \csrf_token(),
        ]);
    }

    private function resourceValues(array $input, string &$error): ?array
    {
        $name = is_string($input['name'] ?? null) ? trim($input['name']) : '';
        $type = is_string($input['type'] ?? null) ? trim($input['type']) : '';
        $storage = is_string($input['storage'] ?? null) ? trim($input['storage']) : '';
        $weight = is_string($input['weight'] ?? null) ? trim($input['weight']) : '';
        $available = $input['available'] ?? null;

        if (preg_match('/\A.{1,50}\z/us', $name) !== 1 || preg_match('/\A.{1,50}\z/us', $type) !== 1) {
            $error = 'Le nom et le type sont obligatoires et doivent contenir au plus 50 caractères.';
            return null;
        }
        if ($storage !== '' && preg_match('/\A.{1,50}\z/us', $storage) !== 1) {
            $error = 'Le lieu de stockage ne peut pas dépasser 50 caractères.';
            return null;
        }
        if ($weight !== '' && preg_match('/\A\d{1,8}(?:\.\d{1,2})?\z/', $weight) !== 1) {
            $error = 'Le poids doit être positif et comporter au plus deux décimales.';
            return null;
        }
        if (!in_array($available, ['0', '1'], true)) {
            $error = 'L’état de disponibilité sélectionné est invalide.';
            return null;
        }

        return [
            $name,
            $type,
            $weight === '' ? null : $weight,
            $storage === '' ? null : $storage,
            $available === '1',
        ];
    }
}
