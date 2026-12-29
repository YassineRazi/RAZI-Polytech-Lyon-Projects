<?php
require_once __DIR__ . '/../config/auth.php';
require_once '../config/db.php';
require_once '../vendor/autoload.php';
// Initialisation de Twig
$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => '../cache',
]);

// Récupérer les étudiants liés à une entreprise
$num_entreprise = $_GET['id'];
$query = $pdo->prepare("SELECT * FROM etudiant JOIN stage ON etudiant.num_etudiant = stage.num_etudiant WHERE stage.num_entreprise = :id");
$query->execute(['id' => $num_entreprise]);
$etudiants = $query->fetchAll(PDO::FETCH_ASSOC);

// Rendu du template
echo $twig->render('stagiaire/listetu.html.twig', [ 
    'etudiants' => $etudiants,
]);
