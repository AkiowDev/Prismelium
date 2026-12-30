<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>" data-theme="<?= ($_SESSION['theme_mode'] ?? 'Clair') === 'Sombre' ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= lang_text('Expérimentations — LIUM') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="experimentationsParticipant.css">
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

        <section class="section-experiences" aria-labelledby="titre-experiences-bureau">
            <div class="barre-outils-experiences">
                <h2 id="titre-experiences-bureau"><?= lang_text('Liste des expérimentations') ?></h2>
                <form class="recherche" method="get" role="search">
                    <label class="texte-masque" for="recherche-experience-bureau"><?= lang_text('Rechercher une expérimentation') ?></label>
                    <img class="recherche__icone" src="../../images/search.png" alt="">
                    <input
                        id="recherche-experience-bureau"
                        name="q"
                        type="search"
                        placeholder="<?= lang_text('Rechercher') ?>"
                        value="<?= htmlspecialchars($searchTerm, ENT_QUOTES, 'UTF-8') ?>"
                    >
                    <button class="recherche__filtre" type="button" aria-label="<?= lang_text('Filtrer les expérimentations') ?>">
                        <img src="../../images/filter.svg" alt="">
                    </button>
                </form>
            </div>

            <?php if ($visibleExperiments !== []): ?>
                <div class="grille-experiences">
                    <?php foreach ($visibleExperiments as $index => $experiment): ?>
                        <article class="carte-experience" aria-label="<?= htmlspecialchars($experiment['title'], ENT_QUOTES, 'UTF-8') ?> <?= $index + 1 ?>">
                            <a href="http://localhost/Prismelium/Participant/experimentationParticipant/experimentationParticipantController.php?id=<?= urlencode((string) ($experiment['id'] ?? $index)) ?>" class="carte-experience__lien">
                                <div
                                    class="carte-experience__couleur"
                                    style="--couleur-carte: <?= htmlspecialchars($experiment['color'], ENT_QUOTES, 'UTF-8') ?>"
                                    aria-hidden="true"
                                ></div>
                                <div class="carte-experience__intitule">
                                    <?= htmlspecialchars($experiment['title'], ENT_QUOTES, 'UTF-8') ?>
                                </div>
                            </a>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="etat-vide"><?= lang_text('Aucune expérimentation ne correspond à « {query} ».', ['query' => $searchTerm]) ?></p>
            <?php endif; ?>
        </section>
    </main>
</div>

    </div>
    <?php require dirname(__DIR__, 2) . '/components/mention-special.php'; ?>
</body>
</html>