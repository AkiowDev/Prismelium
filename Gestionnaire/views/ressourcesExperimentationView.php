<?php
$pageTitle = 'Ressources de l’expérimentation';
$activePage = 'resources';
$escape = static fn (mixed $value): string => htmlspecialchars(
    is_scalar($value) ? (string) $value : '',
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

ob_start();
?>
<section class="manager-screen resource-list-screen">
    <a class="experiment-detail-back" href="<?= app_url('index.php?page=gestionnaire-experimentation-detail&id=' . $experimentId) ?>"><?= lang_text('← Retour au détail') ?></a>
    <div class="manager-page-heading">
        <h2><?= lang_text('Ressources — {experiment}', ['experiment' => $experiment['Nom_Exp']]) ?></h2>
        <form class="manager-search" role="search" method="get">
            <input type="hidden" name="page" value="gestionnaire-ressources-experimentation">
            <input type="hidden" name="id" value="<?= $experimentId ?>">
            <img src="<?= app_url('images/search.png') ?>" alt="" aria-hidden="true">
            <input
                type="search"
                name="q"
                value="<?= $escape($searchTerm) ?>"
                placeholder="<?= lang_text('Rechercher') ?>"
                aria-label="<?= lang_text('Rechercher une ressource') ?>"
            >
            <button type="submit" class="manager-search__submit"><?= lang_text('Rechercher') ?></button>
        </form>
    </div>

    <table class="manager-data-table resource-table">
        <colgroup>
            <col class="resource-table__name-column">
            <col class="resource-table__description-column">
            <col class="resource-table__usage-column">
        </colgroup>
        <thead>
            <tr>
                <th scope="col"><?= lang_text('Nom') ?></th>
                <th scope="col"><?= lang_text('Description') ?></th>
                <th scope="col"><?= lang_text('Utilisé') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($resources === []): ?>
                <tr>
                    <td colspan="3"><?= $searchTerm !== ''
                        ? lang_text('Aucune ressource ne correspond à « {query} ».', ['query' => $searchTerm])
                        : lang_text('Aucune ressource réservée aux séances de cette expérimentation.') ?></td>
                </tr>
            <?php else: ?>
                <?php foreach ($resources as $resource): ?>
                    <tr>
                        <td><?= $escape($resource['name']) ?></td>
                        <td>
                            <span><?= lang_text('Type : {type}', ['type' => $resource['type']]) ?></span>
                            <?php if ($resource['weight'] !== null): ?>
                                <br><span><?= lang_text('Poids : {weight}', ['weight' => $resource['weight']]) ?></span>
                            <?php endif; ?>
                            <?php if ($resource['storage'] !== ''): ?>
                                <br><span><?= lang_text('Stockage : {storage}', ['storage' => $resource['storage']]) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="manager-data-table__emphasis">
                            <?= (int) $resource['sessionCount'] ?>
                            <?= lang_text((int) $resource['sessionCount'] === 1 ? 'séance' : 'séances') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/_layout.php';
