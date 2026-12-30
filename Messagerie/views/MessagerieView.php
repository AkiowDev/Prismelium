
<?php
/** @var array $messages */
/** @var array|null $message_selectionne */
/** @var string $type_messages */
/** @var string|null $page */
?>

<!DOCTYPE html>
<html lang="<?= language_code() === 'EN' ? 'en' : 'fr' ?>" data-theme="<?= ($_SESSION['theme_mode'] ?? 'Clair') === 'Sombre' ? 'dark' : 'light' ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= app_url('Messagerie/messagerie.css') ?>">
    <link rel="stylesheet" href="<?= app_url('Enseignant-chercheur/css/stylesThemeDesktop.css?v=8') ?>">
    <link rel="stylesheet" href="<?= app_url('components/mention-special.css?v=1') ?>">

    <title><?= lang_text('Prismelium - Messagerie') ?></title>
</head>

<body class="body_messagerie">

    <!-- PREMIÈRE COLONNE : BARRE LATÉRALE -->

    <div class="barre_laterale">

        <div id="barre_laterale_logo">
            <img
                src="<?= app_url('images/university-logo.png') ?>"
                id="logo"
                alt="<?= lang_text('Logo Le Mans Université') ?>"
            >
        </div>

        <nav class="sidebar-menu">

            <a href="<?= app_url('Messagerie/rediger.php') ?>" class="menu-item active">
                <span class="icon">
                    <img src="<?= app_url('images/rediger.png') ?>" alt="">
                </span>
                <span><?= lang_text('Rédiger') ?></span>
            </a>

            <a href="<?= app_url('Messagerie/contacts.php') ?>" class="menu-item">
                <span class="icon">
                    <img src="<?= app_url('images/contacts.png') ?>" alt="">
                </span>
                <span><?= lang_text('Contacts') ?></span>
            </a>

            <a href="<?= app_url('index.php?page=parametres') ?>" class="menu-item">
                <span class="icon">
                    <img src="<?= app_url('images/parametres.png') ?>" alt="">
                </span>
                <span><?= lang_text('Paramètres') ?></span>
            </a>

            <a href="<?= app_url('Messagerie/Deconnexion.php') ?>" class="menu-item">
                <span class="icon">
                    <img src="<?= app_url('images/Deconnexion.png') ?>" alt="">
                </span>
                <span><?= lang_text('Deconnexion') ?></span>
            </a>

        </nav>

    </div>


    <!-- DEUXIÈME COLONNE : DOSSIERS -->

    <div class="barre_choix">

        <div class="adresse_utilisateur">
            <p><strong><?= htmlspecialchars((string) ($_SESSION['user_mail'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong></p>
        </div>

        <div class="liste_dossiers">

            <a href="<?= app_url('Messagerie/messagerie.php?type=recus') ?>"
                class="dossier <?= $type_messages === 'recus' ? 'actif' : '' ?>">
                <span class="icon">
                    <img src="<?= app_url('images/reception.png') ?>" alt="">
                </span>
                <span><?= lang_text('Boîte de réception') ?></span>
            </a>

            <a href="<?= app_url('Messagerie/messagerie.php?type=brouillon') ?>"
                class="dossier <?= $type_messages === 'brouillon' ? 'actif' : '' ?>">
                <span class="icon">
                    <img src="<?= app_url('images/brouillon.png') ?>" alt="">
                </span>
                <span><?= lang_text('Brouillons') ?></span>
            </a>

            <a href="<?= app_url('Messagerie/messagerie.php?type=envoyes') ?>"
            class="dossier <?= $type_messages === 'envoyes' ? 'actif' : '' ?>">
                <span class="icon">
                    <img src="<?= app_url('images/envoyes.png') ?>" alt="">
                </span>
                <span><?= lang_text('Envoyés') ?></span>
            </a>


            <div class="dossier">
                <span class="icon">
                    <img src="<?= app_url('images/pourriel.png') ?>" alt="">
                </span>
                <span><?= lang_text('Pourriels') ?></span>
            </div>

            <div class="dossier">
                <span class="icon">
                    <img src="<?= app_url('images/corbeille.png') ?>" alt="">
                </span>
                <span><?= lang_text('Corbeille') ?></span>
            </div>

        </div>

    </div>


    <!-- TROISIÈME COLONNE : LISTE DES MESSAGES -->

    <div class="barre_messages">

        <div class="entete_messages">
        </div>

        <div class="liste_messages">

            <?php foreach ($messages as $message): ?>

                <a
                    href="<?= app_url('Messagerie/messagerie.php?type=' . rawurlencode($type_messages) . '&message=' . (int) $message['Id_Msg']) ?>"
                    class="message <?= (int)$message['lu_Msg'] === 0 ? 'non_lu' : 'lu' ?>"
                >

                    <div class="ligne_message">

                        <p class="expediteur">
                            <?php
                                if ($type_messages === 'envoyes' || $type_messages === 'brouillon') {
                                    echo htmlspecialchars(
                                        $message['Prenom_Destinataire'] . ' ' . $message['Nom_Destinataire'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );
                                } else {
                                    echo htmlspecialchars(
                                        $message['Prenom_Expediteur'] . ' ' . $message['Nom_Expediteur'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    );
                                }
                                
                            ?>
                        </p>

                    </div>

                    <p class="objet">
                        • <?= htmlspecialchars(
                            $message['Contenu_Msg'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                </a>

            <?php endforeach; ?>

        </div>

    </div>



<!-- QUATRIÈME COLONNE : CONTENU DU MESSAGE -->

<div class="contenu_message">

    <div class="entete_contenu">
            <h2>
                <?php
                if (($page ?? '') === 'contacts') {
                    echo lang_text('Contacts');
                } elseif ($type_messages === 'envoyes') {
                    echo lang_text('Messages envoyés');
                } elseif ($type_messages === 'brouillon') {
                    echo lang_text('Brouillons');
                } else {
                    echo lang_text('Boîte de réception');
                }
                ?>
            </h2>
        </div>


    <?php if (($page ?? '') === 'contacts'): ?>

        <?php require __DIR__ . '/ContactsView.php'; ?>

    <?php else: ?>

        
        <?php if ($message_selectionne): ?>

            <div class="informations_message">

                <p>
                    <strong>
                        <?= lang_text('De :') ?>
                        <?= htmlspecialchars(
                            $message_selectionne['Nom_Expediteur'] . ' ' . $message_selectionne['Prenom_Expediteur'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </strong>
                </p>

                <p>
                    <?= htmlspecialchars($message_selectionne['Mail_Expediteur'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <?= htmlspecialchars($message_selectionne['Date_Msg'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p>
                    <strong>
                        <?= lang_text('À :') ?>
                        <?= htmlspecialchars(
                            $message_selectionne['Nom_Destinataire'] . ' ' . $message_selectionne['Prenom_Destinataire'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </strong>
                </p>

            </div>

            <div class="corps_message">
                <p>
                    <?= nl2br(htmlspecialchars(
                        $message_selectionne['Contenu_Msg'],
                        ENT_QUOTES,
                        'UTF-8'
                    )) ?>
                </p>
            </div>

        <?php else: ?>

            <div class="pas_de_message">
                <img
                    src="<?= app_url('images/lmu_messVide.png') ?>"
                    id="messagerie_vide"
                    alt="<?= lang_text('Logo Le Mans Université') ?>"
                >
            </div>

        <?php endif; ?>

    <?php endif; ?>

</div>

    <?php $mentionSpecialVariant = 'messagerie'; require dirname(__DIR__, 2) . '/components/mention-special.php'; ?>
</body>
</html>