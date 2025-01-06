<?php
$host = '127.0.0.1'; // Adresse de l'hôte
$dbname = 'bdd_geststages'; // Nom de la base de données
$username = 'usergs'; // Nom d'utilisateur
$password = 'mdpGS'; // Mot de passe de l'utilisateur

try {
    // Tentative de connexion avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Mode d'erreur détaillé
    echo "Connexion réussie !"; // Message de confirmation
} catch (PDOException $e) {
    // Si erreur de connexion, afficher le message
    die("Erreur de connexion : " . $e->getMessage());
}
?>
