<?php
session_start();
require_once('../config/db.php');
require_once('../vendor/autoload.php');
include('sidebar.php');
// Activer l'affichage des erreurs
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Initialisation de Twig
$loader = new \Twig\Loader\FilesystemLoader('../templates');
$twig = new \Twig\Environment($loader, [
    'cache' => false,
]);

try {
    // Vérification de l'utilisateur connecté
    if (!isset($_SESSION['user']) || !isset($_SESSION['role'])) {
        header('Location: /geststages/connexion.php');
        exit;
    }

    // Récupérer le rôle de l'utilisateur
    $role = $_SESSION['role'];

    // Requête de base
    $sql = "SELECT * FROM entreprise WHERE 1=1";
    $params = [];

    // Ajout des critères de recherche
    if (!empty($_GET['raison_sociale'])) {
        $sql .= " AND raison_sociale LIKE :raison_sociale";
        $params[':raison_sociale'] = '%' . $_GET['raison_sociale'] . '%';
    }
    if (!empty($_GET['ville'])) {
        $sql .= " AND ville_entreprise LIKE :ville";
        $params[':ville'] = '%' . $_GET['ville'] . '%';
    }
    if (!empty($_GET['nom_resp'])) {
        $sql .= " AND nom_resp LIKE :nom_resp";
        $params[':nom_resp'] = '%' . $_GET['nom_resp'] . '%';
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $entreprises = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Rendu du template Twig
    echo $twig->render('entreprise/liste.html.twig', [
        'entreprises' => $entreprises,
        'role' => $role,
        'message' => isset($_GET['message']) ? $_GET['message'] : null,
        'error' => isset($_GET['error']) ? $_GET['error'] : null,
    ]);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
