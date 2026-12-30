<?php
$pageTitle = 'Ressources de l’expérimentation';
$activePage = 'resources';

$resources = [
    'Ressource',
    'Ressource 1',
    'Ressource 3',
    'Ressource 9',
    'Ressource 4',
];

ob_start();
?>
<section class="manager-screen resource-list-screen">
    <div class="manager-page-heading">
        <h2>Page ressources</h2>
        <label class="manager-search">
            <img src="../../images/search.png" alt="" aria-hidden="true">
            <input type="search" placeholder="Rechercher" aria-label="Rechercher une ressource">
            <img class="manager-search__filter" src="../../images/filter.svg" alt="" aria-hidden="true">
        </label>
    </div>

    <table class="manager-data-table resource-table">
        <colgroup>
            <col class="resource-table__name-column">
            <col class="resource-table__description-column">
            <col class="resource-table__usage-column">
        </colgroup>
        <thead>
            <tr>
                <th scope="col">Nom</th>
                <th scope="col">Description</th>
                <th scope="col">Utilisé</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($resources as $resource): ?>
                <tr>
                    <td><?= htmlspecialchars($resource, ENT_QUOTES, 'UTF-8') ?></td>
                    <td>
                        <div class="manager-table-copy" aria-label="Lorem ipsum">
                            <span>Lorem ipsum</span>
                            <span class="manager-table-copy__dots" aria-hidden="true"></span>
                            <span class="manager-table-copy__dots manager-table-copy__dots--short" aria-hidden="true"></span>
                        </div>
                    </td>
                    <td class="manager-data-table__emphasis">Exp.67</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/_layout.php';
