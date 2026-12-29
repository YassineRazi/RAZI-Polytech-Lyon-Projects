<?php
// À inclure en premier dans chaque page réservée aux utilisateurs connectés
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'], $_SESSION['role'])) {
    header('Location: /geststages/connexion.php');
    exit;
}

// Jeton secret joint à chaque formulaire : un autre site ne peut pas agir à la place de l'utilisateur
$_SESSION['jeton'] ??= bin2hex(random_bytes(16));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['jeton'], (string) ($_POST['jeton'] ?? ''))) {
    http_response_code(403);
    die('Formulaire expiré. Revenez en arrière, rechargez la page et recommencez.');
}
