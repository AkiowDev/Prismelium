<?php
$pageTitle = 'Expérimentation';
$activePage = 'experiments';

$participantStatuses = [
    false, false,
    false, false,
    false, true,
    true, true,
];
$resources = array_fill(0, 8, 'Nom Ressource');

ob_start();
?>
<section class="manager-screen experiment-detail-screen">
    <h2 class="manager-detail-title">Page *nom expérimentation* :</h2>
    <p class="manager-detail-description">
        Description : Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
        Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in
        reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in
        culpa qui officia deserunt mollit anim id est laborum.
    </p>

    <div class="experiment-detail-meta">
        <p>Projet dirigé par : Machin Bidule</p>
        <div class="experiment-detail-meta__authorization">
            <span>Donner autorisation</span>
            <span class="experiment-detail-toggle" aria-label="Autorisation désactivée"><span></span></span>
        </div>
        <p>Expérimentation validé : Non</p>
    </div>

    <div class="experiment-detail-panels">
        <section class="experiment-detail-panel" aria-labelledby="participants-heading">
            <h3 id="participants-heading">Participants inscrits</h3>
            <div class="experiment-detail-panel__grid">
                <?php foreach ($participantStatuses as $isApproved): ?>
                    <article class="experiment-detail-card <?= $isApproved ? 'is-approved' : 'is-pending' ?>">
                        <img src="../../images/gestionnaire-participant.svg" alt="" aria-hidden="true">
                        <div>
                            <span>John Doe</span>
                            <span><?= $isApproved ? 'Validé' : 'Non validé' ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <a class="experiment-detail-panel__more" href="participants-experimentation.php">Voir plus</a>
        </section>

        <section class="experiment-detail-panel" aria-labelledby="resources-heading">
            <h3 id="resources-heading">Ressources associés</h3>
            <div class="experiment-detail-panel__grid">
                <?php foreach ($resources as $resource): ?>
                    <article class="experiment-detail-card experiment-detail-card--resource">
                        <img src="../../images/gestionnaire-resource.svg" alt="" aria-hidden="true">
                        <div>
                            <span><?= htmlspecialchars($resource, ENT_QUOTES, 'UTF-8') ?></span>
                            <span>Type : ressource</span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <a class="experiment-detail-panel__more" href="ressources-experimentation.php">Voir plus</a>
        </section>
    </div>
</section>
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/_layout.php';
