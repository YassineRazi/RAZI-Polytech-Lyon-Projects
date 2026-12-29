<?php
// À inclure en premier dans chaque page réservée aux utilisateurs connectés
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'], $_SESSION['role'])) {
    header('Location: /geststages/connexion.php');
    exit;
}
