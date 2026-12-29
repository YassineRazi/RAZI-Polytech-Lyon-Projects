<?php
require_once __DIR__ . '/../config/auth_professeur.php';
include('../config/db.php'); // Connexion à la base de données


// Vérification des données du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Récupérer les données du formulaire
        $nom_entreprise = trim($_POST['nom_entreprise']);
        $nom_contact = trim($_POST['nom_contact']);
        $nom_responsable = trim($_POST['nom_responsable']);
        $rue_entreprise = trim($_POST['rue_entreprise']);
        $cp_entreprise = trim($_POST['cp_entreprise']);
        $ville_entreprise = trim($_POST['ville_entreprise']);
        $tel_entreprise = trim($_POST['tel_entreprise']);
        $fax_entreprise = trim($_POST['fax_entreprise']);
        $email = trim($_POST['email']);
        $observation = trim($_POST['observation']);
        $site_entreprise = trim($_POST['site_entreprise']);
        $niveau = trim($_POST['niveau']);

        // Vérifier que les champs obligatoires ne sont pas vides
        if (empty($nom_entreprise) || empty($rue_entreprise) || empty($cp_entreprise) || empty($ville_entreprise) || empty($tel_entreprise)) {
            throw new Exception("Tous les champs obligatoires doivent être remplis.");
        }

        // Préparer et exécuter l'insertion dans la base de données
        $query = $pdo->prepare("
            INSERT INTO entreprise (
                raison_sociale, nom_contact, nom_resp, rue_entreprise, 
                cp_entreprise, ville_entreprise, tel_entreprise, fax_entreprise, 
                email, observation, site_entreprise, niveau
            ) VALUES (
                :raison_sociale, :nom_contact, :nom_resp, :rue_entreprise, 
                :cp_entreprise, :ville_entreprise, :tel_entreprise, :fax_entreprise, 
                :email, :observation, :site_entreprise, :niveau
            )
        ");

        $query->execute([
            ':raison_sociale' => $nom_entreprise,
            ':nom_contact' => $nom_contact,
            ':nom_resp' => $nom_responsable,
            ':rue_entreprise' => $rue_entreprise,
            ':cp_entreprise' => $cp_entreprise,
            ':ville_entreprise' => $ville_entreprise,
            ':tel_entreprise' => $tel_entreprise,
            ':fax_entreprise' => $fax_entreprise,
            ':email' => $email,
            ':observation' => $observation,
            ':site_entreprise' => $site_entreprise,
            ':niveau' => $niveau,
        ]);

        // Redirection avec un message de succès
        header("Location: liste.php?message=Entreprise ajoutée avec succès.");
        exit;
    } catch (Exception $e) {
        // Redirection avec un message d'erreur
        header("Location: creer.php?error=" . urlencode("Erreur lors de l'ajout de l'entreprise : " . $e->getMessage()));
        exit;
    }
} else {
    // Si la requête n'est pas POST, rediriger vers le formulaire
    header("Location: creer.php");
    exit;
}
