<?php
$navigation = [
    ['key' => 'resources', 'label' => 'Liste des ressources', 'href' => \app_url('index.php?page=gestionnaire-ressources')],
    ['key' => 'experiments', 'label' => 'Expérimentations', 'href' => \app_url('index.php?page=gestionnaire-experimentations')],
    ['key' => 'planning', 'label' => 'Gestion Planning', 'href' => \app_url('index.php?page=gestionnaire-planning')],
    ['key' => 'messages', 'label' => 'Messagerie', 'href' => \app_url('Messagerie/messagerie.php')],
    ['key' => 'settings', 'label' => 'Paramètres', 'href' => \app_url('index.php?page=parametres')],
];
$firstName = is_string($_SESSION['user_first_name'] ?? null) ? $_SESSION['user_first_name'] : '';
$lastName = is_string($_SESSION['user_last_name'] ?? null) ? $_SESSION['user_last_name'] : '';
?>
<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>" data-theme="<?= ($_SESSION['theme_mode'] ?? 'Clair') === 'Sombre' ? 'dark' : 'light' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= app_url('Gestionnaire/Views/gestionnaire-pages.css?v=11') ?>">
    <link rel="stylesheet" href="<?= app_url('components/mention-special.css?v=1') ?>">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> — Prismelium</title>
</head>
<body class="gestionnaire-page">
    <aside class="gestionnaire-sidebar">
        <a class="gestionnaire-sidebar__brand" href="<?= app_url('index.php?page=gestionnaire') ?>" aria-label="Accueil Gestionnaire">
            <img src="<?= app_url('images/brain-logo.png') ?>" alt="Prismelium">
        </a>

        <nav class="gestionnaire-sidebar__navigation" aria-label="Navigation principale">
            <?php foreach ($navigation as $item): ?>
                <a
                    href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
                    class="<?= $activePage === $item['key'] ? 'is-active' : '' ?>"
                    <?= $activePage === $item['key'] ? 'aria-current="page"' : '' ?>
                >
                    <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <img class="gestionnaire-sidebar__university" src="<?= app_url('images/university-logo.png') ?>" alt="Le Mans Université">
    </aside>

    <div class="gestionnaire-main">
        <header class="gestionnaire-header">
            <h1><?= lang_text('Bienvenue {name}', ['name' => $firstName]) ?> !</h1>
            <div class="gestionnaire-profile">
                <span class="gestionnaire-profile__avatar" aria-hidden="true"></span>
                <span class="gestionnaire-profile__name"><?= htmlspecialchars(trim($firstName . ' ' . $lastName), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span>
                <button class="gestionnaire-profile__information" type="button" aria-label="Informations">
                    <img src="<?= app_url('images/button_i.png') ?>" alt="">
                </button>
            </div>
        </header>

        <main class="gestionnaire-content">
            <?= $pageContent ?>
        </main>
    </div>
</body>
</html>
