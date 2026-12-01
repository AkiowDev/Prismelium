
<link rel="stylesheet" href="<?= app_url('Messagerie/rediger.css') ?>">
<link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesThemeDesktop.css?v=8') ?>">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <title><?= lang_text('Prismelium - Rédiger') ?></title>
<div class="rediger_message" data-theme="<?= ($_SESSION['theme_mode'] ?? 'Clair') === 'Sombre' ? 'dark' : 'light' ?>">

    <h2><?= lang_text('Nouveau message') ?></h2>

    <!-- Recherche du destinataire -->
    <form action="<?= app_url('Messagerie/rediger.php') ?>" method="POST">

        <label for="mail_destinataire">
            <?= lang_text('Adresse mail du destinataire :') ?>
        </label>

        <input
            type="text"
            id="mail_destinataire"
            name="mail_destinataire"
            value="<?= htmlspecialchars($recherche ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
            placeholder="<?= lang_text('Saisir une adresse mail') ?>"
            required
        >

        <button type="submit" name="rechercher">
            <?= lang_text('Rechercher') ?>
        </button>

    </form>

    <!-- Affichage des résultats -->
    <?php if (!empty($utilisateurs)): ?>

        <h3><?= lang_text('Résultats :') ?></h3>

        <?php foreach ($utilisateurs as $utilisateur): ?>

            <form action="<?= app_url('Messagerie/rediger.php') ?>" method="POST">

                <input
                    type="hidden"
                    name="id_destinataire"
                    value="<?= (int)$utilisateur['Id_User'] ?>"
                >

                <button type="submit" name="selectionner">
                    <?= htmlspecialchars($utilisateur['Mail_User']) ?>
                </button>

            </form>

        <?php endforeach; ?>

    <?php endif; ?>

    <!-- Zone de rédaction -->
    <?php if (!empty($id_destinataire)): ?>

        <form action="<?= app_url('Messagerie/rediger.php') ?>" method="POST">

            <input
                type="hidden"
                name="id_destinataire"
                value="<?= (int)$id_destinataire ?>"
            >

            <?php if (!empty($destinataire)): ?>

            <h3>
                <?= lang_text('Envoyer à') ?>
                <?= htmlspecialchars($destinataire['Prenom_User']) ?>
                <?= htmlspecialchars($destinataire['Nom_User']) ?> :
            </h3>

<?php endif; ?>

            <textarea id="contenu" name="contenu" required></textarea>

            <button type="submit" name="envoyer">
                <?= lang_text('Envoyer') ?>
            </button>
            <button type="submit" name="brouillon">
                <?= lang_text('Enregistrer comme brouillon') ?>
            </button>
        </form>

    <?php endif; ?>

    <a href="<?= app_url('Messagerie/messagerie.php') ?>"><?= lang_text('Retour à la messagerie') ?></a>
</div>