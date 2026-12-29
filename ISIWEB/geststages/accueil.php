<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/twig.php';

$compter = fn($table) => $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();

// Les 10 derniers stages, placés sur une chronologie
$stages = $pdo->query("
    SELECT s.debut_stage, s.fin_stage, s.type_stage, e.num_etudiant, en.raison_sociale,
           CONCAT(e.prenom_etudiant, ' ', e.nom_etudiant) AS etudiant
    FROM stage s
    JOIN etudiant e ON e.num_etudiant = s.num_etudiant
    JOIN entreprise en ON en.num_entreprise = s.num_entreprise
    ORDER BY s.debut_stage DESC
    LIMIT 10
")->fetchAll(PDO::FETCH_ASSOC);

$debut = $stages ? min(array_map(fn($s) => strtotime($s['debut_stage']), $stages)) : 0;
$fin = $stages ? max(array_map(fn($s) => strtotime($s['fin_stage']), $stages)) : 0;
$duree = max(1, $fin - $debut);
foreach ($stages as &$stage) {
    $stage['gauche'] = round((strtotime($stage['debut_stage']) - $debut) / $duree * 100, 2);
    $stage['largeur'] = round((strtotime($stage['fin_stage']) - strtotime($stage['debut_stage'])) / $duree * 100, 2);
}
unset($stage);

echo $twig->render('accueil.html.twig', [
    'entreprises' => $compter('entreprise'),
    'etudiants' => $compter('etudiant'),
    'nb_stages' => $compter('stage'),
    'stages' => $stages,
    'debut' => $debut,
    'fin' => $fin,
]);
