<?php
require_once __DIR__ . '/../config/auth_professeur.php';
include('../config/db.php');

try {
    // Vérifiez que toutes les valeurs nécessaires sont définies
    if (!empty($_POST['nom']) && !empty($_POST['prenom']) && 
        !empty($_POST['username']) && !empty($_POST['password']) && 
        !empty($_POST['date_obtention']) && !empty($_POST['classe'])) {

        // Préparez et exécutez la requête d'insertion
        $stmt = $pdo->prepare("INSERT INTO etudiant (nom_etudiant, prenom_etudiant, login, mdp, annee_obtention, num_classe) 
                               VALUES (:nom, :prenom, :username, :password, :date_obtention, :classe)");
        $stmt->execute([
            ':nom' => $_POST['nom'],
            ':prenom' => $_POST['prenom'],
            ':username' => $_POST['username'],
            ':password' => $_POST['password'],
            ':date_obtention' => $_POST['date_obtention'],
            ':classe' => $_POST['classe']
        ]);

        // On enchaîne sur l'inscription du stage, avec l'étudiant et l'entreprise déjà choisis
        header("Location: /geststages/stagiaire/inscription/ajouter.php?" . http_build_query([
            'num_etudiant' => $pdo->lastInsertId(),
            'num_entreprise' => $_POST['num_entreprise'] ?? '',
            'message' => 'Étudiant ajouté. Vous pouvez maintenant inscrire son stage.',
        ]));
        exit;
    }
    $erreur = "Tous les champs sont obligatoires.";
} catch (PDOException $e) {
    $erreur = "Erreur lors de l'insertion : " . $e->getMessage();
}

header("Location: /geststages/stagiaire/liste.php?error=" . urlencode($erreur));
exit;
