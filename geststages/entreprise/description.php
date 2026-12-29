<?php
require_once __DIR__ . '/../config/auth.php';
require '../config/db.php';
require '../vendor/autoload.php';

// Initialisation de Twig
$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => false, // Désactiver le cache pour le développement
    'debug' => true,
]);

// Récupération de l'entreprise via son ID
$num_entreprise = $_GET['id'] ?? null;

if ($num_entreprise) {
    $query = $pdo->prepare("SELECT * FROM entreprise WHERE num_entreprise = :id");
    $query->execute(['id' => $num_entreprise]);
    $entreprise = $query->fetch(PDO::FETCH_ASSOC);

    if ($entreprise) {
        // Rendu du template avec Twig
        echo $twig->render('entreprise/description.html.twig', ['entreprise' => $entreprise]);
    } else {
        echo "Entreprise introuvable.";
    }
} else {
    echo "ID d'entreprise non spécifié.";
}

