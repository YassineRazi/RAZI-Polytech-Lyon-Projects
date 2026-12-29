<?php
require_once __DIR__ . '/../config/auth_professeur.php';
include('../config/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $num_entreprise = $_POST['id'];

    try {
        // Une entreprise liée à un stage ne peut pas être supprimée (clé étrangère)
        $stages = $pdo->prepare("SELECT COUNT(*) FROM stage WHERE num_entreprise = :num_entreprise");
        $stages->execute([':num_entreprise' => $num_entreprise]);
        if ($stages->fetchColumn() > 0) {
            header("Location: liste.php?error=" . urlencode("Cette entreprise accueille au moins un stage : elle ne peut pas être supprimée."));
            exit;
        }

        // Tout ou rien : les spécialités ne sont pas perdues si la suppression échoue
        $pdo->beginTransaction();
        $deleteLinked = $pdo->prepare("DELETE FROM spec_entreprise WHERE num_entreprise = :num_entreprise");
        $deleteLinked->execute([':num_entreprise' => $num_entreprise]);
        $deleteEntreprise = $pdo->prepare("DELETE FROM entreprise WHERE num_entreprise = :num_entreprise");
        $deleteEntreprise->execute([':num_entreprise' => $num_entreprise]);
        $pdo->commit();

        header("Location: liste.php?message=" . urlencode("Entreprise supprimée avec succès."));
        exit;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        header("Location: liste.php?error=" . urlencode("Erreur lors de la suppression : " . $e->getMessage()));
        exit;
    }
} else {
    header("Location: liste.php?error=" . urlencode("ID de l'entreprise non spécifié."));
    exit;
}
