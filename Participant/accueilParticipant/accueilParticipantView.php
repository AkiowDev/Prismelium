<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>" data-theme="<?= ($_SESSION['theme_mode'] ?? 'Clair') === 'Sombre' ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <title><?= lang_text('Accueil - LIUM') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="accueilParticipant.css">
    <link rel="stylesheet" href="../../Enseignant-chercheur/css/stylesThemeDesktop.css?v=8">
    <link rel="stylesheet" href="../../components/mention-special.css?v=1">
</head>
<body>

    <div class="layout-container">
        <aside class="barre-laterale" aria-label="<?= lang_text('Navigation principale') ?>">
            <a class="barre-laterale__marque" href="http://localhost/Prismelium/Participant/accueilParticipant/accueilParticipantController.php" aria-label="<?= lang_text('Accueil') ?>">
                <img class="barre-laterale__logo-cerveau" src="../../images/brain-logo.png" alt="">
            </a>
            <nav class="barre-laterale__navigation">
                <a href="http://localhost/Prismelium/Participant/experimentationsParticipant/experimentationsParticipantController.php"><?= lang_text('Expérimentations') ?></a>
                <a href="http://localhost/Prismelium/Messagerie/messagerie.php"><?= lang_text('Messagerie') ?></a>
                <a href="http://localhost/Prismelium/Participant/planningParticipant/planningParticipantController.php"><?= lang_text('Planning') ?></a>
                <a href="../../index.php?page=parametres"><?= lang_text('Paramètres') ?></a>
            </nav>
            <img class="barre-laterale__logo-universite" src="../../images/university-logo.png" alt="<?= lang_text('Le Mans Université') ?>">
        </aside>

        <main class="main">
            <div class="haut-page">
                <div class="bienvenue">
                    <h1><?= lang_text('Bienvenue {name}', ['name' => $user['Prenom_User'] ?? '']) ?></h1>
                </div>
                <div class="profil">
                    <img class="photo-profil"
                        src="../../images/profil.png"
                        alt="<?= lang_text('Photo de profil utilisateur') ?>">
                    <div class="nom_user">
                        <h2><?php echo htmlspecialchars($user['Prenom_User'] ?? ''), " ", htmlspecialchars($user['Nom_User'] ?? ''); ?></h2>
                    </div>
                    <a href="../../Messagerie/Deconnexion.php">
                        <img class="i-button"
                            src="../../images/button_i.png"
                            alt="<?= lang_text('Bouton i orange') ?>">
                    </a>
                </div>
            </div>

            <div class="titre-page"><?= lang_text('Page d\'accueil') ?></div>
            
            <div class="contenu-accueil">
                <section class="planning" id="planning" aria-labelledby="titre-planning-bureau">
                    <h2 class="planning__titre" id="titre-planning-bureau"><?= lang_text('Planning') ?></h2>

                    <div class="planning__liste">
                        <?php if (!empty($planningDays)): ?>
                            <?php foreach ($planningDays as $day): ?>
                                <article class="planning__jour">
                                    <div class="planning__informations">
                                        <p class="planning__date"><?= htmlspecialchars($day['date'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p class="planning__evenements"><?= lang_text($day['events']) ?></p>
                                    </div>
                                    <img
                                        class="planning__statut"
                                        src="../../images/<?= $day['current'] ? 'planning-status-today.svg' : 'planning-status-inactive.svg' ?>"
                                        alt=""
                                        aria-hidden="true"
                                    >
                                </article>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </section>
                            
                <div class="cartes-container">
                    <a href="#" class="carte carte--planning">
                        <div class="carte__visuel">
                            <img src="../../images/planning.png" alt="<?= lang_text('Illustration Planning') ?>">
                        </div>
                        <div class="carte__pied">
                            <span class="carte__titre"><?= lang_text('Planning') ?></span>
                        </div>
                    </a>

                    <a href="#" class="carte carte--experimentation">
                        <div class="carte__visuel">
                            <img src="../../images/experimentations.png" alt="<?= lang_text('Illustration Prochaine expérimentation') ?>">
                        </div>
                        <div class="carte__pied">
                            <span class="carte__titre"><?= lang_text('Prochaine expérimentation') ?></span>
                        </div>
                    </a>
                </div>
            </div>

        </main>
    </div>

    <?php require dirname(__DIR__, 2) . '/components/mention-special.php'; ?>
</body>
</html>