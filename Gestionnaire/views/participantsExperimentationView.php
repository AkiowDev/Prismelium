<?php
$pageTitle = 'Participants';
$activePage = 'experiments';
$escape = static fn (mixed $value): string => htmlspecialchars(
    is_scalar($value) ? (string) $value : '',
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

ob_start();
?>
<section class="manager-screen participant-list-screen">
    <a class="experiment-detail-back" href="<?= app_url('index.php?page=gestionnaire-experimentation-detail&id=' . $experimentId) ?>"><?= lang_text('← Retour au détail') ?></a>
    <div class="manager-page-heading">
        <h2><?= lang_text('Participants — {experiment}', ['experiment' => $experiment['Nom_Exp']]) ?></h2>
        <form class="manager-search" role="search" method="get">
            <input type="hidden" name="page" value="gestionnaire-participants">
            <input type="hidden" name="id" value="<?= $experimentId ?>">
            <img src="<?= app_url('images/search.png') ?>" alt="" aria-hidden="true">
            <input
                type="search"
                name="q"
                value="<?= $escape($searchTerm) ?>"
                placeholder="<?= lang_text('Rechercher') ?>"
                aria-label="<?= lang_text('Rechercher un participant') ?>"
            >
            <button type="submit" class="manager-search__submit"><?= lang_text('Rechercher') ?></button>
        </form>
    </div>

    <table class="manager-data-table participant-table">
        <colgroup>
            <col class="participant-table__name-column">
            <col class="participant-table__description-column">
            <col class="participant-table__registration-column">
        </colgroup>
        <thead>
            <tr>
                <th scope="col"><?= lang_text('Nom') ?></th>
                <th scope="col"><?= lang_text('Description') ?></th>
                <th scope="col"><?= lang_text('Inscription') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($participants === []): ?>
                <tr>
                    <td colspan="3"><?= $searchTerm !== ''
                        ? lang_text('Aucun participant ne correspond à « {query} ».', ['query' => $searchTerm])
                        : lang_text('Aucun participant inscrit à cette expérimentation.') ?></td>
                </tr>
            <?php else: ?>
                <?php foreach ($participants as $participant): ?>
                    <tr>
                        <td>
                            <span class="participant-table__person">
                                <span><?= $escape($participant['name']) ?></span>
                                <span class="participant-table__avatar" aria-hidden="true"></span>
                            </span>
                        </td>
                        <td><?= $participant['description'] !== ''
                            ? $escape($participant['description'])
                            : lang_text('Aucune description renseignée.') ?></td>
                        <td class="manager-data-table__emphasis">
                            <?= $escape($participant['status']) ?>
                            <small><?= $escape($participant['date']) ?></small>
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
