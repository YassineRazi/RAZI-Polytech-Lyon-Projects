<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/twig.php';

// Récupération de l'entreprise via son ID
$num_entreprise = $_GET['id'] ?? null;

if ($num_entreprise) {
    $query = $pdo->prepare("SELECT * FROM entreprise WHERE num_entreprise = :id");
    $query->execute(['id' => $num_entreprise]);
    $entreprise = $query->fetch(PDO::FETCH_ASSOC);

    if ($entreprise) {
        // Rendu du template avec Twig
        // Ses stages, du plus récent au plus ancien
        $query = $pdo->prepare("
            SELECT s.*, CONCAT(e.prenom_etudiant, ' ', e.nom_etudiant) AS etudiant,
                   CONCAT(p.prenom_prof, ' ', p.nom_prof) AS professeur
            FROM stage s
            JOIN etudiant e ON e.num_etudiant = s.num_etudiant
            JOIN professeur p ON p.num_prof = s.num_prof
            WHERE s.num_entreprise = :id
            ORDER BY s.debut_stage DESC
        ");
        $query->execute(['id' => $num_entreprise]);
        echo $twig->render('entreprise/description.html.twig', [
            'entreprise' => $entreprise,
            'stages' => $query->fetchAll(PDO::FETCH_ASSOC),
        ]);
    } else {
        echo "Entreprise introuvable.";
    }
} else {
    echo "ID d'entreprise non spécifié.";
}

