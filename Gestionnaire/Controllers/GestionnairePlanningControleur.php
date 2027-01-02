<?php
declare(strict_types=1);

namespace Prismelium\Controllers;

use DateTimeImmutable;
use PDOException;
use Prismelium\Controleur;
use Prismelium\GardeGestionnaire;
use Prismelium\Models\GestionnairePlanningModele;
use RuntimeException;

final class GestionnairePlanningControleur extends Controleur
{
    private const DAY_START_MINUTES = 8 * 60;
    private const DAY_END_MINUTES = 20 * 60;
    private const PIXELS_PER_HOUR = 50;
    private const CALENDAR_HEIGHT = 600;

    public function index(): void
    {
        $manager = GardeGestionnaire::requireManager();
        $teamId = filter_var($manager['Id_Equipe'] ?? null, FILTER_VALIDATE_INT);
        if ($teamId === false || $teamId < 1) {
            http_response_code(403);
            exit(\lang_text('Aucune équipe n’est associée à ce gestionnaire.'));
        }

        $model = new GestionnairePlanningModele();
        $experiments = $model->experimentsForTeam((int) $teamId);
        $actionError = '';
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestValues = $requestMethod === 'POST' ? $_POST : $_GET;
        $weekStart = $this->parseWeekStart($requestValues['week'] ?? null);
        if (array_key_exists('week', $requestValues) && $weekStart === null) {
            http_response_code(400);
            $actionError = 'La semaine sélectionnée est invalide.';
        }
        $weekStart ??= $this->currentWeekStart();

        $selectedExperimentId = null;
        $rawExperimentId = $requestValues['experiment_id'] ?? null;
        if ($rawExperimentId !== null && $rawExperimentId !== '') {
            $selectedExperimentId = $this->parsePositiveId($rawExperimentId);
            if ($selectedExperimentId === null) {
                http_response_code(400);
                $actionError = 'L’expérimentation sélectionnée est invalide.';
            } else {
                $experimentIsInTeam = false;
                foreach ($experiments as $experiment) {
                    if ((int) $experiment['Id_Exp'] === $selectedExperimentId) {
                        $experimentIsInTeam = true;
                        break;
                    }
                }
                if (!$experimentIsInTeam) {
                    http_response_code(404);
                    exit(\lang_text('Expérimentation introuvable pour votre équipe.'));
                }
            }
        }

        if ($requestMethod === 'POST' && $actionError === '') {
            $sessionId = $this->parsePositiveId($_POST['session_id'] ?? null);
            $decision = $_POST['decision'] ?? null;
            if (!\csrf_is_valid($_POST['csrf_token'] ?? null)) {
                http_response_code(400);
                $actionError = 'La requête a expiré. Rechargez la page et réessayez.';
            } elseif ($sessionId === null || !is_string($decision)) {
                http_response_code(400);
                $actionError = 'La séance sélectionnée est invalide.';
            } else {
                try {
                    $model->decideSession((int) $teamId, $sessionId, $decision);
                    $query = [
                        'page' => 'gestionnaire-planning',
                        'week' => $weekStart->format('Y-m-d'),
                        'notice' => $decision === 'approve' ? 'approved' : 'rejected',
                    ];
                    if ($selectedExperimentId !== null) {
                        $query['experiment_id'] = $selectedExperimentId;
                    }
                    $this->redirect('index.php?' . http_build_query($query));
                } catch (PDOException $exception) {
                    error_log('Session decision failed: ' . $exception->getMessage());
                    $actionError = 'La décision sur la séance n’a pas pu être enregistrée.';
                } catch (RuntimeException $exception) {
                    $actionError = $exception->getMessage();
                }
            }
        }

        $days = $this->buildDays($weekStart);
        $dayIndexes = [];
        foreach ($days as $index => $day) {
            $dayIndexes[$day['date']] = $index;
        }

        $sessionsByDay = array_fill(0, count($days), []);
        $pendingSessions = [];
        $sessions = $actionError === ''
            ? $model->sessionsForWeek((int) $teamId, $weekStart, $selectedExperimentId)
            : [];
        foreach ($sessions as $session) {
            $date = (string) $session['Date_Ses'];
            $status = strtolower(strtr(trim((string) $session['Statut_Ses']), [
                'À' => 'a',
                'à' => 'a',
                'É' => 'e',
                'È' => 'e',
                'é' => 'e',
                'è' => 'e',
            ]));
            if (in_array($status, ['en attente', 'a valider', 'pending'], true)) {
                $sessionDate = new DateTimeImmutable($date);
                $pendingSessions[] = [
                    'id' => (int) $session['Id_Ses'],
                    'experiment' => (string) $session['Nom_Exp'],
                    'date' => $sessionDate->format(\language_code() === 'EN' ? 'm/d/Y' : 'd/m/Y'),
                    'start_time' => substr((string) $session['Debut_Ses'], 0, 5),
                    'end_time' => substr((string) $session['Fin_Ses'], 0, 5),
                    'status' => (string) $session['Statut_Ses'],
                ];
            }
            if (!isset($dayIndexes[$date])) {
                continue;
            }
            $sessionsByDay[$dayIndexes[$date]][] = $this->formatCalendarSession($session, $dayIndexes[$date]);
        }

        foreach ($days as $index => &$day) {
            $day['sessions'] = $sessionsByDay[$index];
        }
        unset($day);

        $this->render('gestionnaire/Views/planning', [
            'experiments' => $experiments,
            'selectedExperimentId' => $selectedExperimentId,
            'weekStart' => $weekStart,
            'days' => $days,
            'pendingSessions' => $pendingSessions,
            'actionError' => $actionError,
            'notice' => \lang_text(match ($_GET['notice'] ?? '') {
                'approved' => 'La séance a été validée.',
                'rejected' => 'La séance a été refusée.',
                default => '',
            }),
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
        $weekdays = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $days = [];
        for ($offset = 0; $offset < count($weekdays); $offset++) {
            $date = $weekStart->modify('+' . $offset . ' days');
            $days[] = [
                'date' => $date->format('Y-m-d'),
                'weekday' => \lang_text($weekdays[$offset]),
                'label' => \language_code() === 'EN' ? $date->format('m/d') : $date->format('d/m'),
                'sessions' => [],
            ];
        }

        return $days;
    }

    private function formatCalendarSession(array $session, int $dayIndex): array
    {
        $startTime = substr((string) $session['Debut_Ses'], 0, 5);
        $endTime = substr((string) $session['Fin_Ses'], 0, 5);
        $startMinutes = $this->timeInMinutes($startTime);
        $endMinutes = $this->timeInMinutes($endTime);
        $visibleStart = max(self::DAY_START_MINUTES, $startMinutes);
        $visibleEnd = min(self::DAY_END_MINUTES, $endMinutes);
        $outsideHours = $visibleEnd <= $visibleStart;
        $height = $outsideHours
            ? 42
            : min(
                self::CALENDAR_HEIGHT - 4,
                max(42, (int) round(($visibleEnd - $visibleStart) * self::PIXELS_PER_HOUR / 60) - 4)
            );
        $top = $outsideHours
            ? ($endMinutes <= self::DAY_START_MINUTES ? 2 : self::CALENDAR_HEIGHT - $height - 2)
            : max(2, (int) round(($visibleStart - self::DAY_START_MINUTES) * self::PIXELS_PER_HOUR / 60) + 2);
        $top = min($top, self::CALENDAR_HEIGHT - $height - 2);
        $status = trim((string) $session['Statut_Ses']);
        $normalizedStatus = strtolower(strtr($status, [
            'À' => 'a',
            'à' => 'a',
            'É' => 'e',
            'È' => 'e',
            'é' => 'e',
            'è' => 'e',
        ]));
        if (in_array($normalizedStatus, ['en attente', 'a valider', 'pending'], true)) {
            $statusClass = 'pending';
        } elseif (in_array($normalizedStatus, ['refusee', 'declined', 'rejected'], true)) {
            $statusClass = 'rejected';
        } else {
            $statusClass = 'approved';
        }

        return [
            'id' => (int) $session['Id_Ses'],
            'experiment_id' => (int) $session['Id_Exp'],
            'experiment' => (string) $session['Nom_Exp'],
            'start_time' => $startTime,
            'end_time' => $endTime,
            'status' => $status,
            'status_class' => $statusClass,
            'day_index' => $dayIndex,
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
}
