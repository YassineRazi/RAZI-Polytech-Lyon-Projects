<?php
require_once __DIR__ . '/../config/auth.php';
include '../config/db.php';
include('sidebar.php');
// Récupérer les professeurs liés à une entreprise
$num_entreprise = $_GET['id'];
$query = $pdo->prepare("SELECT * FROM professeur JOIN stage ON professeur.num_prof = stage.num_prof WHERE stage.num_entreprise = :id");
$query->execute(['id' => $num_entreprise]);
$professeurs = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professeurs Entreprise</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../sidebar.php'; ?>
    <div class="main-content">
        <h1>Professeurs liés à l'entreprise</h1>
        <ul>
            <?php foreach ($professeurs as $professeur): ?>
                <li><?= htmlspecialchars($professeur['nom_prof']) ?> <?= htmlspecialchars($professeur['prenom_prof']) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</body>
</html>
