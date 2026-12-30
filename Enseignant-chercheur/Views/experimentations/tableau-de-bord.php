<?php
$escape = static fn (mixed $value): string => htmlspecialchars(
    is_scalar($value) ? (string) $value : '',
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
$participantPreview = array_slice($participants, 0, 8);
$additionalParticipants = array_slice($participants, 8);
$resourcePreview = array_slice($resources, 0, 8);
$additionalResources = array_slice($resources, 8);
?>
<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>" data-theme="<?= ($_SESSION['theme_mode'] ?? 'Clair') === 'Sombre' ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= lang_text('Tableau de bord — {name}', ['name' => $experiment['Nom_Exp']]) ?></title>
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesGEDesktop.css?v=8') ?>">
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesTableauExperimentationDesktop.css?v=3') ?>">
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
                    <a class="actuel" href="<?= app_url('index.php?page=experimentations') ?>" aria-current="page"><?= lang_text('Expérimentations') ?></a>
                    <a href="<?= app_url('index.php?page=inscriptions') ?>"><?= lang_text('Inscriptions') ?></a>
                    <a href="<?= app_url('index.php?page=planning') ?>"><?= lang_text('Gestion Planning') ?></a>
                    <a href="<?= app_url('Messagerie/messagerie.php') ?>"><?= lang_text('Messagerie') ?></a>
                    <a href="<?= app_url('index.php?page=parametres') ?>"><?= lang_text('Paramètres') ?></a>
                </nav>
                <img class="barre-laterale__logo-universite" src="<?= app_url('images/university-logo.png') ?>" alt="<?= lang_text('Le Mans Université') ?>">
            </aside>

            <main class="contenu-principal page-tableau-experience">
                <header class="tableau-experience__entete">
                    <div class="tableau-experience__titre">
                        <h1><?= lang_text('Tableau de bord') ?></h1>
                    </div>
                    <img class="tableau-experience__separateur" src="<?= app_url('images/dashboard-divider.svg') ?>" alt="" aria-hidden="true">
                    <div class="tableau-experience__actions" aria-label="<?= lang_text('Actions sur l’expérimentation') ?>">
                        <button class="tableau-experience__action" type="button" disabled><?= lang_text('signaler incident') ?></button>
                        <button class="tableau-experience__action" type="button" disabled><?= lang_text('signaler annulation') ?></button>
                        <button class="tableau-experience__action" type="button" disabled><?= lang_text('Communiquer') ?></button>
                    </div>
                    <img class="tableau-experience__separateur" src="<?= app_url('images/dashboard-divider.svg') ?>" alt="" aria-hidden="true">
                </header>

                <section class="informations-experience" aria-labelledby="titre-experience">
                    <h2 id="titre-experience"><?= $escape($experiment['Nom_Exp']) ?></h2>
                    <div class="description-experience">
                        <h3><?= lang_text('Description :') ?></h3>
                        <p><?= $escape($experiment['Desc_Exp'] ?? lang_text('Aucune description renseignée.')) ?></p>
                    </div>
                    <div class="details-experience">
                        <div>
                            <p><strong><?= lang_text('Date de début:') ?></strong> <?= (new DateTimeImmutable((string) $experiment['Date_Debut_Exp']))->format(language_code() === 'EN' ? 'm/d/Y' : 'd/m/Y') ?></p>
                            <p><strong><?= lang_text('Date de fin:') ?></strong> <?= (new DateTimeImmutable((string) $experiment['Date_Fin_Exp']))->format(language_code() === 'EN' ? 'm/d/Y' : 'd/m/Y') ?></p>
                        </div>
                        <p><strong><?= lang_text('Durée :') ?></strong> <?= $escape($duration) ?></p>
                    </div>
                    <p class="experience-responsable"><strong><?= lang_text('Projet dirigé par :') ?></strong> <?= $escape($researcherName) ?></p>
                </section>

                <img class="tableau-experience__separateur" src="<?= app_url('images/dashboard-divider.svg') ?>" alt="" aria-hidden="true">

                <section class="statistiques-experience" aria-label="<?= lang_text('Statistiques de l’expérimentation') ?>">
                    <p><?= lang_text('nombre de participants:') ?> <strong><?= (int) $participantCount ?></strong></p>
                    <p><?= lang_text('taux de participation:') ?> <strong><?= $participationRate === null ? '—' : (int) $participationRate . '%' ?></strong></p>
                    <p><?= lang_text('nombre d’inscriptions:') ?> <strong><?= (int) $enrollmentCount ?></strong></p>
                </section>

                <div class="panneaux-experience">
                    <section class="panneau-experience" aria-labelledby="titre-participants">
                        <h2 id="titre-participants"><?= lang_text('Participants inscrits') ?></h2>
                        <?php if ($participants !== []): ?>
                            <ul class="grille-participants">
                                <?php foreach ($participantPreview as $participant): ?>
                                    <?php $isValidated = $participant['Statut_Insc'] === 'Validee'; ?>
                                    <li class="carte-participant <?= $isValidated ? 'carte-participant--valide' : 'carte-participant--non-valide' ?>">
                                        <img src="<?= app_url('images/dashboard-participant-status.svg') ?>" alt="" aria-hidden="true">
                                        <span class="carte-participant__identite">
                                            <span class="carte-participant__nom"><?= $escape(trim($participant['Prenom_User'] . ' ' . $participant['Nom_User'])) ?></span>
                                            <span class="carte-participant__statut"><?= lang_text($isValidated ? 'Validé' : 'Non validé') ?></span>
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <?php if ($additionalParticipants !== []): ?>
                                <details class="experience-plus">
                                    <summary><?= lang_text('Voir plus') ?></summary>
                                    <ul class="grille-participants">
                                        <?php foreach ($additionalParticipants as $participant): ?>
                                            <?php $isValidated = $participant['Statut_Insc'] === 'Validee'; ?>
                                            <li class="carte-participant <?= $isValidated ? 'carte-participant--valide' : 'carte-participant--non-valide' ?>">
                                                <img src="<?= app_url('images/dashboard-participant-status.svg') ?>" alt="" aria-hidden="true">
                                                <span class="carte-participant__identite">
                                                    <span class="carte-participant__nom"><?= $escape(trim($participant['Prenom_User'] . ' ' . $participant['Nom_User'])) ?></span>
                                                    <span class="carte-participant__statut"><?= lang_text($isValidated ? 'Validé' : 'Non validé') ?></span>
                                                </span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </details>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="experience-liste-vide"><?= lang_text('Aucun participant inscrit.') ?></p>
                        <?php endif; ?>
                    </section>

                    <section class="panneau-experience" aria-labelledby="titre-ressources">
                        <h2 id="titre-ressources"><?= lang_text('Ressources associés') ?></h2>
                        <?php if ($resources !== []): ?>
                            <ul class="grille-ressources">
                                <?php foreach ($resourcePreview as $resource): ?>
                                    <li class="carte-ressource">
                                        <img src="<?= app_url('images/dashboard-resource.svg') ?>" alt="" aria-hidden="true">
                                        <span>
                                            <span class="carte-ressource__nom"><?= $escape($resource['Nom_Res']) ?></span>
                                            <span class="carte-ressource__type"><?= lang_text('Type : ') ?><?= $escape($resource['Type_Res']) ?></span>
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <?php if ($additionalResources !== []): ?>
                                <details class="experience-plus">
                                    <summary><?= lang_text('Voir plus') ?></summary>
                                    <ul class="grille-ressources">
                                        <?php foreach ($additionalResources as $resource): ?>
                                            <li class="carte-ressource">
                                                <img src="<?= app_url('images/dashboard-resource.svg') ?>" alt="" aria-hidden="true">
                                                <span>
                                                    <span class="carte-ressource__nom"><?= $escape($resource['Nom_Res']) ?></span>
                                                    <span class="carte-ressource__type"><?= lang_text('Type : ') ?><?= $escape($resource['Type_Res']) ?></span>
                                                </span>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </details>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="experience-liste-vide"><?= lang_text('Aucune ressource associée.') ?></p>
                        <?php endif; ?>
                    </section>
                </div>
            </main>
        </div>
    </div>
    <?php require dirname(__DIR__, 3) . '/components/mention-special.php'; ?>
</body>
</html>
