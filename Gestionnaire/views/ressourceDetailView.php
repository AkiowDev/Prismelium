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

    <section class="resource-management" aria-labelledby="resource-edit-heading">
        <h3 id="resource-edit-heading"><?= lang_text('Modifier la ressource') ?></h3>
        <form class="resource-management-form" method="post" action="<?= app_url('index.php?page=gestionnaire-ressources') ?>">
            <input type="hidden" name="action" value="update_resource">
            <input type="hidden" name="resource_id" value="<?= (int) $resource['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
            <label>
                <span><?= lang_text('Nom') ?></span>
                <input type="text" name="name" value="<?= $escape($resource['name']) ?>" maxlength="50" required>
            </label>
            <label>
                <span><?= lang_text('Type') ?></span>
                <input type="text" name="type" value="<?= $escape($resource['type']) ?>" maxlength="50" required>
            </label>
            <label>
                <span><?= lang_text('Poids (kg)') ?></span>
                <input type="number" name="weight" value="<?= $escape($resource['weight'] ?? '') ?>" min="0" max="99999999.99" step="0.01">
            </label>
            <label>
                <span><?= lang_text('Stockage') ?></span>
                <input type="text" name="storage" value="<?= $escape($resource['storage']) ?>" maxlength="50">
            </label>
            <label>
                <span><?= lang_text('Disponibilité') ?></span>
                <select name="available" required>
                    <option value="1" <?= $resource['available'] ? 'selected' : '' ?>><?= lang_text('Disponible') ?></option>
                    <option value="0" <?= !$resource['available'] ? 'selected' : '' ?>><?= lang_text('Indisponible') ?></option>
                </select>
            </label>
            <button class="manager-action-button" type="submit"><?= lang_text('Enregistrer les modifications') ?></button>
        </form>
        <form class="resource-delete-form" method="post" action="<?= app_url('index.php?page=gestionnaire-ressources') ?>">
            <input type="hidden" name="action" value="delete_resource">
            <input type="hidden" name="resource_id" value="<?= (int) $resource['id'] ?>">
            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
            <p><?= lang_text('Une ressource réservée ne peut pas être supprimée.') ?></p>
            <button class="manager-action-button manager-action-button--danger" type="submit"><?= lang_text('Supprimer la ressource') ?></button>
        </form>
    </section>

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
                <?php if (!$resource['available']): ?>
                    <p class="resource-detail-feedback" role="status"><?= lang_text('Ressource indisponible : retirez ses réservations existantes.') ?></p>
                <?php endif; ?>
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
                                    <?= !$resource['available'] && !$session['reserved'] ? 'disabled' : '' ?>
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
