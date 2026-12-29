<?php
require_once __DIR__ . '/../vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => false, // Désactiver le cache pour le développement
]);

// Valeurs disponibles dans toutes les pages
$utilisateur = $_SESSION['user'] ?? [];
$twig->addGlobal('role', $_SESSION['role'] ?? null);
$twig->addGlobal('jeton', $_SESSION['jeton'] ?? '');
$twig->addGlobal('prenom', $utilisateur['prenom_etudiant'] ?? $utilisateur['prenom_prof'] ?? '');
$twig->addGlobal('message', $_GET['message'] ?? null);
$twig->addGlobal('error', $_GET['error'] ?? null);

return $twig;
