<?php
try {
    // Connexion à la base de données bdd_geststages
    $pdo = new PDO("mysql:host=127.0.0.1;dbname=bdd_geststages;charset=utf8", "root", ""); // Remplacez "root" et "" par vos identifiants si différents
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // En cas d'erreur, affiche un message
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
