<?php
require_once __DIR__ . '/../config/auth.php';
require_once('../config/db.php');
require_once('../vendor/autoload.php');
include('sidebar.php');

// Initialisation de Twig
$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => false, // Désactiver le cache pour le développement
]);

try {
    // Requête de base
    $sql = "
        SELECT 
            e.num_etudiant, 
            e.nom_etudiant, 
            e.prenom_etudiant, 
            en.raison_sociale AS entreprise, 
            CONCAT(p.nom_prof, ' ', p.prenom_prof) AS professeur
        FROM etudiant e
        LEFT JOIN stage s ON e.num_etudiant = s.num_etudiant
        LEFT JOIN entreprise en ON s.num_entreprise = en.num_entreprise
        LEFT JOIN professeur p ON s.num_prof = p.num_prof
        WHERE 1=1
    ";

    $params = [];

    // Ajout des critères de recherche
    if (!empty($_GET['nom'])) {
        $sql .= " AND e.nom_etudiant LIKE :nom";
        $params[':nom'] = '%' . $_GET['nom'] . '%';
    }
    if (!empty($_GET['prenom'])) {
        $sql .= " AND e.prenom_etudiant LIKE :prenom";
        $params[':prenom'] = '%' . $_GET['prenom'] . '%';
    }
    if (!empty($_GET['entreprise'])) {
        $sql .= " AND en.raison_sociale LIKE :entreprise";
        $params[':entreprise'] = '%' . $_GET['entreprise'] . '%';
    }

    $query = $pdo->prepare($sql);
    $query->execute($params);

    $etudiants = $query->fetchAll(PDO::FETCH_ASSOC);

    // Rendre le template avec les données
    echo $twig->render('stagiaire/liste.html.twig', [
        'etudiants' => $etudiants,
        'role' => $_SESSION['role'],
        'message' => $_GET['message'] ?? null,
        'error' => $_GET['error'] ?? null,
    ]);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
}
