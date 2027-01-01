<?php
$pageTitle = (string) $resource['name'];
$activePage = 'resources';
$escape = static fn (mixed $value): string => htmlspecialchars(
    is_scalar($value) ? (string) $value : '',
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

ob_start();
?>
<section class="manager-screen resource-detail-screen">
    <a class="experiment-detail-back" href="<?= app_url('index.php?page=gestionnaire-ressources') ?>"><?= lang_text('← Retour aux ressources') ?></a>
    <h2 class="manager-detail-title"><?= $escape($resource['name']) ?></h2>
    <p class="manager-detail-description">
        <?= lang_text('Type : {type}', ['type' => $resource['type']]) ?>
        <?php if ($resource['weight'] !== null): ?>
            · <?= lang_text('Poids : {weight} kg', ['weight' => $resource['weight']]) ?>
        <?php endif; ?>
        <?php if ($resource['storage'] !== ''): ?>
            · <?= lang_text('Stockage : {storage}', ['storage' => $resource['storage']]) ?>
        <?php endif; ?>
        · <?= lang_text($resource['available'] ? 'Disponible' : 'Indisponible') ?>
    </p>

    <?php if ($actionError !== ''): ?>
        <p class="resource-detail-feedback resource-detail-feedback--error" role="alert"><?= $escape($actionError) ?></p>
    <?php elseif ($notice !== ''): ?>
        <p class="resource-detail-feedback resource-detail-feedback--success" role="status"><?= $escape($notice) ?></p>
    <?php endif; ?>

    <section class="resource-detail-associations" aria-labelledby="resource-associations-heading">
        <h3 id="resource-associations-heading"><?= lang_text('Séances réservées') ?></h3>
        <?php if ($associatedExperiments === []): ?>
            <p><?= lang_text('Cette ressource n’est réservée à aucune séance de votre équipe.') ?></p>
        <?php else: ?>
            <ul class="resource-detail-associations__list">
                <?php foreach ($associatedExperiments as $association): ?>
                    <li>
                        <span><?= $escape($association['Nom_Exp']) ?></span>
                        <span><?= lang_text('{count} séance(s)', ['count' => (int) $association['SessionCount']]) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <form class="resource-association-experiment" method="get" action="<?= app_url('index.php') ?>">
        <input type="hidden" name="page" value="gestionnaire-ressource-detail">
        <input type="hidden" name="id" value="<?= (int) $resource['id'] ?>">
        <label for="resource-experiment"><?= lang_text('Choisir une expérimentation') ?></label>
        <select id="resource-experiment" name="experiment_id" required>
            <option value=""><?= lang_text('Sélectionner…') ?></option>
            <?php foreach ($experiments as $experiment): ?>
                <option
                    value="<?= (int) $experiment['Id_Exp'] ?>"
                    <?= $selectedExperiment !== null && (int) $selectedExperiment['Id_Exp'] === (int) $experiment['Id_Exp'] ? 'selected' : '' ?>
                >
                    <?= $escape($experiment['Nom_Exp']) ?> — <?= $escape($experiment['Statut_Exp']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button class="manager-action-button" type="submit"><?= lang_text('Afficher les séances') ?></button>
    </form>

    <?php if ($experiments === []): ?>
        <p class="resource-detail-feedback"><?= lang_text('Aucune expérimentation n’est associée à votre équipe.') ?></p>
    <?php elseif ($selectedExperiment !== null): ?>
        <section class="resource-detail-sessions" aria-labelledby="resource-sessions-heading">
            <h3 id="resource-sessions-heading">
                <?= lang_text('Séances de {experiment}', ['experiment' => $selectedExperiment['Nom_Exp']]) ?>
            </h3>
            <?php if ($sessions === []): ?>
                <p><?= lang_text('Cette expérimentation ne contient aucune séance.') ?></p>
            <?php else: ?>
                <p><?= lang_text('Cochez les séances où la ressource doit être réservée, puis enregistrez.') ?></p>
                <form method="post" action="<?= app_url('index.php') ?>" class="resource-session-form">
                    <input type="hidden" name="page" value="gestionnaire-ressource-detail">
                    <input type="hidden" name="resource_id" value="<?= (int) $resource['id'] ?>">
                    <input type="hidden" name="experiment_id" value="<?= (int) $selectedExperiment['Id_Exp'] ?>">
                    <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                    <div class="resource-session-list">
                        <?php foreach ($sessions as $session): ?>
                            <label class="resource-session-option">
                                <input
                                    type="checkbox"
                                    name="session_ids[]"
                                    value="<?= (int) $session['id'] ?>"
                                    <?= $session['reserved'] ? 'checked' : '' ?>
                                >
                                <span>
                                    <strong><?= $escape($session['date']) ?> · <?= $escape($session['start']) ?>–<?= $escape($session['end']) ?></strong>
                                    <small><?= $escape($session['status']) ?></small>
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <button class="manager-action-button" type="submit" name="action" value="save_sessions">
                        <?= lang_text('Enregistrer les réservations') ?>
                    </button>
                </form>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</section>
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/_layout.php';
