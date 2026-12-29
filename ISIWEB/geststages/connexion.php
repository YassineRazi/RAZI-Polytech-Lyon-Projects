<?php
session_start();
include 'config/db.php';

// Vérifier si l'utilisateur est déjà connecté
if (isset($_SESSION['user'])) {
    header("Location: accueil.php");
    exit;
}
// Gestion du formulaire de connexion
$erreur = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? ''; // étudiant ou professeur

    if (!empty($login) && !empty($password) && !empty($role)) {
        try {
            if ($role === "etudiant") {
                $query = $pdo->prepare("SELECT * FROM etudiant WHERE login = :login AND mdp = :password");
            } elseif ($role === "professeur") {
                $query = $pdo->prepare("SELECT * FROM professeur WHERE login = :login AND mdp = :password");
            } else {
                throw new Exception("Rôle non valide.");
            }

            $query->execute(['login' => $login, 'password' => $password]);
            $user = $query->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Connexion réussie : nouvel identifiant de session, contre la fixation de session
                session_regenerate_id(true);
                $_SESSION['user'] = $user;
                $_SESSION['role'] = $role;
                header("Location: accueil.php");
                exit;
            } else {
                $erreur = "Identifiants incorrects.";
            }
        } catch (Exception $e) {
            $erreur = "Erreur : " . $e->getMessage();
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}

require_once __DIR__ . '/config/twig.php';
echo $twig->render('connexion.html.twig', [
    'error' => $erreur ?: null,
    'login' => $login ?? '',
    'choix' => $role ?? 'etudiant',
]);
