<?php
$pageTitle = 'Ressource';
$activePage = 'resources';

$experiments = [
    'Expérimentation 3',
    'Expérimentation 7',
    'Expérimentation 11',
    'Expérimentation 12',
    'Expérimentation 17',
    'Expérimentation 21',
];

ob_start();
?>
<section class="manager-screen resource-detail-screen">
    <h2 class="manager-detail-title">Page *Nom Ressource*</h2>
    <p class="manager-detail-description">
        Description : Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
        Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in
        reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in
        culpa qui officia deserunt mollit anim id est laborum.
    </p>
    <p class="resource-detail-screen__association">Associé à : Aucune expérience</p>

    <div class="resource-association-form">
        <div class="resource-association-form__selection" aria-label="Choisir une expérimentation">
            <div class="resource-association-form__input">
                <span aria-hidden="true"></span>
                <button type="button" aria-label="Effacer la sélection">×</button>
            </div>
            <ul class="resource-association-form__options">
                <?php foreach ($experiments as $experiment): ?>
                    <li><?= htmlspecialchars($experiment, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <button class="manager-action-button" type="button">Valider</button>
        <button class="manager-action-button" type="button">Dissocier</button>
    </div>
</section>
<?php
$pageContent = ob_get_clean();
require __DIR__ . '/_layout.php';
