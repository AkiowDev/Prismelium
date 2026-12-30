<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>" data-theme="<?= ($_SESSION['theme_mode'] ?? 'Clair') === 'Sombre' ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= lang_text('Gestion des inscriptions — Bureau') ?></title>
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesGEDesktop.css?v=8') ?>">
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesGestionInscriptionsDesktop.css?v=2') ?>">
    <link rel="stylesheet" href="<?= app_url('components/mention-special.css?v=1') ?>">
</head>
<body>
    <div class="application">
        <div class="version-bureau">
            <aside class="barre-laterale" aria-label="<?= lang_text('Navigation principale') ?>">
                <a class="barre-laterale__marque" href="<?= app_url('index.php?page=enseignant-chercheur') ?>" aria-label="<?= lang_text('Accueil') ?>">
                    <img class="barre-laterale__logo-cerveau" src="<?= app_url('images/brain-logo.png') ?>" alt="">
                </a>
                <nav class="barre-laterale__navigation">
                    <a href="<?= app_url('index.php?page=retributions') ?>"><?= lang_text('Rétributions') ?></a>
                    <a href="<?= app_url('index.php?page=experimentations') ?>"><?= lang_text('Expérimentations') ?></a>
                    <a href="<?= app_url('index.php?page=inscriptions') ?>" aria-current="page"><?= lang_text('Inscriptions') ?></a>
                    <a href="<?= app_url('index.php?page=planning') ?>"><?= lang_text('Gestion Planning') ?></a>
                    <a href="<?= app_url('Messagerie/messagerie.php') ?>"><?= lang_text('Messagerie') ?></a>
                    <a href="<?= app_url('index.php?page=parametres') ?>"><?= lang_text('Paramètres') ?></a>
                </nav>
                <img class="barre-laterale__logo-universite" src="<?= app_url('images/university-logo.png') ?>" alt="<?= lang_text('Le Mans Université') ?>">
            </aside>

            <main class="contenu-principal page-inscriptions">
                <header class="entete-page entete-inscriptions">
                    <h1><?= lang_text('Gestion des inscriptions') ?></h1>
                    <img class="separateur-page" src="<?= app_url('images/divider.svg') ?>" alt="" aria-hidden="true">
                </header>
                <?php if ($notice === 'accepted'): ?>
                    <p class="inscriptions-notice inscriptions-notice--success" role="status"><?= lang_text('La demande d’inscription a été validée.') ?></p>
                <?php elseif ($notice === 'refused'): ?>
                    <p class="inscriptions-notice inscriptions-notice--success" role="status"><?= lang_text('La demande d’inscription a été refusée.') ?></p>
                <?php endif; ?>
                <?php if ($actionError !== ''): ?>
                    <p class="inscriptions-notice inscriptions-notice--error" role="alert"><?= lang_text($actionError) ?></p>
                <?php endif; ?>

                <section class="liste-inscriptions" aria-labelledby="titre-liste-inscriptions">
                    <h2 id="titre-liste-inscriptions"><?= lang_text('Liste des inscriptions') ?></h2>
                    <?php if ($cards !== []): ?>
                        <div class="grille-inscriptions">
                            <?php foreach ($cards as $card): ?>
                                <button class="carte-inscription" type="button" data-inscription="<?= htmlspecialchars($card['data'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>" aria-label="<?= lang_text('Ouvrir la demande de {name}', ['name' => $card['name']]) ?>">
                                    <img src="<?= app_url('images/inscription-profile.png') ?>" alt="" aria-hidden="true">
                                    <span class="carte-inscription__nom"><?= htmlspecialchars($card['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
                                    <span class="carte-inscription__experience"><?= htmlspecialchars($card['experiment'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="inscriptions-vides"><?= lang_text('Aucune demande d’inscription en attente.') ?></p>
                    <?php endif; ?>
                </section>
            </main>
        </div>
    </div>

    <dialog class="overlay-inscription" id="overlay-inscription" aria-labelledby="overlay-nom">
        <form class="overlay-inscription__contenu" method="post" id="decision-inscription">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="user_id" id="overlay-user-id">
            <input type="hidden" name="session_id" id="overlay-session-id">
            <div class="overlay-inscription__profil">
                <div class="overlay-inscription__identite">
                    <img src="<?= app_url('images/inscription-profile.png') ?>" alt="" aria-hidden="true">
                    <button class="bouton-profil" type="button" id="bouton-profil" aria-expanded="false"><?= lang_text('Voir profile') ?></button>
                </div>
                <div class="overlay-inscription__informations">
                    <h2 id="overlay-nom"></h2>
                    <p><strong><?= lang_text('Âge:') ?></strong> <span id="overlay-age"></span></p>
                    <p><strong><?= lang_text('Email:') ?></strong> <a id="overlay-email"></a></p>
                </div>
            </div>
            <dl class="overlay-inscription__profil-detail" id="overlay-profil-detail" hidden>
                <div><dt><?= lang_text('Téléphone') ?></dt><dd id="overlay-telephone"></dd></div>
                <div><dt><?= lang_text('Genre') ?></dt><dd id="overlay-genre"></dd></div>
                <div><dt><?= lang_text('Langue') ?></dt><dd id="overlay-langue"></dd></div>
                <div><dt><?= lang_text('Profil') ?></dt><dd id="overlay-description"></dd></div>
            </dl>
            <section class="overlay-inscription__demande" aria-labelledby="overlay-experience-label">
                <h3 id="overlay-experience-label"><?= lang_text('Expérimentation voulu :') ?></h3>
                <p id="overlay-experience"></p>
                <p class="overlay-inscription__session" id="overlay-session"></p>
            </section>
            <section class="overlay-inscription__consentements" aria-labelledby="overlay-consentements-title">
                <h3 id="overlay-consentements-title"><?= lang_text('Liste des consentements :') ?></h3>
                <ul id="overlay-documents"></ul>
                <p id="overlay-documents-vides"><?= lang_text('Aucun document de consentement associé.') ?></p>
            </section>
            <div class="overlay-inscription__actions">
                <button class="bouton-decision bouton-decision--valider" type="submit" name="action" value="accept"><?= lang_text('Valider') ?></button>
                <button class="bouton-decision bouton-decision--refuser" type="submit" name="action" value="refuse"><?= lang_text('Refuser') ?></button>
            </div>
        </form>
    </dialog>
    <script src="<?= app_url('Enseignant-chercheur/js/gestion-inscriptions.js?v=2') ?>"></script>
    <?php require dirname(__DIR__, 3) . '/components/mention-special.php'; ?>
</body>
</html>
