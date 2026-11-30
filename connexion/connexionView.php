<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>">
<head>
    <meta charset="UTF-8">
    <title><?= lang_text('Connexion - LIUM') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= app_url('connexion/connexion.css') ?>">
</head>
<body>
    <div class="page">
        <div class="img_haut"></div>
        <div class="img_bas"></div>

        <div class="gauche">
            <div class="logo"></div>
            <form action="<?= app_url('index.php?page=connexion') ?>" method="POST">
                <?php if (!empty($erreur)): ?>
                    <div class="error-msg"><?= lang_text($erreur) ?></div>
                <?php endif; ?>
                <div class="champ_mail">
                    <div class="mail">
                        <input type="text" id="mail" name="mail" placeholder="<?= lang_text('Identifiant...') ?>" required>
                    </div>
                </div>
                <div class="champs_id"><?= lang_text('Vous devez entrer votre identifiant.') ?></div>
                <div class="champ_mdp">
                    <div class="mdp">
                        <input type="password" id="password" name="password" placeholder="<?= lang_text('Mot de passe...') ?>" required>
                    </div>
                </div>
                <a href="#" class="mdp_oublie"><?= lang_text('Mot de passe oublié ?') ?></a>
                <button type="submit" class="bouton_connexion">
                    <span class="connexion"><?= lang_text('Se connecter') ?></span>
                </button>
            </form>

            <div class="msg_secu">
                <?= lang_text('Pour des raisons de sécurité, veuillez vous déconnecter et fermer votre navigateur lorsque vous avez fini d\'accéder aux services authentifiés.') ?>
            </div>
        </div>
    </div>
</body>
</html>