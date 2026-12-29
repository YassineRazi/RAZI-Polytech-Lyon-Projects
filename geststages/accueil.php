<?php

session_start();
if (!isset($_SESSION['user'])) {
    header("Location: connexion.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <h1>Bienvenue, <?= htmlspecialchars($_SESSION['user']['prenom_etudiant'] ?? $_SESSION['user']['prenom_prof'] ?? 'Utilisateur') ?>!</h1>
        <p>Vous êtes connecté en tant que <?= htmlspecialchars($_SESSION['role']) ?>.</p>
    </div>
</body>
</html>
