<?php
session_start();
include 'config/db.php';

// Vérifier si l'utilisateur est déjà connecté
if (isset($_SESSION['user'])) {
    header("Location: accueil.php");
    exit;
}
if (isset($_POST['logout'])) {
    // Détruire la session
    session_unset();
    session_destroy();
    // Rediriger vers la page de connexion
    header('Location: /geststages/connexion.php');
    exit;
}
// Gestion du formulaire de connexion
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $password = $_POST['password'];
    $role = $_POST['role']; // étudiant ou professeur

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
                $message = "Identifiants incorrects.";
            }
        } catch (Exception $e) {
            $message = "Erreur : " . $e->getMessage();
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="main-content">
        <h1>Gestion des stages</h1>
        <div class="login-box">
            <?php if (!empty($message)): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>
            <form action="connexion.php" method="POST">
                <label for="login">Login :</label>
                <input type="text" id="login" name="login" required>

                <label for="password">Mot de passe :</label>
                <input type="password" id="password" name="password" required>

                <label for="role">Vous êtes :</label>
                <div class="radio-group">
                    <input type="radio" id="etudiant" name="role" value="etudiant" required>
                    <label for="etudiant">Étudiant</label>
                </div>
                <div class="radio-group">
                    <input type="radio" id="professeur" name="role" value="professeur" required>
                    <label for="professeur">Professeur</label>
                </div>


                <button type="submit">Connexion</button>
            </form>
        </div>
    </div>
</body>
</html>
