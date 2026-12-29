<?php
require_once __DIR__ . '/../config/auth_professeur.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/twig.php';

echo $twig->render('stagiaire/formulaire.html.twig', [
    'entreprises' => $pdo->query("SELECT num_entreprise, raison_sociale FROM entreprise ORDER BY raison_sociale")->fetchAll(PDO::FETCH_ASSOC),
    'classes' => $pdo->query("SELECT * FROM classe")->fetchAll(PDO::FETCH_ASSOC),
    'num_entreprise' => $_GET['num_entreprise'] ?? null,
]);
