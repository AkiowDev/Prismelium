<?php
$pageTitle = (string) $experiment['Nom_Exp'];
$activePage = 'experiments';
$escape = static fn (mixed $value): string => htmlspecialchars(
    is_scalar($value) ? (string) $value : '',
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

ob_start();
?>
<section class="manager-screen experiment-detail-screen">
    <a class="experiment-detail-back" href="<?= app_url('index.php?page=gestionnaire-experimentations') ?>"><?= lang_text('← Retour aux expérimentations') ?></a>
    <h2 class="manager-detail-title"><?= $escape($experiment['Nom_Exp']) ?></h2>
    <p class="manager-detail-description">
        <?= $experiment['Desc_Exp'] !== null && trim((string) $experiment['Desc_Exp']) !== ''
            ? $escape($experiment['Desc_Exp'])
            : lang_text('Aucune description renseignée.') ?>
    </p>

    <div class="experiment-detail-meta">
        <p><?= lang_text('Équipe : {team}', ['team' => $experiment['Nom_Equipe']]) ?></p>
        <div class="experiment-detail-meta__status">
            <span><?= lang_text('Statut') ?></span>
            <span><?= $escape($experiment['Statut_Exp']) ?></span>
        </div>
        <p><?= lang_text('Période : {start} au {end}', [
            'start' => $experiment['Date_Debut_Exp'],
            'end' => $experiment['Date_Fin_Exp'],
        ]) ?></p>
    </div>

    <div class="experiment-detail-panels">
        <section class="experiment-detail-panel" aria-labelledby="participants-heading">
            <h3 id="participants-heading"><?= lang_text('Participants inscrits') ?></h3>
            <div class="experiment-detail-panel__grid">
                <?php if ($participants === []): ?>
                    <p class="experiment-detail-empty"><?= lang_text('Aucun participant inscrit.') ?></p>
                <?php else: ?>
                    <?php foreach ($participants as $participant): ?>
                        <article class="experiment-detail-card <?= $participant['approved'] ? 'is-approved' : 'is-pending' ?>">
                            <img src="<?= app_url('images/gestionnaire-participant.svg') ?>" alt="" aria-hidden="true">
                            <div>
                                <span><?= $escape($participant['name']) ?></span>
                                <span><?= $escape($participant['status']) ?></span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <a class="experiment-detail-panel__more" href="<?= app_url('index.php?page=gestionnaire-participants&id=' . (int) $experiment['Id_Exp']) ?>"><?= lang_text('Voir plus') ?></a>
        </section>

        <section class="experiment-detail-panel" aria-labelledby="resources-heading">
            <h3 id="resources-heading"><?= lang_text('Ressources associées') ?></h3>
            <div class="experiment-detail-panel__grid">
                <?php if ($resources === []): ?>
                    <p class="experiment-detail-empty"><?= lang_text('Aucune ressource réservée.') ?></p>
                <?php else: ?>
                    <?php foreach ($resources as $resource): ?>
                        <article class="experiment-detail-card experiment-detail-card--resource">
                            <img src="<?= app_url('images/gestionnaire-resource.svg') ?>" alt="" aria-hidden="true">
                            <div>
                                <span><?= $escape($resource['name']) ?></span>
                                <span><?= lang_text('Type : {type}', ['type' => $resource['type']]) ?></span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            <a class="experiment-detail-panel__more" href="<?= app_url('index.php?page=gestionnaire-ressources-experimentation&id=' . (int) $experiment['Id_Exp']) ?>"><?= lang_text('Voir plus') ?></a>
        </section>
    </div>
</section>
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/_layout.php';
