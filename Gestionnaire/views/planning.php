<?php
$pageTitle = 'Planning';
$activePage = 'planning';

$days = [
    ['Tue', '9/22'],
    ['Wed', '9/23'],
    ['Thu', '9/24'],
    ['Fri', '9/25'],
    ['Mon', '9/28'],
    ['Tue', '9/29'],
];

ob_start();
?>
<section class="manager-screen planning-screen">
    <h2 class="planning-screen__title">Page Gestionnaire:</h2>

    <div class="planning-controls">
        <button class="planning-filter" type="button">
            <span>Filtrer</span>
            <img src="../../images/gestionnaire-calendar-dropdown.svg" alt="" aria-hidden="true">
        </button>
        <div class="planning-controls__arrows" aria-label="Navigation du planning">
            <button type="button" aria-label="Période précédente">
                <img src="../../images/gestionnaire-calendar-prev.svg" alt="">
            </button>
            <button type="button" aria-label="Période suivante">
                <img src="../../images/gestionnaire-calendar-next.svg" alt="">
            </button>
        </div>
    </div>

    <div class="planning-calendar" role="table" aria-label="Planning hebdomadaire">
        <div class="planning-calendar__days" role="row">
            <?php foreach ($days as [$weekday, $date]): ?>
                <div class="planning-calendar__day" role="columnheader">
                    <span><?= htmlspecialchars($weekday, ENT_QUOTES, 'UTF-8') ?></span>
                    <strong><?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="planning-calendar__body" role="rowgroup">
            <?php for ($row = 0; $row < 12; $row++): ?>
                <div class="planning-calendar__row" role="row"></div>
            <?php endfor; ?>

            <a class="planning-event planning-event--pending" href="<?= app_url('index.php?page=gestionnaire-experimentations') ?>">
                <span>Exp-67.3</span>
                <time>11h00</time>
                <small>A valider</small>
            </a>
            <a class="planning-event planning-event--approved" href="<?= app_url('index.php?page=gestionnaire-experimentations') ?>">
                <span>Exp-67.3</span>
                <time>15h00</time>
                <small>Validé</small>
            </a>
        </div>

        <div class="planning-calendar__vertical-lines" aria-hidden="true">
            <?php for ($line = 0; $line < 7; $line++): ?>
                <img
                    class="<?= $line === 4 ? 'planning-calendar__vertical-line planning-calendar__vertical-line--strong' : 'planning-calendar__vertical-line' ?>"
                    src="../../images/<?= $line === 4 ? 'gestionnaire-calendar-grid-v2.svg' : 'gestionnaire-calendar-grid-v.svg' ?>"
                    alt=""
                >
            <?php endfor; ?>
        </div>

        <div class="planning-calendar__horizontal-lines" aria-hidden="true">
            <img class="planning-calendar__horizontal-line planning-calendar__horizontal-line--top" src="../../images/gestionnaire-calendar-grid-h.svg" alt="">
            <?php for ($line = 1; $line <= 12; $line++): ?>
                <img
                    class="planning-calendar__horizontal-line"
                    src="../../images/gestionnaire-calendar-grid-h2.svg"
                    alt=""
                >
            <?php endfor; ?>
        </div>
    </div>
</section>
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/_layout.php';
