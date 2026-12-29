<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/twig.php';

// Professeurs liés à une entreprise par un stage
$query = $pdo->prepare("
    SELECT DISTINCT p.num_prof, CONCAT(p.prenom_prof, ' ', p.nom_prof) AS nom
    FROM professeur p JOIN stage s ON s.num_prof = p.num_prof
    WHERE s.num_entreprise = :id
    ORDER BY nom
");
$query->execute(['id' => $_GET['id'] ?? 0]);

echo $twig->render('entreprise/personnes.html.twig', [
    'titre' => "Professeurs liés à l'entreprise",
    'personnes' => $query->fetchAll(PDO::FETCH_ASSOC),
]);
