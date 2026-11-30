
<?php

require_once __DIR__ . '/load_database.php';
require_once __DIR__ . '/models/Models.php';

$idUtilisateur = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);
if ($idUtilisateur === false || $idUtilisateur < 1) {
    http_response_code(401);
    exit('Connexion requise.');
}

$message_selectionne = null;
$idMessage = filter_input(INPUT_GET, 'message', FILTER_VALIDATE_INT);

if ($idMessage !== false && $idMessage !== null && $idMessage > 0) {
    $message_selectionne = recupererMessage($pdo, $idMessage, $idUtilisateur, 'recus');
    if ($message_selectionne !== false) {
        marquerMessageCommeLu($pdo, $idMessage, $idUtilisateur);
        $message_selectionne['lu_Msg'] = 1;
    }
}

$messages = recupererMessages($pdo, $idUtilisateur);
