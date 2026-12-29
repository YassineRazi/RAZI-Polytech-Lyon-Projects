<?php
require_once __DIR__ . '/../config/auth_professeur.php';
require_once('../config/db.php');
if (!isset($_GET['id'])) {
    die("ID de l'étudiant manquant.");
}

$num_etudiant = $_GET['id'];

// Un étudiant lié à un stage ne peut pas être supprimé (clé étrangère)
$query = $pdo->prepare("SELECT COUNT(*) FROM stage WHERE num_etudiant = :num_etudiant");
$query->execute(['num_etudiant' => $num_etudiant]);
if ($query->fetchColumn() > 0) {
    header("Location: liste.php?error=" . urlencode("Cet étudiant a au moins un stage : il ne peut pas être supprimé."));
    exit;
}

// Supprimer l'étudiant
$query = $pdo->prepare("DELETE FROM etudiant WHERE num_etudiant = :num_etudiant");
$query->execute(['num_etudiant' => $num_etudiant]);

header("Location: liste.php?message=" . urlencode("Étudiant supprimé avec succès."));
exit;
