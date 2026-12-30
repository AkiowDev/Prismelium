<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>" data-theme="<?= ($_SESSION['theme_mode'] ?? 'Clair') === 'Sombre' ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= lang_text('Paramètres') ?> — Prismelium</title>
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesGEDesktop.css?v=8') ?>">
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesParametresDesktop.css?v=1') ?>">
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesThemeDesktop.css?v=8') ?>">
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
                    <?php if ((int) ($_SESSION['user_role'] ?? 0) === 1): ?>
                        <a href="<?= app_url('index.php?page=retributions') ?>"><?= lang_text('Rétributions') ?></a>
                        <a href="<?= app_url('index.php?page=experimentations') ?>"><?= lang_text('Expérimentations') ?></a>
                        <a href="<?= app_url('index.php?page=inscriptions') ?>"><?= lang_text('Inscriptions') ?></a>
                        <a href="<?= app_url('index.php?page=planning') ?>"><?= lang_text('Gestion Planning') ?></a>
                        <a href="<?= app_url('Messagerie/messagerie.php') ?>"><?= lang_text('Messagerie') ?></a>
                    <?php elseif ((int) ($_SESSION['user_role'] ?? 0) === 3): ?>
                        <a href="<?= app_url('Participant/accueilParticipant/accueilParticipantController.php') ?>"><?= lang_text('Accueil') ?></a>
                        <a href="<?= app_url('Participant/experimentationsParticipant/experimentationsParticipantController.php') ?>"><?= lang_text('Expérimentations') ?></a>
                        <a href="<?= app_url('Messagerie/messagerie.php') ?>"><?= lang_text('Messagerie') ?></a>
                        <a href="<?= app_url('Participant/planningParticipant/planningParticipantController.php') ?>"><?= lang_text('Planning') ?></a>
                    <?php else: ?>
                        <a href="<?= app_url('Gestionnaire/menuGest/menuGest.php') ?>"><?= lang_text('Accueil') ?></a>
                        <a href="<?= app_url('Messagerie/messagerie.php') ?>"><?= lang_text('Messagerie') ?></a>
                    <?php endif; ?>
                    <a href="<?= app_url('index.php?page=parametres') ?>" aria-current="page"><?= lang_text('Paramètres') ?></a>
                </nav>
                <img class="barre-laterale__logo-universite" src="<?= app_url('images/university-logo.png') ?>" alt="<?= lang_text('Le Mans Université') ?>">
            </aside>

            <main class="contenu-principal page-parametres">
                <header class="entete-page">
                    <h1><?= lang_text('Paramètres') ?></h1>
                    <img class="separateur-page" src="<?= app_url('images/divider.svg') ?>" alt="" aria-hidden="true">
                </header>

                <?php if ($actionError !== ''): ?>
                    <p class="parametres-message parametres-message--erreur" role="alert">
                        <?= lang_text($actionError) ?>
                    </p>
                <?php elseif (in_array($notice, ['saved', 'language_saved'], true)): ?>
                    <p class="parametres-message parametres-message--succes" role="status">
                        <?= $notice === 'language_saved'
                            ? lang_text('Votre langue a été enregistrée.')
                            : lang_text('Votre préférence d’affichage a été enregistrée.') ?>
                    </p>
                <?php endif; ?>

                <?php if (in_array((int) ($_SESSION['user_role'] ?? 0), [1, 3], true)): ?>
                <section class="parametres-section" aria-labelledby="titre-apparence">
                    <h2 id="titre-apparence"><?= lang_text('Apparence') ?></h2>
                    <p class="parametres-section__description">
                        <?= lang_text('Choisissez le thème utilisé dans votre espace.') ?>
                    </p>

                    <form class="parametres-formulaire" method="post">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <fieldset class="parametres-themes">
                            <legend><?= lang_text('Mode d’affichage') ?></legend>
                            <label class="parametres-theme">
                                <input type="radio" name="theme_mode" value="Clair" <?= $themeMode === 'Clair' ? 'checked' : '' ?>>
                                <span class="parametres-theme__aperçu parametres-theme__aperçu--clair" aria-hidden="true"></span>
                                <span class="parametres-theme__texte">
                                    <strong><?= lang_text('Clair') ?></strong>
                                    <small><?= lang_text('Fond clair et texte sombre') ?></small>
                                </span>
                            </label>
                            <label class="parametres-theme">
                                <input type="radio" name="theme_mode" value="Sombre" <?= $themeMode === 'Sombre' ? 'checked' : '' ?>>
                                <span class="parametres-theme__aperçu parametres-theme__aperçu--sombre" aria-hidden="true"></span>
                                <span class="parametres-theme__texte">
                                    <strong><?= lang_text('Sombre') ?></strong>
                                    <small><?= lang_text('Fond foncé et texte clair') ?></small>
                                </span>
                            </label>
                        </fieldset>

                        <button class="parametres-bouton" type="submit"><?= lang_text('Enregistrer') ?></button>
                    </form>
                </section>
                <?php endif; ?>

                <section class="parametres-section" aria-labelledby="titre-langue">
                    <h2 id="titre-langue"><?= lang_text('Langue') ?></h2>
                    <p class="parametres-section__description">
                        <?= lang_text('Choisissez la langue de l’interface.') ?>
                    </p>
                    <form class="parametres-formulaire" method="post">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <fieldset class="parametres-themes">
                            <legend><?= lang_text('Langue') ?></legend>
                            <label class="parametres-theme">
                                <input type="radio" name="language_code" value="FR" <?= $languageCode === 'FR' ? 'checked' : '' ?>>
                                <span class="parametres-theme__texte">
                                    <strong><?= lang_text('Français') ?></strong>
                                </span>
                            </label>
                            <label class="parametres-theme">
                                <input type="radio" name="language_code" value="EN" <?= $languageCode === 'EN' ? 'checked' : '' ?>>
                                <span class="parametres-theme__texte">
                                    <strong><?= lang_text('Anglais') ?></strong>
                                </span>
                            </label>
                        </fieldset>
                        <button class="parametres-bouton" type="submit"><?= lang_text('Enregistrer') ?></button>
                    </form>
                </section>
            </main>
        </div>
    </div>
    <?php require dirname(__DIR__, 3) . '/components/mention-special.php'; ?>
</body>
</html>
