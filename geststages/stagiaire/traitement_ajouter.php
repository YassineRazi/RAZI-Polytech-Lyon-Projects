<?php
require_once __DIR__ . '/../config/auth.php';
include('../config/db.php');


try {
    // Vérifiez que toutes les valeurs nécessaires sont définies
    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && 
        !empty($_POST['username']) && !empty($_POST['password']) && 
        !empty($_POST['date_obtention']) && !empty($_POST['classe'])) {

        $nom = $_POST['nom'];
        $prenom = $_POST['prenom'];
        $username = $_POST['username'];
        $password = $_POST['password']; // Hachage du mot de passe
        $date_obtention = $_POST['date_obtention'];
        $classe = $_POST['classe'];

        // Préparez et exécutez la requête d'insertion
        $stmt = $pdo->prepare("INSERT INTO etudiant (nom_etudiant, prenom_etudiant, login, mdp, annee_obtention, num_classe) 
                               VALUES (:nom, :prenom, :username, :password, :date_obtention, :classe)");
        $stmt->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':username' => $username,
            ':password' => $password,
            ':date_obtention' => $date_obtention,
            ':classe' => $classe
        ]);

        // Affichage du message
        echo "<p>Étudiant ajouté avec succès !</p>";
        
        // Redirection après 3 secondes
        header("refresh:3;url=/geststages/stagiaire/liste.php");
        exit;
    } else {
        echo "Erreur : Tous les champs sont obligatoires.";
    }
} catch (PDOException $e) {
    echo "Erreur lors de l'insertion : " . $e->getMessage();
}
?>

