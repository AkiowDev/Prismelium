<?php
$escape = static fn (mixed $value): string => htmlspecialchars(
    is_scalar($value) ? (string) $value : '',
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);
$previousWeek = $weekStart->modify('-7 days')->format('Y-m-d');
$nextWeek = $weekStart->modify('+7 days')->format('Y-m-d');
$weekEndLabel = $weekStart->modify('+7 days')->format('d/m/Y');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion du planning — Bureau</title>
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesGEDesktop.css?v=4') ?>">
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesGestionPlanningDesktop.css?v=3') ?>">
</head>
<body>
    <div class="application">
        <div class="version-bureau">
            <aside class="barre-laterale" aria-label="Navigation principale">
                <a class="barre-laterale__marque" href="<?= app_url('index.php?page=enseignant-chercheur') ?>" aria-label="Accueil">
                    <img class="barre-laterale__logo-cerveau" src="<?= app_url('images/brain-logo.png') ?>" alt="">
                </a>
                <nav class="barre-laterale__navigation">
                    <a href="<?= app_url('index.php?page=retributions') ?>">Rétributions</a>
                    <a href="<?= app_url('index.php?page=experimentations') ?>">Expérimentations</a>
                    <a href="<?= app_url('index.php?page=inscriptions') ?>">Inscriptions</a>
                    <a href="<?= app_url('index.php?page=planning') ?>" aria-current="page">Gestion Planning</a>
                    <a href="#">Messagerie</a>
                    <a href="#">Paramètres</a>
                </nav>
                <img class="barre-laterale__logo-universite" src="<?= app_url('images/university-logo.png') ?>" alt="Le Mans Université">
            </aside>

            <main class="contenu-principal page-planning">
                <header class="page-planning__entete">
                    <h1>Gestion du planning</h1>
                </header>

                <?php if ($actionError !== ''): ?>
                    <p class="planning-message planning-message--erreur" role="alert"><?= $escape($actionError) ?></p>
                <?php elseif (in_array($notice, ['created', 'updated', 'deleted'], true)): ?>
                    <p class="planning-message planning-message--succes" role="status">
                        <?php if ($notice === 'created'): ?>
                            La séance a été ajoutée au planning.
                        <?php elseif ($notice === 'updated'): ?>
                            La séance a été modifiée.
                        <?php else: ?>
                            La séance a été supprimée.
                        <?php endif; ?>
                    </p>
                <?php endif; ?>

                <div class="planning-selection">
                    <form class="planning-selection__experimentation" method="get">
                        <input type="hidden" name="page" value="planning">
                        <input type="hidden" name="week" value="<?= $escape($weekStart->format('Y-m-d')) ?>">
                        <label class="texte-masque" for="planning-experimentation">Expérimentation à gérer</label>
                        <select id="planning-experimentation" name="experiment_id" <?= $experiments === [] ? 'disabled' : '' ?>>
                            <?php if ($experiments === []): ?>
                                <option value="">Aucune expérimentation disponible</option>
                            <?php else: ?>
                                <?php foreach ($experiments as $experiment): ?>
                                    <option
                                        value="<?= (int) $experiment['Id_Exp'] ?>"
                                        <?= (int) $experiment['Id_Exp'] === $selectedExperimentId ? 'selected' : '' ?>
                                    ><?= $escape($experiment['Nom_Exp']) ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <img src="<?= app_url('images/planning-dropdown.svg') ?>" alt="" aria-hidden="true">
                    </form>

                    <nav class="planning-semaine" aria-label="Navigation des semaines">
                        <a href="<?= app_url('index.php?' . http_build_query([
                            'page' => 'planning',
                            'experiment_id' => $selectedExperimentId,
                            'week' => $previousWeek,
                        ])) ?>" aria-label="Semaine précédente">&lsaquo;</a>
                        <span>Semaine du <?= $escape($weekStart->format('d/m/Y')) ?> au <?= $escape($weekEndLabel) ?></span>
                        <a href="<?= app_url('index.php?' . http_build_query([
                            'page' => 'planning',
                            'experiment_id' => $selectedExperimentId,
                            'week' => $nextWeek,
                        ])) ?>" aria-label="Semaine suivante">&rsaquo;</a>
                    </nav>
                </div>

                <?php if ($selectedExperiment !== null): ?>
                    <form class="planning-formulaire" method="post" data-planning-form>
                        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                        <input type="hidden" name="experiment_id" value="<?= (int) $selectedExperiment['Id_Exp'] ?>">
                        <input type="hidden" name="week_start" value="<?= $escape($weekStart->format('Y-m-d')) ?>">
                        <input type="hidden" name="session_id" value="<?= $selectedSessionId === null ? '' : (int) $selectedSessionId ?>" data-session-id>

                        <div class="planning-formulaire__champs">
                            <label class="planning-champ planning-champ--jour">
                                <span>jour :</span>
                                <input
                                    type="date"
                                    name="date"
                                    value="<?= $escape($formValues['date']) ?>"
                                    min="<?= $escape(substr((string) $selectedExperiment['Date_Debut_Exp'], 0, 10)) ?>"
                                    max="<?= $escape(substr((string) $selectedExperiment['Date_Fin_Exp'], 0, 10)) ?>"
                                    required
                                >
                            </label>
                            <label class="planning-champ planning-champ--heure-debut">
                                <span>heure de début :</span>
                                <input type="time" name="start_time" min="08:00" max="22:00" value="<?= $escape($formValues['start_time']) ?>" required>
                            </label>
                            <label class="planning-champ planning-champ--heure-fin">
                                <span>heure de fin :</span>
                                <input type="time" name="end_time" min="08:00" max="22:00" value="<?= $escape($formValues['end_time']) ?>" required>
                            </label>
                            <label class="planning-champ planning-champ--places">
                                <span>places max :</span>
                                <input type="number" name="max_places" min="1" max="2147483647" value="<?= $escape($formValues['max_places']) ?>" required>
                            </label>
                        </div>
                        <div class="planning-formulaire__actions">
                            <button class="planning-bouton" type="submit" name="action" value="add">Ajouter</button>
                            <button class="planning-bouton" type="submit" name="action" value="update" data-action-update <?= $selectedSessionId === null ? 'disabled' : '' ?>>Modifier</button>
                            <button class="planning-bouton planning-bouton--supprimer" type="submit" name="action" value="delete" formnovalidate data-action-delete <?= $selectedSessionId === null ? 'disabled' : '' ?>>Supprimer</button>
                        </div>
                    </form>
                <?php else: ?>
                    <p class="planning-message">Créez une expérimentation avant de planifier une séance.</p>
                <?php endif; ?>

                <section class="planning-calendrier" aria-label="Séances de l’expérimentation">
                    <div class="planning-calendrier__defilement">
                        <div class="planning-calendrier__canevas">
                            <div class="planning-calendrier__jours">
                                <?php foreach ($days as $day): ?>
                                    <div class="planning-calendrier__jour">
                                        <span><?= $escape($day['weekday']) ?></span>
                                        <strong><?= $escape($day['label']) ?></strong>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="planning-calendrier__colonnes">
                                <?php foreach ($days as $day): ?>
                                    <div class="planning-calendrier__colonne">
                                        <?php foreach ($day['sessions'] as $session): ?>
                                            <button
                                                class="planning-evenement planning-evenement--<?= $escape($session['status_class']) ?>"
                                                type="button"
                                                style="top: <?= (int) $session['top'] ?>px; height: <?= (int) $session['height'] ?>px"
                                                data-session-id="<?= (int) $session['id'] ?>"
                                                data-date="<?= $escape($session['date']) ?>"
                                                data-start-time="<?= $escape($session['start_time']) ?>"
                                                data-end-time="<?= $escape($session['end_time']) ?>"
                                                data-max-places="<?= (int) $session['max_places'] ?>"
                                                aria-pressed="<?= $selectedSessionId === $session['id'] ? 'true' : 'false' ?>"
                                                aria-label="<?= $escape($session['experiment'] . ', ' . $session['start_time'] . ' à ' . $session['end_time'] . ', ' . $session['status']) ?>"
                                            >
                                                <span class="planning-evenement__nom"><?= $escape($session['experiment']) ?></span>
                                                <time><?= $escape($session['start_time']) ?></time>
                                                <span class="planning-evenement__statut">
                                                    <?= $escape($session['status']) ?><?= $session['outside_hours'] ? ' · hors plage affichée' : '' ?>
                                                </span>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div class="planning-calendrier__lignes" aria-hidden="true">
                                <img class="planning-calendrier__ligne-haute" src="<?= app_url('images/planning-grid-horizontal.svg') ?>" alt="">
                                <?php for ($line = 0; $line < 13; $line++): ?>
                                    <img
                                        class="planning-calendrier__ligne"
                                        src="<?= app_url('images/planning-grid-row.svg') ?>"
                                        alt=""
                                        style="top: <?= 73 + ($line * 50) ?>px"
                                    >
                                <?php endfor; ?>
                            </div>
                            <div class="planning-calendrier__separateurs" aria-hidden="true">
                                <?php for ($line = 0; $line < 6; $line++): ?>
                                    <img
                                        src="<?= app_url('images/' . ($line === 4 ? 'planning-grid-vertical-strong.svg' : 'planning-grid-vertical.svg')) ?>"
                                        alt=""
                                        style="left: <?= $line * (100 / 6) ?>%"
                                    >
                                <?php endfor; ?>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
    <script src="<?= app_url('Enseignant-chercheur/js/gestion-planning.js?v=1') ?>"></script>
</body>
</html>
