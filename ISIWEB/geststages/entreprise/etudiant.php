<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/twig.php';

// Étudiants liés à une entreprise par un stage
$query = $pdo->prepare("
    SELECT DISTINCT p.num_etudiant, CONCAT(p.prenom_etudiant, ' ', p.nom_etudiant) AS nom
    FROM etudiant p JOIN stage s ON s.num_etudiant = p.num_etudiant
    WHERE s.num_entreprise = :id
    ORDER BY nom
");
$query->execute(['id' => $_GET['id'] ?? 0]);

echo $twig->render('entreprise/personnes.html.twig', [
    'titre' => "Étudiants liés à l'entreprise",
    'personnes' => $query->fetchAll(PDO::FETCH_ASSOC),
]);
