<?php
require_once __DIR__ . '/../config/auth.php';
require_once('../config/db.php');
if (!isset($_GET['id'])) {
    die("ID de l'étudiant manquant.");
}

$num_etudiant = $_GET['id'];

// Supprimer l'étudiant
$query = $pdo->prepare("DELETE FROM etudiant WHERE num_etudiant = :num_etudiant");
$query->execute(['num_etudiant' => $num_etudiant]);

header("Location: liste.php");
exit;
?>
