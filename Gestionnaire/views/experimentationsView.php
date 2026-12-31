<?php
$pageTitle = 'Expérimentations';
$activePage = 'experiments';
$colors = ['violet', 'rouge', 'vert', 'bleu', 'orange', 'jaune', 'gris', 'vert-fonce', 'kaki'];

ob_start();
?>
<section class="manager-screen experiments-screen">
    <div class="manager-page-heading">
        <h2>Page Expérimentation:</h2>
        <form class="manager-search" role="search" method="get">
            <img src="../../images/search.png" alt="" aria-hidden="true">
            <input
                type="search"
                name="q"
                value="<?= htmlspecialchars($searchTerm, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                placeholder="<?= lang_text('Rechercher') ?>"
                aria-label="<?= lang_text('Rechercher une expérimentation') ?>"
            >
            <img class="manager-search__filter" src="../../images/filter.svg" alt="" aria-hidden="true">
        </form>
    </div>

    <div class="experiment-grid" aria-label="Expérimentations">
        <?php if ($experiments === []): ?>
            <?php if ($searchTerm !== ''): ?>
                <p class="experiment-grid__empty"><?= lang_text('Aucune expérimentation ne correspond à « {query} ».', ['query' => $searchTerm]) ?></p>
            <?php else: ?>
                <p class="experiment-grid__empty"><?= lang_text('Aucune expérimentation disponible') ?></p>
            <?php endif; ?>
        <?php else: ?>
            <?php foreach ($experiments as $index => $experiment): ?>
                <?php $color = $colors[$index % count($colors)]; ?>
                <a class="experiment-card experiment-card--<?= $color ?>" href="experimentation-detail.php?id=<?= (int) $experiment['Id_Exp'] ?>">
                    <span class="experiment-card__caption"><?= htmlspecialchars((string) $experiment['Nom_Exp'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/_layout.php';
