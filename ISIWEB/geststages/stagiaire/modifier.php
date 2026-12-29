<?php
require_once __DIR__ . '/../config/auth_professeur.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/twig.php';
if (!isset($_GET['id'])) {
    die("ID de l'étudiant manquant.");
}

$num_etudiant = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect data from the form
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $login = $_POST['login'];
    $password = $_POST['password'] ?: null; // laissé vide : inchangé
    $date_obtention = $_POST['date_obtention'] ?: null;
    $classe = $_POST['classe'];

    // Update query including all fields
    $updateQuery = $pdo->prepare("
        UPDATE etudiant 
        SET nom_etudiant = :nom, 
            prenom_etudiant = :prenom, 
            login = :login, 
            mdp = COALESCE(:password, mdp), 
            annee_obtention = :date_obtention, 
            num_classe = :classe
        WHERE num_etudiant = :num_etudiant
    ");
    $updateQuery->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'login' => $login,
        'password' => $password,
        'date_obtention' => $date_obtention,
        'classe' => $classe,
        'num_etudiant' => $num_etudiant,
    ]);

    header("Location: liste.php?message=" . urlencode("Étudiant modifié avec succès."));
    exit;
}

// Fetch current student details
$query = $pdo->prepare("SELECT * FROM etudiant WHERE num_etudiant = :num_etudiant");
$query->execute(['num_etudiant' => $num_etudiant]);
$etudiant = $query->fetch(PDO::FETCH_ASSOC);

if (!$etudiant) {
    die("Étudiant introuvable.");
}

// Fetch all available classes
$classesQuery = $pdo->prepare("SELECT * FROM classe");
$classesQuery->execute();
$classes = $classesQuery->fetchAll(PDO::FETCH_ASSOC);

echo $twig->render('stagiaire/formulaire.html.twig', [
    'etudiant' => $etudiant,
    'classes' => $classes,  // Pass the available classes to the template
]);
