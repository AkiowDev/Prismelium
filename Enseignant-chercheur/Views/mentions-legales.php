<?php
$homePath = 'index.php?page=connexion';
switch (filter_var($_SESSION['user_role'] ?? null, FILTER_VALIDATE_INT)) {
    case 1:
        $homePath = 'index.php?page=enseignant-chercheur';
        break;
    case 2:
        $homePath = 'Gestionnaire/menuGest/menuGest.php';
        break;
    case 3:
        $homePath = 'Participant/accueilParticipant/accueilParticipantController.php';
        break;
}
$homeUrl = app_url($homePath);
?>
<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>" data-theme="<?= ($_SESSION['theme_mode'] ?? 'Clair') === 'Sombre' ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= lang_text('Mentions légales') ?> — Prismelium</title>
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesGEDesktop.css?v=9') ?>">
    <link rel="stylesheet" href="<?= app_url('components/mentions-legales.css?v=2') ?>">
    <link rel="stylesheet" href="<?= app_url('components/mention-special.css?v=1') ?>">
</head>
<body class="mentions-legales-page">
    <aside class="barre-laterale" aria-label="<?= lang_text('Navigation principale') ?>">
        <a class="barre-laterale__marque" href="<?= htmlspecialchars($homeUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" aria-label="<?= lang_text('Accueil') ?>">
            <img class="barre-laterale__logo-cerveau" src="<?= app_url('images/brain-logo.png') ?>" alt="">
        </a>
        <nav class="barre-laterale__navigation">
            <a href="<?= htmlspecialchars($homeUrl, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"><?= lang_text('Accueil') ?></a>
        </nav>
        <img class="barre-laterale__logo-universite" src="<?= app_url('images/university-logo.png') ?>" alt="<?= lang_text('Le Mans Université') ?>">
    </aside>

    <main class="mentions-legales">
        <div class="mentions-legales__contenu">
            <h1><?= lang_text('Mentions légales') ?></h1>

            <section aria-labelledby="mentions-direction-publication">
                <h2 id="mentions-direction-publication"><?= lang_text('Direction de la publication') ?></h2>
                <p><?= lang_text('Mme Delphine Letort, Présidente de Le Mans Université') ?></p>
            </section>

            <section aria-labelledby="mentions-responsable-site">
                <h2 id="mentions-responsable-site"><?= lang_text('Responsable du site') ?></h2>
                <address>
                    <span><?= lang_text('Le Mans Université') ?></span>
                    <span><?= lang_text('Avenue Olivier Messiaen') ?></span>
                    <span><?= lang_text('72085 Le Mans Cedex 9') ?></span>
                    <span><strong><?= lang_text('Tél. :') ?></strong> <a href="tel:+33243833000">02 43 83 30 00</a></span>
                    <span><a href="mailto:contact@univ-lemans.fr">contact@univ-lemans.fr</a></span>
                </address>
            </section>

            <section aria-labelledby="mentions-hebergement">
                <h2 id="mentions-hebergement"><?= lang_text('Hébergement') ?></h2>
                <p><?= lang_text('Le site est hébergé par la Direction du Numérique de Le Mans Université.') ?></p>
                <p><a href="mailto:dnum@univ-lemans.fr">dnum@univ-lemans.fr</a></p>
            </section>

            <section aria-labelledby="mentions-objectifs">
                <h2 id="mentions-objectifs"><?= lang_text('Objectifs des contenus') ?></h2>
                <p><?= lang_text('Prismelium est une plateforme de projet dédiée à la gestion des expérimentations universitaires, de leurs séances et des inscriptions des participants.') ?></p>
                <p>
                    <?= lang_text('Pour signaler une erreur dans les contenus, contactez') ?>
                    <a href="mailto:webmaster@univ-lemans.fr">webmaster@univ-lemans.fr</a>.
                </p>
            </section>

            <section aria-labelledby="mentions-droits">
                <h2 id="mentions-droits"><?= lang_text('Droits d’auteur et propriété intellectuelle') ?></h2>
                <p><?= lang_text('Les contenus et éléments visuels de Prismelium restent soumis aux droits de leurs auteurs et aux licences applicables. Toute réutilisation doit respecter ces droits.') ?></p>
            </section>

            <section aria-labelledby="mentions-donnees">
                <h2 id="mentions-donnees"><?= lang_text('Données personnelles') ?></h2>
                <p><?= lang_text('La plateforme peut traiter les informations de compte et les données liées aux expérimentations nécessaires à son fonctionnement. Pour toute question relative à ces données ou à l’exercice de vos droits, contactez Le Mans Université.') ?></p>
                <p><a href="mailto:contact@univ-lemans.fr">contact@univ-lemans.fr</a></p>
            </section>
        </div>
    </main>

    <?php require dirname(__DIR__, 2) . '/components/mention-special.php'; ?>
</body>
</html>
