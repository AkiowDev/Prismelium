<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>" data-theme="<?= ($_SESSION['theme_mode'] ?? 'Clair') === 'Sombre' ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= lang_text('Expérimentation — LIUM') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="experimentationParticipant.css">
    <link rel="stylesheet" href="../../Enseignant-chercheur/css/stylesThemeDesktop.css?v=8">
    <link rel="stylesheet" href="../../components/mention-special.css?v=1">
</head>
<body>
    <div class="application">
        <div class="version-bureau">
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

    <main class="contenu-principal">

        <section class="section-experience" aria-labelledby="titre-experience">
            <div class="titre-page">
                <h2 id="titre-experience"><?= htmlspecialchars($expe['Nom_Exp'] ?? '', ENT_QUOTES, 'UTF-8') ?></h2>
            </div>
            <div class="desc"><?= lang_text('Description :') ?> <?= htmlspecialchars($expe['Desc_Exp'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
            <div class="periode"><?= lang_text('Période :') ?>
                <?= !empty($expe['Date_Debut_Exp']) ? (new DateTimeImmutable((string) $expe['Date_Debut_Exp']))->format(language_code() === 'EN' ? 'm/d/Y' : 'd/m/Y') : '' ?>
                -
                <?= !empty($expe['Date_Fin_Exp']) ? (new DateTimeImmutable((string) $expe['Date_Fin_Exp']))->format(language_code() === 'EN' ? 'm/d/Y' : 'd/m/Y') : '' ?>
            </div>
            <div class="equipe"><?= lang_text('Projet dirigé par :') ?> <?= htmlspecialchars($expe['Nom_Equipe'] ?? '', ENT_QUOTES, 'UTF-8') ?></div>
            <div class="statut_insc"><?= lang_text('Inscrit :') ?> <?= lang_text((string) $statut_insc) ?></div>

            <?php if (trim((string) $statut_insc) === 'Non'): ?>
                <form method="POST" action="experimentationParticipantController.php">
                    <input type="hidden" name="id_exp" value="<?= htmlspecialchars((string) $exp_id, ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" name="action" value="inscription" class="btn-inscription">
                        <?= lang_text('Inscription') ?>
                    </button>
                </form>
            <?php endif; ?>
        </section>
    </main>
        </div>
    </div>

        <?php require dirname(__DIR__, 2) . '/components/mention-special.php'; ?>
</body>
</html>