<?php
$escape = static fn (mixed $value): string => htmlspecialchars(
    is_scalar($value) ? (string) $value : '',
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
?>
<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>" data-theme="<?= ($_SESSION['theme_mode'] ?? 'Clair') === 'Sombre' ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= lang_text('Paramètres') ?> — Prismelium</title>
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesGEDesktop.css?v=11') ?>">
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesParametresDesktop.css?v=2') ?>">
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
                <nav class="barre-laterale__navigation<?= (int) ($_SESSION['user_role'] ?? 0) === 2 ? ' barre-laterale__navigation--gestionnaire' : '' ?>">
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
                    <?php elseif ((int) ($_SESSION['user_role'] ?? 0) === 2): ?>
                        <a href="<?= app_url('index.php?page=gestionnaire-ressources') ?>"><?= lang_text('Liste des ressources') ?></a>
                        <a href="<?= app_url('index.php?page=gestionnaire-experimentations') ?>"><?= lang_text('Expérimentations') ?></a>
                        <a href="<?= app_url('index.php?page=gestionnaire-planning') ?>"><?= lang_text('Gestion Planning') ?></a>
                        <a href="<?= app_url('Messagerie/messagerie.php') ?>"><?= lang_text('Messagerie') ?></a>
                    <?php else: ?>
                        <a href="<?= app_url('index.php?page=gestionnaire') ?>"><?= lang_text('Accueil') ?></a>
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
                <?php elseif (in_array($notice, ['saved', 'language_saved', 'account_saved'], true)): ?>
                    <p class="parametres-message parametres-message--succes" role="status">
                        <?php if ($notice === 'language_saved'): ?>
                            <?= lang_text('Votre langue a été enregistrée.') ?>
                        <?php elseif ($notice === 'account_saved'): ?>
                            <?= lang_text('Le profil a été mis à jour.') ?>
                        <?php else: ?>
                            <?= lang_text('Votre préférence d’affichage a été enregistrée.') ?>
                        <?php endif; ?>
                    </p>
                <?php endif; ?>

                <section class="parametres-section" aria-labelledby="titre-profil-utilisateur">
                    <h2 id="titre-profil-utilisateur"><?= lang_text('Profil utilisateur') ?></h2>
                    <p class="parametres-section__description">
                        <?= lang_text('Modifiez les informations de votre compte. Le nom affiché est composé du prénom et du nom.') ?>
                    </p>
                    <form class="parametres-formulaire" method="post">
                        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                        <input type="hidden" name="account_profile" value="1">

                        <div class="parametres-profil-champs">
                            <label>
                                <span><?= lang_text('Adresse e-mail') ?></span>
                                <input
                                    type="email"
                                    name="account_email"
                                    value="<?= $escape($profileValues['email']) ?>"
                                    maxlength="100"
                                    autocomplete="email"
                                    required
                                >
                            </label>
                            <label>
                                <span><?= lang_text('Prénom') ?></span>
                                <input
                                    type="text"
                                    name="first_name"
                                    value="<?= $escape($profileValues['firstName']) ?>"
                                    maxlength="50"
                                    autocomplete="given-name"
                                    required
                                >
                            </label>
                            <label>
                                <span><?= lang_text('Nom') ?></span>
                                <input
                                    type="text"
                                    name="last_name"
                                    value="<?= $escape($profileValues['lastName']) ?>"
                                    maxlength="50"
                                    autocomplete="family-name"
                                    required
                                >
                            </label>
                            <label>
                                <span><?= lang_text('Rôle') ?></span>
                                <select name="role_id" required>
                                    <?php foreach ($roles as $role): ?>
                                        <option
                                            value="<?= (int) $role['Id_Role'] ?>"
                                            <?= (int) $profileValues['roleId'] === (int) $role['Id_Role'] ? 'selected' : '' ?>
                                        >
                                            <?= lang_text((string) $role['Nom_Role']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label>
                                <span><?= lang_text('Équipe') ?></span>
                                <select name="team_id">
                                    <option value=""><?= lang_text('Aucune équipe') ?></option>
                                    <?php foreach ($teams as $team): ?>
                                        <option
                                            value="<?= (int) $team['Id_Equipe'] ?>"
                                            <?= $profileValues['teamId'] === (int) $team['Id_Equipe'] ? 'selected' : '' ?>
                                        >
                                            <?= $escape($team['Nom_Equipe']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                        </div>
                        <p class="parametres-note">
                            <?= lang_text('Les rôles 4 à 7 ne disposent pas encore d’un espace accessible après connexion.') ?>
                        </p>

                        <div class="parametres-profil-champs parametres-profil-champs--mot-de-passe">
                            <label>
                                <span><?= lang_text('Nouveau mot de passe') ?></span>
                                <input
                                    type="password"
                                    name="new_password"
                                    minlength="8"
                                    maxlength="72"
                                    autocomplete="new-password"
                                >
                            </label>
                            <label>
                                <span><?= lang_text('Confirmer le nouveau mot de passe') ?></span>
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    maxlength="72"
                                    autocomplete="new-password"
                                >
                            </label>
                        </div>
                        <p class="parametres-note">
                            <?= lang_text('Laissez les deux champs vides pour conserver le mot de passe actuel.') ?>
                        </p>
                        <button class="parametres-bouton" type="submit"><?= lang_text('Enregistrer le profil') ?></button>
                    </form>
                </section>

                <?php if (in_array((int) ($_SESSION['user_role'] ?? 0), [1, 2, 3], true)): ?>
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

                <section class="parametres-section" aria-labelledby="titre-deconnexion">
                    <h2 id="titre-deconnexion"><?= lang_text('Session') ?></h2>
                    <a class="parametres-bouton parametres-bouton--deconnexion" href="<?= app_url('Messagerie/Deconnexion.php') ?>">
                        <?= lang_text('Déconnexion') ?>
                    </a>
                </section>
            </main>
        </div>
    </div>
    <?php require dirname(__DIR__, 3) . '/components/mention-special.php'; ?>
</body>
</html>
