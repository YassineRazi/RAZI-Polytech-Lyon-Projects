<?php
require_once __DIR__ . '/../config/auth.php';
require_once('../config/db.php');
require_once('../vendor/autoload.php');
include('sidebar.php');
if (!isset($_GET['id'])) {
    die("ID de l'étudiant manquant.");
}

$num_etudiant = $_GET['id'];

// Récupérer les données de l'étudiant
$query = $pdo->prepare("SELECT * FROM etudiant WHERE num_etudiant = :num_etudiant");
$query->execute(['num_etudiant' => $num_etudiant]);
$etudiant = $query->fetch(PDO::FETCH_ASSOC);

if (!$etudiant) {
    die("Étudiant introuvable.");
}

// Initialisation de Twig
$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader, ['cache' => false]);

echo $twig->render('stagiaire/voir.html.twig', [
    'etudiant' => $etudiant,
]);
?>
