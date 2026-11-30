<?php
/** @var array $contacts */
/** @var array $recherche */

?>
<link rel="stylesheet" href="<?= app_url('Messagerie/messagerie.css') ?>">

<div class="contacts-container">

    <form method="GET" action="<?= app_url('Messagerie/contacts.php') ?>" class="recherche-contacts">
        <input
            type="text"
            name="recherche"
            placeholder="<?= lang_text('Rechercher un nom, prénom ou e-mail...') ?>"
            value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit"><?= lang_text('Rechercher') ?></button>
    </form>

    <div class="liste-contacts">

        <?php if (count($contacts) > 0): ?>

            <?php foreach ($contacts as $contact): ?>

                <div class="contact">

                    <h3>
                        <?= htmlspecialchars(
                            $contact['Prenom_User'] . ' ' . $contact['Nom_User'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars(
                            $contact['Mail_User'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p><?= lang_text('Aucun contact trouvé.') ?></p>

        <?php endif; ?>

    </div>

</div>