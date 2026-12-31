<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="menuGest.css?v=3">
    <link rel="stylesheet" href="../../components/mention-special.css?v=1">
    <title><?= lang_text('Prismelium - Gestionnaire') ?></title>
</head>
<body>
    <div class="barre_laterale">

        <a class="barre-laterale__marque" href="#" aria-label="<?= lang_text('Accueil') ?>">
            <img
                class="barre-laterale__logo-cerveau"
                src="../../images/brain-logo.png"
                alt="Prismelium"
            >
        </a>

        <nav class="barre-laterale__navigation" aria-label="<?= lang_text('Navigation principale') ?>">
            <a href="../views/ressources.php"><?= lang_text('Liste des ressources') ?></a>
            <a href="../views/experimentations.php"><?= lang_text('Expérimentations') ?></a>
            <a href="../views/planning.php"><?= lang_text('Gestion Planning') ?></a>
            <a href="http://localhost/Prismelium/Messagerie/messagerie.php"><?= lang_text('Messagerie') ?></a>
            <a href="../../index.php?page=parametres"><?= lang_text('Paramètres') ?></a>
        </nav>

        <img
            class="barre-laterale__logo-universite"
            src="../../images/university-logo.png"
            alt="<?= lang_text('Le Mans Université') ?>"
        >

    </div>

    <div class="contenu-principal">
        <div class="title">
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

    <div class="indic-page">
        <h2><?= lang_text('Page Gestionnaire') ?></h2>
    </div>
            
            <div class="contenu-accueil">
                <section class="planning" id="planning" aria-labelledby="titre-planning-bureau">
                    <h2 class="planning__titre" id="titre-planning-bureau"><?= lang_text('Planning') ?></h2>

                    <div class="planning__liste">
                        <?php if (!empty($planningDays)): ?>
                            <?php foreach ($planningDays as $day): ?>
                                <article class="planning__jour">
                                    <div class="planning__informations">
                                        <p class="planning__date"><?= htmlspecialchars($day['date'], ENT_QUOTES, 'UTF-8') ?></p>
                                        <p class="planning__evenements"><?= lang_text('{count} séance(s)', ['count' => $day['events']]) ?></p>
                                    </div>
                                    <img
                                        class="planning__statut"
                                        src="../../images/<?= $day['current'] ? 'planning-status-today.svg' : 'planning-status-inactive.svg' ?>"
                                        alt=""
                                        aria-hidden="true"
                                    >
                                </article>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="planning__vide"><?= lang_text('Aucune séance à venir.') ?></p>
                        <?php endif; ?>
                    </div>
                </section>
                            
                <div class="cartes-container">
                    <a href="../views/planning.php" class="carte carte--planning">
                        <div class="carte__visuel">
                            <img src="../../images/planning.png" alt="<?= lang_text('Illustration Planning') ?>">
                        </div>
                        <div class="carte__pied">
                            <span class="carte__titre"><?= lang_text('Planning') ?></span>
                        </div>
                    </a>

                    <a href="../views/experimentation-detail.php" class="carte carte--experimentation">
                        <div class="carte__visuel">
                            <img src="../../images/experimentations.png" alt="<?= lang_text('Illustration Prochaine expérimentation') ?>">
                        </div>
                        <div class="carte__pied">
                            <span class="carte__titre"><?= lang_text('Prochaine expérimentation') ?></span>
                        </div>
                    </a>
                </div>
            </div>
</div>
<?php require dirname(__DIR__, 2) . '/components/mention-special.php'; ?>
</body>
</html>