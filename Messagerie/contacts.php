<?php

require_once __DIR__ . '/load_database.php';
require_once __DIR__ . '/models/Models.php';

$idUtilisateur = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
if ($idUtilisateur === false || $idUtilisateur < 1) {
    header('Location: ' . app_url('index.php?page=connexion'));
    exit;
}

// Récupérer le texte de recherche
$recherche = is_string($_GET['recherche'] ?? null) ? trim($_GET['recherche']) : '';

// Récupérer les contacts
$contacts = recupererContacts($pdo, $recherche);

// Préparer l'affichage de la messagerie
$type_messages = 'contact';
$message_selectionne = null;

$messages = recupererMessages($pdo, $idUtilisateur);

$page = 'contacts';

require __DIR__ . '/views/MessagerieView.php';

?>