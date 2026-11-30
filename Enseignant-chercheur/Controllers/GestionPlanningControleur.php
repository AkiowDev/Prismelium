<?php
declare(strict_types=1);

namespace Prismelium\Controllers;

use DateTimeImmutable;
use PDOException;
use Prismelium\Controleur;
use Prismelium\GardeEnseignantChercheur;
use Prismelium\Models\GestionPlanningModele;
use RuntimeException;

final class GestionPlanningControleur extends Controleur
{
    private const VISIBLE_START_MINUTES = 8 * 60;
    private const VISIBLE_END_MINUTES = 22 * 60;
    private const PIXELS_PER_HOUR = 50;

    public function index(): void
    {
        $researcher = GardeEnseignantChercheur::requireResearcher();
        $teamId = (int) $researcher['Id_Equipe'];
        $model = new GestionPlanningModele();
        $experiments = $model->experimentsForTeam($teamId);
        $method = (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $rawExperimentId = $method === 'POST'
            ? ($_POST['experiment_id'] ?? null)
            : ($_GET['experiment_id'] ?? null);
        $selectedExperimentId = $this->parsePositiveId($rawExperimentId);
        $actionError = '';

        if ($rawExperimentId === null && $experiments !== []) {
            $selectedExperimentId = (int) $experiments[0]['Id_Exp'];
        } elseif ($rawExperimentId !== null && $selectedExperimentId === null) {
            http_response_code(400);
            $actionError = 'L’expérimentation sélectionnée est invalide.';
        }

        $selectedExperiment = null;
        if ($selectedExperimentId !== null) {
            foreach ($experiments as $experiment) {
                if ((int) $experiment['Id_Exp'] === $selectedExperimentId) {
                    $selectedExperiment = $experiment;
                    break;
                }
            }
            if ($selectedExperiment === null) {
                http_response_code(404);
                exit(\lang_text('Expérimentation introuvable pour votre équipe.'));
            }
        }

        $rawWeek = $method === 'POST'
            ? ($_POST['week_start'] ?? null)
            : ($_GET['week'] ?? null);
        $weekStart = $this->parseWeekStart($rawWeek);
        if ($rawWeek !== null && $weekStart === null) {
            http_response_code(400);
            $actionError = 'La semaine sélectionnée est invalide.';
            $weekStart = $this->currentWeekStart();
        } elseif ($weekStart === null) {
            $weekStart = $this->currentWeekStart();
        }

        $formValues = [
            'date' => '',
            'start_time' => '',
            'end_time' => '',
            'max_places' => '',
        ];
        $selectedSessionId = null;

        if ($method === 'POST') {
            if (!\csrf_is_valid($_POST['csrf_token'] ?? null)) {
                http_response_code(400);
                $actionError = 'La requête a expiré. Rechargez la page et réessayez.';
            } elseif ($actionError === '') {
                $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
                $formValues = [
                    'date' => is_string($_POST['date'] ?? null) ? trim($_POST['date']) : '',
                    'start_time' => is_string($_POST['start_time'] ?? null) ? trim($_POST['start_time']) : '',
                    'end_time' => is_string($_POST['end_time'] ?? null) ? trim($_POST['end_time']) : '',
                    'max_places' => is_string($_POST['max_places'] ?? null) ? trim($_POST['max_places']) : '',
                ];
                $selectedSessionId = $this->parsePositiveId($_POST['session_id'] ?? null);

                if ($selectedExperiment === null) {
                    $actionError = 'Sélectionnez une expérimentation avant de gérer ses séances.';
                } elseif (!in_array($action, ['add', 'update', 'delete'], true)) {
                    http_response_code(400);
                    $actionError = 'L’action demandée est invalide.';
                } else {
                    try {
                        $redirectWeek = $weekStart;
                        if ($action === 'delete') {
                            $session = $this->requireSelectedSession(
                                $model,
                                $teamId,
                                (int) $selectedExperiment['Id_Exp'],
                                $selectedSessionId
                            );
                            $model->deleteSession($teamId, (int) $selectedExperiment['Id_Exp'], (int) $session['Id_Ses']);
                        } else {
                            $values = $this->validateSessionForm($formValues, $selectedExperiment);
                            $redirectWeek = (new DateTimeImmutable($values['date']))->modify('monday this week');
                            if ($action === 'add') {
                                $model->createSession(
                                    $teamId,
                                    (int) $selectedExperiment['Id_Exp'],
                                    $values['date'],
                                    $values['start_time'],
                                    $values['end_time'],
                                    $values['max_places']
                                );
                            } else {
                                $session = $this->requireSelectedSession(
                                    $model,
                                    $teamId,
                                    (int) $selectedExperiment['Id_Exp'],
                                    $selectedSessionId
                                );
                                $model->updateSession(
                                    $teamId,
                                    (int) $selectedExperiment['Id_Exp'],
                                    (int) $session['Id_Ses'],
                                    $values['date'],
                                    $values['start_time'],
                                    $values['end_time'],
                                    $values['max_places']
                                );
                            }
                        }

                        $notice = [
                            'add' => 'created',
                            'update' => 'updated',
                            'delete' => 'deleted',
                        ][$action];
                        $this->redirect('index.php?' . http_build_query([
                            'page' => 'planning',
                            'experiment_id' => (int) $selectedExperiment['Id_Exp'],
                            'week' => $redirectWeek->format('Y-m-d'),
                            'notice' => $notice,
                        ]));
                    } catch (RuntimeException $exception) {
                        $actionError = $exception->getMessage();
                    } catch (PDOException $exception) {
                        error_log('Planning management action failed: ' . $exception->getMessage());
                        $actionError = $action === 'delete' && $exception->getCode() === '23000'
                            ? 'Cette séance ne peut pas être supprimée car des inscriptions ou des ressources y sont liées.'
                            : 'La séance n’a pas pu être enregistrée. Vérifiez les données puis réessayez.';
                    }
                }
            }
        } elseif (isset($_GET['session_id'])) {
            $selectedSessionId = $this->parsePositiveId($_GET['session_id']);
            if ($selectedSessionId === null || $selectedExperiment === null) {
                http_response_code(400);
                $actionError = 'La séance sélectionnée est invalide.';
                $selectedSessionId = null;
            } else {
                $session = $model->findSessionForTeam($selectedSessionId, $teamId);
                if ($session === null || (int) $session['Id_Exp'] !== (int) $selectedExperiment['Id_Exp']) {
                    http_response_code(404);
                    exit(\lang_text('Séance introuvable pour cette expérimentation.'));
                }
                $formValues = $this->sessionFormValues($session);
            }
        }

        $days = $this->buildDays($weekStart);
        $sessions = $selectedExperiment === null
            ? []
            : $model->sessionsForWeek($teamId, (int) $selectedExperiment['Id_Exp'], $weekStart);
        $sessionsByDate = [];
        foreach ($days as $day) {
            $sessionsByDate[$day['date']] = [];
        }
        foreach ($sessions as $session) {
            $date = (string) $session['Date_Ses'];
            if (!isset($sessionsByDate[$date])) {
                continue;
            }
            $sessionsByDate[$date][] = $this->formatCalendarSession($session);
        }
        foreach ($days as &$day) {
            $day['sessions'] = $sessionsByDate[$day['date']];
        }
        unset($day);

        $this->render('planning/liste', [
            'experiments' => $experiments,
            'selectedExperiment' => $selectedExperiment,
            'selectedExperimentId' => $selectedExperimentId,
            'weekStart' => $weekStart,
            'days' => $days,
            'formValues' => $formValues,
            'selectedSessionId' => $selectedSessionId,
            'actionError' => $actionError,
            'notice' => is_string($_GET['notice'] ?? null) ? $_GET['notice'] : '',
            'csrfToken' => \csrf_token(),
        ]);
    }

    private function parsePositiveId(mixed $value): ?int
    {
        if (!is_string($value) && !is_int($value)) {
            return null;
        }
        $id = filter_var($value, FILTER_VALIDATE_INT);

        return $id !== false && $id > 0 ? (int) $id : null;
    }

    private function parseWeekStart(mixed $value): ?DateTimeImmutable
    {
        if (!is_string($value)) {
            return null;
        }
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);
        if ($date === false || $date->format('Y-m-d') !== $value) {
            return null;
        }

        return $date->modify('monday this week');
    }

    private function currentWeekStart(): DateTimeImmutable
    {
        return (new DateTimeImmutable('today'))->modify('monday this week');
    }

    private function buildDays(DateTimeImmutable $weekStart): array
    {
        $days = [];
        for ($offset = 0; count($days) < 6; $offset++) {
            $date = $weekStart->modify('+' . $offset . ' days');
            if ((int) $date->format('N') > 5) {
                continue;
            }
            $days[] = [
                'date' => $date->format('Y-m-d'),
                'weekday' => $date->format('D'),
                'label' => $date->format('d/m'),
                'sessions' => [],
            ];
        }

        return $days;
    }

    private function formatCalendarSession(array $session): array
    {
        $startTime = substr((string) $session['Debut_Ses'], 0, 5);
        $endTime = substr((string) $session['Fin_Ses'], 0, 5);
        $startMinutes = $this->timeInMinutes($startTime);
        $endMinutes = $this->timeInMinutes($endTime);
        $visibleStart = max(self::VISIBLE_START_MINUTES, $startMinutes);
        $visibleEnd = min(self::VISIBLE_END_MINUTES, $endMinutes);
        $outsideHours = $visibleEnd <= $visibleStart;
        $top = $outsideHours
            ? ($endMinutes <= self::VISIBLE_START_MINUTES ? 2 : 650)
            : max(2, (int) round(($visibleStart - self::VISIBLE_START_MINUTES) * self::PIXELS_PER_HOUR / 60) + 2);
        $height = $outsideHours
            ? 42
            : max(42, (int) round(($visibleEnd - $visibleStart) * self::PIXELS_PER_HOUR / 60) - 4);
        $status = trim((string) $session['Statut_Ses']);
        $normalizedStatus = strtolower(str_replace(['é', 'è'], 'e', $status));

        if (in_array($normalizedStatus, ['en attente', 'a valider'], true)) {
            $statusLabel = 'À valider';
            $statusClass = 'pending';
        } elseif (in_array($normalizedStatus, ['planifiee', 'validee', 'valide'], true)) {
            $statusLabel = 'Validé';
            $statusClass = 'confirmed';
        } else {
            $statusLabel = $status;
            $statusClass = 'confirmed';
        }

        return [
            'id' => (int) $session['Id_Ses'],
            'date' => (string) $session['Date_Ses'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'max_places' => (int) $session['Nb_Place_Max'],
            'experiment' => (string) $session['Nom_Exp'],
            'status' => $statusLabel,
            'status_class' => $statusClass,
            'top' => $top,
            'height' => $height,
            'outside_hours' => $outsideHours,
        ];
    }

    private function timeInMinutes(string $time): int
    {
        $parts = explode(':', $time);

        return ((int) ($parts[0] ?? 0) * 60) + (int) ($parts[1] ?? 0);
    }

    private function sessionFormValues(array $session): array
    {
        return [
            'date' => (new DateTimeImmutable((string) $session['Date_Ses']))->format('Y-m-d'),
            'start_time' => substr((string) $session['Debut_Ses'], 0, 5),
            'end_time' => substr((string) $session['Fin_Ses'], 0, 5),
            'max_places' => (string) $session['Nb_Place_Max'],
        ];
    }

    private function requireSelectedSession(
        GestionPlanningModele $model,
        int $teamId,
        int $experimentId,
        ?int $sessionId
    ): array {
        if ($sessionId === null) {
            throw new RuntimeException('Sélectionnez une séance dans le calendrier.');
        }
        $session = $model->findSessionForTeam($sessionId, $teamId);
        if ($session === null || (int) $session['Id_Exp'] !== $experimentId) {
            throw new RuntimeException('Cette séance n’est plus accessible.');
        }

        return $session;
    }

    private function validateSessionForm(array $formValues, array $experiment): array
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $formValues['date']);
        if ($date === false || $date->format('Y-m-d') !== $formValues['date']) {
            throw new RuntimeException('Choisissez une date de séance valide.');
        }

        $experimentStart = new DateTimeImmutable((string) $experiment['Date_Debut_Exp']);
        $experimentEnd = new DateTimeImmutable((string) $experiment['Date_Fin_Exp']);
        if ($date < $experimentStart->setTime(0, 0) || $date > $experimentEnd->setTime(0, 0)) {
            throw new RuntimeException('La date de la séance doit se situer pendant l’expérimentation.');
        }
        if ((int) $date->format('N') > 5) {
            throw new RuntimeException('Les séances ne peuvent être planifiées que du lundi au vendredi.');
        }

        $startTime = $this->validateTime($formValues['start_time'], 'début');
        $endTime = $this->validateTime($formValues['end_time'], 'fin');
        if ($startTime >= $endTime) {
            throw new RuntimeException('L’heure de fin doit être postérieure à l’heure de début.');
        }
        if ($startTime < '08:00' || $endTime > '22:00') {
            throw new RuntimeException('Les séances doivent se dérouler entre 08 h et 22 h.');
        }

        $maxPlaces = filter_var($formValues['max_places'], FILTER_VALIDATE_INT);
        if ($maxPlaces === false || $maxPlaces < 1 || $maxPlaces > 2147483647) {
            throw new RuntimeException('Indiquez un nombre de places maximum supérieur à zéro.');
        }

        return [
            'date' => $date->format('Y-m-d'),
            'start_time' => $startTime . ':00',
            'end_time' => $endTime . ':00',
            'max_places' => $maxPlaces,
        ];
    }

    private function validateTime(string $value, string $label): string
    {
        if (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $value)) {
            throw new RuntimeException('Choisissez une heure de ' . $label . ' valide.');
        }

        return $value;
    }
}
