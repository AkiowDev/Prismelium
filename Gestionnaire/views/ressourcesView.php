<?php
$pageTitle = 'Ressources';
$activePage = 'resources';
$escape = static fn (mixed $value): string => htmlspecialchars(
    is_scalar($value) ? (string) $value : '',
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

ob_start();
?>
<section class="manager-screen resource-list-screen">
    <div class="manager-page-heading">
        <h2><?= lang_text('Liste des ressources') ?></h2>
        <form class="manager-search" role="search" method="get">
            <input type="hidden" name="page" value="gestionnaire-ressources">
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

    <?php if ($actionError !== ''): ?>
        <p class="resource-detail-feedback resource-detail-feedback--error" role="alert"><?= lang_text($actionError) ?></p>
    <?php elseif ($notice !== ''): ?>
        <p class="resource-detail-feedback resource-detail-feedback--success" role="status"><?= $escape($notice) ?></p>
    <?php endif; ?>

    <details class="resource-management" open>
        <summary><?= lang_text('Ajouter une ressource') ?></summary>
        <form class="resource-management-form" method="post" action="<?= app_url('index.php?page=gestionnaire-ressources') ?>">
            <input type="hidden" name="action" value="create_resource">
            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
            <label>
                <span><?= lang_text('Nom') ?></span>
                <input type="text" name="name" maxlength="50" required>
            </label>
            <label>
                <span><?= lang_text('Type') ?></span>
                <input type="text" name="type" maxlength="50" required>
            </label>
            <label>
                <span><?= lang_text('Poids (kg)') ?></span>
                <input type="number" name="weight" min="0" max="99999999.99" step="0.01">
            </label>
            <label>
                <span><?= lang_text('Stockage') ?></span>
                <input type="text" name="storage" maxlength="50">
            </label>
            <label>
                <span><?= lang_text('Disponibilité') ?></span>
                <select name="available" required>
                    <option value="1"><?= lang_text('Disponible') ?></option>
                    <option value="0"><?= lang_text('Indisponible') ?></option>
                </select>
            </label>
            <button class="manager-action-button" type="submit"><?= lang_text('Ajouter') ?></button>
        </form>
    </details>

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
                        : lang_text('Aucune ressource disponible.') ?></td>
                </tr>
            <?php else: ?>
                <?php foreach ($resources as $resource): ?>
                    <tr>
                        <td>
                            <a href="<?= app_url('index.php?page=gestionnaire-ressource-detail&id=' . $resource['id']) ?>"><?= $escape($resource['name']) ?></a>
                            <br><a class="resource-table__edit" href="<?= app_url('index.php?page=gestionnaire-ressource-detail&id=' . $resource['id']) ?>"><?= lang_text('Modifier') ?></a>
                        </td>
                        <td>
                            <span><?= lang_text('Type : {type}', ['type' => $resource['type']]) ?></span>
                            <?php if ($resource['weight'] !== null): ?>
                                <br><span><?= lang_text('Poids : {weight} kg', ['weight' => $resource['weight']]) ?></span>
                            <?php endif; ?>
                            <?php if ($resource['storage'] !== ''): ?>
                                <br><span><?= lang_text('Stockage : {storage}', ['storage' => $resource['storage']]) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="manager-data-table__emphasis"><?= $escape($resource['usage']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</section>
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/_layout.php';
