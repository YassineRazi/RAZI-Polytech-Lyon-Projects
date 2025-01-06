<?php
require_once('../config/db.php');
require_once('../vendor/autoload.php');

// Activer l'affichage des erreurs
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Initialisation de Twig
$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => false, // Désactiver le cache pour le développement
]);

// Vérifier si un ID est passé dans l'URL
if (!isset($_GET['id'])) {
    die("ID de l'entreprise manquant.");
}

$num_entreprise = $_GET['id'];

// Récupérer les informations actuelles de l'entreprise
$stmt = $pdo->prepare("SELECT * FROM entreprise WHERE num_entreprise = :num_entreprise");
$stmt->execute([':num_entreprise' => $num_entreprise]);
$entreprise = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$entreprise) {
    die("Entreprise introuvable.");
}

// Si le formulaire est soumis, mettre à jour les informations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raison_sociale = $_POST['raison_sociale'];
    $nom_resp = $_POST['nom_resp'];
    $ville_entreprise = $_POST['ville_entreprise'];
    $email = $_POST['email'];

    $updateStmt = $pdo->prepare("UPDATE entreprise 
                                 SET raison_sociale = :raison_sociale, 
                                     nom_resp = :nom_resp, 
                                     ville_entreprise = :ville_entreprise, 
                                     email = :email 
                                 WHERE num_entreprise = :num_entreprise");

    $updateStmt->execute([
        ':raison_sociale' => $raison_sociale,
        ':nom_resp' => $nom_resp,
        ':ville_entreprise' => $ville_entreprise,
        ':email' => $email,
        ':num_entreprise' => $num_entreprise,
    ]);

    header("Location: liste.php?message=Entreprise mise à jour avec succès.");
    exit;
}

// Rendu du template Twig
echo $twig->render('entreprise/modifier.html.twig', [
    'entreprise' => $entreprise,
    'num_entreprise' => $num_entreprise,
]);
