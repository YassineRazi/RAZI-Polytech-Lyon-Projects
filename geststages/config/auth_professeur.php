<?php
// À inclure en premier dans les pages réservées aux professeurs
require_once __DIR__ . '/auth.php';

if ($_SESSION['role'] !== 'professeur') {
    $rubrique = strpos($_SERVER['SCRIPT_NAME'], '/stagiaire/') !== false ? 'stagiaire' : 'entreprise';
    header("Location: /geststages/$rubrique/liste.php?error=" . urlencode('Action réservée aux professeurs.'));
    exit;
}
