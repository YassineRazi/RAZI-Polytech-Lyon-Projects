<?php
require_once __DIR__ . '/../config/auth_professeur.php';
require_once('../config/db.php');
require_once('../vendor/autoload.php');

// Initialisation de Twig
$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => false, // Désactiver le cache pour le développement
]);

try {
    // Récupérer l'identifiant de l'entreprise depuis l'URL
    $num_entreprise = $_GET['num_entreprise'] ?? null;
    $raison_sociale_selected = null;

    // Récupérer la liste des entreprises
    $query = "SELECT num_entreprise, raison_sociale FROM entreprise";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $entreprises = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Si un identifiant est passé, récupérer la raison sociale correspondante
    if ($num_entreprise) {
        foreach ($entreprises as $entreprise) {
            if ($entreprise['num_entreprise'] == $num_entreprise) {
                $raison_sociale_selected = $entreprise['raison_sociale'];
                break;
            }
        }
    }

    // Rendre le template Twig
    echo $twig->render('stagiaire/ajouteretu.html.twig', [
        'entreprises' => $entreprises,
        'num_entreprise' => $num_entreprise,
        'raison_sociale_selected' => $raison_sociale_selected,
    ]);
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
