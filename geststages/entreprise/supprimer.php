<?php
require_once __DIR__ . '/../config/auth_professeur.php';
include('../config/db.php');

if (isset($_GET['id'])) {
    $num_entreprise = $_GET['id'];

    try {
        // Supprimer les entrées liées dans `spec_entreprise`
        $deleteLinked = $pdo->prepare("DELETE FROM spec_entreprise WHERE num_entreprise = :num_entreprise");
        $deleteLinked->execute([':num_entreprise' => $num_entreprise]);

        // Supprimer l'entreprise
        $deleteEntreprise = $pdo->prepare("DELETE FROM entreprise WHERE num_entreprise = :num_entreprise");
        $deleteEntreprise->execute([':num_entreprise' => $num_entreprise]);

        header("Location: liste.php?message=Entreprise supprimée avec succès.");
        exit;
    } catch (PDOException $e) {
        header("Location: liste.php?error=" . urlencode("Erreur lors de la suppression : " . $e->getMessage()));
        exit;
    }
} else {
    header("Location: liste.php?error=ID de l'entreprise non spécifié.");
    exit;
}
?>
