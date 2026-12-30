<?php
$pageTitle = 'Expérimentations';
$activePage = 'experiments';

$experiments = [
    'violet',
    'rouge',
    'vert',
    'bleu',
    'orange',
    'jaune',
    'gris',
    'vert-fonce',
    'kaki',
];

ob_start();
?>
<section class="manager-screen experiments-screen">
    <div class="manager-page-heading">
        <h2>Page Expérimentation:</h2>
        <label class="manager-search">
            <img src="../../images/search.png" alt="" aria-hidden="true">
            <input type="search" placeholder="Rechercher" aria-label="Rechercher une expérimentation">
            <img class="manager-search__filter" src="../../images/filter.svg" alt="" aria-hidden="true">
        </label>
    </div>

    <div class="experiment-grid" aria-label="Expérimentations">
        <?php foreach ($experiments as $color): ?>
            <a class="experiment-card experiment-card--<?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>" href="experimentation-detail.php">
                <span class="experiment-card__caption">Expérimentation</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/_layout.php';
