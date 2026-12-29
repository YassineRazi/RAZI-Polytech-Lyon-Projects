<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/twig.php';

try {
    // Requête de base
    $sql = "SELECT * FROM entreprise WHERE 1=1";
    $params = [];

    // Ajout des critères de recherche
    if (!empty($_GET['raison_sociale'])) {
        $sql .= " AND raison_sociale LIKE :raison_sociale";
        $params[':raison_sociale'] = '%' . $_GET['raison_sociale'] . '%';
    }
    if (!empty($_GET['ville'])) {
        $sql .= " AND ville_entreprise LIKE :ville";
        $params[':ville'] = '%' . $_GET['ville'] . '%';
    }
    if (!empty($_GET['nom_resp'])) {
        $sql .= " AND nom_resp LIKE :nom_resp";
        $params[':nom_resp'] = '%' . $_GET['nom_resp'] . '%';
    }

    $sql .= " ORDER BY raison_sociale";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $entreprises = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Rendu du template Twig
    echo $twig->render('entreprise/liste.html.twig', [
        'entreprises' => $entreprises,
    ]);
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
