<?php
$pageTitle = 'Participants';
$activePage = 'experiments';

$participants = ['User', 'User', 'User', 'User', 'User'];

ob_start();
?>
<section class="manager-screen participant-list-screen">
    <div class="manager-page-heading">
        <h2>Page participants</h2>
        <label class="manager-search">
            <img src="../../images/search.png" alt="" aria-hidden="true">
            <input type="search" placeholder="Rechercher" aria-label="Rechercher un participant">
            <img class="manager-search__filter" src="../../images/filter.svg" alt="" aria-hidden="true">
        </label>
    </div>

    <table class="manager-data-table participant-table">
        <colgroup>
            <col class="participant-table__name-column">
            <col class="participant-table__description-column">
            <col class="participant-table__registration-column">
        </colgroup>
        <thead>
            <tr>
                <th scope="col">Nom</th>
                <th scope="col">Description</th>
                <th scope="col">Inscription</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($participants as $participant): ?>
                <tr>
                    <td>
                        <span class="participant-table__person">
                            <span><?= htmlspecialchars($participant, ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="participant-table__avatar" aria-hidden="true"></span>
                        </span>
                    </td>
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
