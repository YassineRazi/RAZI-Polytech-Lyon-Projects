<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/twig.php';
if (!isset($_GET['id'])) {
    die("ID de l'étudiant manquant.");
}

$num_etudiant = $_GET['id'];

// Récupérer les données de l'étudiant
$query = $pdo->prepare("SELECT e.*, c.nom_classe FROM etudiant e JOIN classe c ON c.num_classe = e.num_classe WHERE num_etudiant = :num_etudiant");
$query->execute(['num_etudiant' => $num_etudiant]);
$etudiant = $query->fetch(PDO::FETCH_ASSOC);

if (!$etudiant) {
    die("Étudiant introuvable.");
}

// Ses stages, du plus récent au plus ancien
$query = $pdo->prepare("
    SELECT s.*, en.raison_sociale, CONCAT(p.prenom_prof, ' ', p.nom_prof) AS professeur
    FROM stage s
    JOIN entreprise en ON en.num_entreprise = s.num_entreprise
    JOIN professeur p ON p.num_prof = s.num_prof
    WHERE s.num_etudiant = :num_etudiant
    ORDER BY s.debut_stage DESC
");
$query->execute(['num_etudiant' => $num_etudiant]);
$stages = $query->fetchAll(PDO::FETCH_ASSOC);

echo $twig->render('stagiaire/voir.html.twig', [
    'etudiant' => $etudiant,
    'stages' => $stages,
]);
