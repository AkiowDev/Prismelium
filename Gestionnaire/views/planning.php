<?php
$requestedScript = realpath((string) ($_SERVER['SCRIPT_FILENAME'] ?? ''));
if ($requestedScript !== false && strcasecmp($requestedScript, __FILE__) === 0) {
    header('Location: ../../index.php?page=gestionnaire-planning');
    exit;
}

$pageTitle = 'Planning';
$activePage = 'planning';
$escape = static fn (mixed $value): string => htmlspecialchars(
    is_scalar($value) ? (string) $value : '',
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
$previousWeek = $weekStart->modify('-7 days')->format('Y-m-d');
$nextWeek = $weekStart->modify('+7 days')->format('Y-m-d');
$weekStartLabel = $weekStart->format(language_code() === 'EN' ? 'm/d/Y' : 'd/m/Y');
$weekEndLabel = $weekStart->modify('+5 days')->format(language_code() === 'EN' ? 'm/d/Y' : 'd/m/Y');

ob_start();
?>
<section class="manager-screen planning-screen">
    <h2 class="planning-screen__title"><?= lang_text('Planning hebdomadaire') ?></h2>

    <div class="planning-controls">
        <form class="planning-filter-form" method="get" action="<?= app_url('index.php') ?>">
            <input type="hidden" name="page" value="gestionnaire-planning">
            <input type="hidden" name="week" value="<?= $escape($weekStart->format('Y-m-d')) ?>">
            <label class="texte-masque" for="planning-experiment-filter"><?= lang_text('Filtrer par expérimentation') ?></label>
            <select id="planning-experiment-filter" name="experiment_id" class="planning-filter-select">
                <option value=""><?= lang_text('Toutes les expérimentations') ?></option>
                <?php foreach ($experiments as $experiment): ?>
                    <option
                        value="<?= (int) $experiment['Id_Exp'] ?>"
                        <?= $selectedExperimentId === (int) $experiment['Id_Exp'] ? 'selected' : '' ?>
                    ><?= $escape($experiment['Nom_Exp']) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="planning-filter" type="submit">
                <span><?= lang_text('Filtrer') ?></span>
                <img src="<?= app_url('images/gestionnaire-calendar-dropdown.svg') ?>" alt="" aria-hidden="true">
            </button>
        </form>
        <div class="planning-controls__arrows" aria-label="<?= lang_text('Navigation des semaines') ?>">
            <a href="<?= $escape(app_url('index.php?' . http_build_query([
                'page' => 'gestionnaire-planning',
                'week' => $previousWeek,
                'experiment_id' => $selectedExperimentId,
            ]))) ?>" aria-label="<?= lang_text('Semaine précédente') ?>">
                <img src="<?= app_url('images/gestionnaire-calendar-prev.svg') ?>" alt="">
            </a>
            <span><?= lang_text('Semaine du {start} au {end}', ['start' => $weekStartLabel, 'end' => $weekEndLabel]) ?></span>
            <a href="<?= $escape(app_url('index.php?' . http_build_query([
                'page' => 'gestionnaire-planning',
                'week' => $nextWeek,
                'experiment_id' => $selectedExperimentId,
            ]))) ?>" aria-label="<?= lang_text('Semaine suivante') ?>">
                <img src="<?= app_url('images/gestionnaire-calendar-next.svg') ?>" alt="">
            </a>
        </div>
    </div>

    <?php if ($actionError !== ''): ?>
        <p class="planning-feedback" role="alert"><?= lang_text($actionError) ?></p>
    <?php elseif ($notice !== ''): ?>
        <p class="planning-feedback" role="status"><?= $escape($notice) ?></p>
    <?php endif; ?>

    <?php if ($pendingSessions !== []): ?>
        <section class="planning-review" aria-labelledby="planning-review-heading">
            <h3 id="planning-review-heading"><?= lang_text('Séances en attente de validation') ?></h3>
            <ul class="planning-review__list">
                <?php foreach ($pendingSessions as $session): ?>
                    <li class="planning-review__item">
                        <div>
                            <strong><?= $escape($session['experiment']) ?></strong>
                            <span><?= $escape($session['date']) ?> · <?= $escape($session['start_time']) ?>–<?= $escape($session['end_time']) ?></span>
                        </div>
                        <div class="planning-review__actions">
                            <?php foreach (['approve' => 'Valider', 'reject' => 'Refuser'] as $decision => $label): ?>
                                <form method="post" action="<?= app_url('index.php?page=gestionnaire-planning') ?>">
                                    <input type="hidden" name="week" value="<?= $escape($weekStart->format('Y-m-d')) ?>">
                                    <input type="hidden" name="session_id" value="<?= (int) $session['id'] ?>">
                                    <input type="hidden" name="decision" value="<?= $escape($decision) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                                    <?php if ($selectedExperimentId !== null): ?>
                                        <input type="hidden" name="experiment_id" value="<?= (int) $selectedExperimentId ?>">
                                    <?php endif; ?>
                                    <button class="manager-action-button" type="submit">
                                        <?= lang_text($label) ?>
                                    </button>
                                </form>
                            <?php endforeach; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <?php if ($experiments === []): ?>
        <p class="planning-feedback"><?= lang_text('Aucune expérimentation n’est associée à votre équipe.') ?></p>
    <?php elseif (array_sum(array_map('count', array_column($days, 'sessions'))) === 0): ?>
        <p class="planning-feedback"><?= lang_text('Aucune séance cette semaine.') ?></p>
    <?php endif; ?>

    <div class="planning-calendar" role="table" aria-label="<?= lang_text('Planning hebdomadaire') ?>">
        <div class="planning-calendar__days" role="row">
            <?php foreach ($days as $day): ?>
                <div class="planning-calendar__day" role="columnheader">
                    <span><?= $escape($day['weekday']) ?></span>
                    <strong><?= $escape($day['label']) ?></strong>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="planning-calendar__body" role="rowgroup">
            <?php for ($row = 0; $row < 12; $row++): ?>
                <div class="planning-calendar__row" role="row"></div>
            <?php endfor; ?>

            <?php foreach ($days as $day): ?>
                <?php foreach ($day['sessions'] as $session): ?>
                    <a
                        class="planning-event planning-event--<?= $escape($session['status_class']) ?>"
                        href="<?= $escape(app_url('index.php?' . http_build_query([
                            'page' => 'gestionnaire-experimentation-detail',
                            'id' => $session['experiment_id'],
                        ]))) ?>"
                        style="top: <?= (int) $session['top'] ?>px; left: calc(<?= $escape(number_format($session['day_index'] * 100 / 6, 4, '.', '')) ?>% + 4px); width: calc(16.6667% - 8px); height: <?= (int) $session['height'] ?>px"
                    >
                        <span><?= $escape($session['experiment']) ?></span>
                        <time datetime="<?= $escape($session['start_time']) ?>"><?= $escape($session['start_time']) ?>–<?= $escape($session['end_time']) ?></time>
                        <small>
                            <?= lang_text($session['status']) ?>
                            <?= $session['outside_hours'] ? ' · ' . $escape(lang_text('hors plage affichée')) : '' ?>
                        </small>
                    </a>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>

        <div class="planning-calendar__vertical-lines" aria-hidden="true">
            <?php for ($line = 0; $line < 7; $line++): ?>
                <img
                    class="<?= $line === 4 ? 'planning-calendar__vertical-line planning-calendar__vertical-line--strong' : 'planning-calendar__vertical-line' ?>"
                    src="<?= app_url('images/' . ($line === 4 ? 'gestionnaire-calendar-grid-v2.svg' : 'gestionnaire-calendar-grid-v.svg')) ?>"
                    alt=""
                >
            <?php endfor; ?>
        </div>

        <div class="planning-calendar__horizontal-lines" aria-hidden="true">
            <img class="planning-calendar__horizontal-line planning-calendar__horizontal-line--top" src="<?= app_url('images/gestionnaire-calendar-grid-h.svg') ?>" alt="">
            <?php for ($line = 1; $line <= 12; $line++): ?>
                <img
                    class="planning-calendar__horizontal-line"
                    src="<?= app_url('images/gestionnaire-calendar-grid-h2.svg') ?>"
                    alt=""
                >
            <?php endfor; ?>
        </div>
    </div>
</section>
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/_layout.php';
