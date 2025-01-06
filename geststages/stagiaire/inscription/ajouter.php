<?php
include '../config/db.php';
// Récupération des listes pour les sélecteurs
try {
    $entreprises = $pdo->query("SELECT num_entreprise, raison_sociale FROM entreprise")->fetchAll(PDO::FETCH_ASSOC);
    $etudiants = $pdo->query("SELECT num_etudiant, CONCAT(nom_etudiant, ' ', prenom_etudiant) AS nom_complet FROM etudiant")->fetchAll(PDO::FETCH_ASSOC);
    $professeurs = $pdo->query("SELECT num_prof, CONCAT(nom_prof, ' ', prenom_prof) AS nom_complet FROM professeur")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription d'un Stage</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../sidebar.php'; ?>
    <div class="main-content">
        <h1>Inscription d'un Stage</h1>
        <form action="traitement_ajouter.php" method="POST">
            <fieldset>
                <legend>Contact</legend>
                <label for="entreprise">Entreprise *</label>
                <select id="entreprise" name="num_entreprise" required>
                    <option value="">Sélectionnez une entreprise</option>
                    <?php foreach ($entreprises as $entreprise): ?>
                        <option value="<?= $entreprise['num_entreprise'] ?>"><?= htmlspecialchars($entreprise['raison_sociale']) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="etudiant">Étudiant *</label>
                <select id="etudiant" name="num_etudiant" required>
                    <option value="">Sélectionnez un étudiant</option>
                    <?php foreach ($etudiants as $etudiant): ?>
                        <option value="<?= $etudiant['num_etudiant'] ?>"><?= htmlspecialchars($etudiant['nom_complet']) ?></option>
                    <?php endforeach; ?>
                </select>

                <label for="professeur">Professeur *</label>
                <select id="professeur" name="num_prof" required>
                    <option value="">Sélectionnez un professeur</option>
                    <?php foreach ($professeurs as $professeur): ?>
                        <option value="<?= $professeur['num_prof'] ?>"><?= htmlspecialchars($professeur['nom_complet']) ?></option>
                    <?php endforeach; ?>
                </select>
            </fieldset>

            <fieldset>
                <legend>Description du Stage</legend>
                <label for="debut-stage">Date de début du stage *</label>
                <input type="date" id="debut-stage" name="debut_stage" required>

                <label for="fin-stage">Date de fin du stage *</label>
                <input type="date" id="fin-stage" name="fin_stage" required>

                <label for="type-stage">Type de stage *</label>
                <select id="type-stage" name="type_stage" required>
                    <option value="">Sélectionnez un type</option>
                    <option value="Stage">Stage</option>
                    <option value="Alternance">Alternance</option>
                </select>

                <label for="desc-projet">Description du projet :</label>
                <textarea id="desc-projet" name="desc_projet"></textarea>

                <label for="observation">Observation :</label>
                <textarea id="observation" name="observation_stage"></textarea>
            </fieldset>

            <div class="alert alert-info">
                Les champs comportant le symbole * sont obligatoires
            </div>
            <button type="submit">Inscrire</button>
        </form>
    </div>
</body>
</html>
