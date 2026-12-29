<?php
// À inclure en premier dans les pages réservées aux professeurs
require_once __DIR__ . '/auth.php';

if ($_SESSION['role'] !== 'professeur') {
    header('Location: /geststages/entreprise/liste.php?error=' . urlencode('Action réservée aux professeurs.'));
    exit;
}
