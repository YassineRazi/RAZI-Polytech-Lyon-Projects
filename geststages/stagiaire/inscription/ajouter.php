<?php
require_once __DIR__ . '/../../config/auth_professeur.php';
require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../vendor/autoload.php';

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../../templates');
$twig = new \Twig\Environment($loader, ['cache' => false]);

$erreur = $_GET['error'] ?? null;
// Valeurs du formulaire : celles envoyées, sinon celles passées dans l'adresse
$valeurs = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : $_GET;

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $obligatoires = ['num_entreprise', 'num_etudiant', 'num_prof', 'debut_stage', 'fin_stage', 'type_stage'];
        $manquants = array_filter($obligatoires, fn($champ) => empty($_POST[$champ]));

        if ($manquants) {
            $erreur = 'Tous les champs marqués * sont obligatoires.';
        } elseif (!in_array($_POST['type_stage'], ['stage', 'alternance'], true)) {
            $erreur = 'Type de stage inconnu.';
        } elseif ($_POST['fin_stage'] < $_POST['debut_stage']) {
            $erreur = 'La fin du stage doit être après son début.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO stage (debut_stage, fin_stage, type_stage, desc_projet, observation_stage, num_etudiant, num_prof, num_entreprise)
                                   VALUES (:debut, :fin, :type, :description, :observation, :etudiant, :prof, :entreprise)");
            $stmt->execute([
                ':debut' => $_POST['debut_stage'],
                ':fin' => $_POST['fin_stage'],
                ':type' => $_POST['type_stage'],
                ':description' => $_POST['desc_projet'] ?? '',
                ':observation' => $_POST['observation_stage'] ?? '',
                ':etudiant' => $_POST['num_etudiant'],
                ':prof' => $_POST['num_prof'],
                ':entreprise' => $_POST['num_entreprise'],
            ]);
            header('Location: /geststages/stagiaire/liste.php?message=' . urlencode('Stage inscrit avec succès.'));
            exit;
        }
    }
} catch (PDOException $e) {
    $erreur = "Erreur lors de l'inscription : " . $e->getMessage();
}

try {
    // Récupération des listes pour les sélecteurs
    $entreprises = $pdo->query("SELECT num_entreprise AS id, raison_sociale AS nom FROM entreprise ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
    $etudiants = $pdo->query("SELECT num_etudiant AS id, CONCAT(nom_etudiant, ' ', prenom_etudiant) AS nom FROM etudiant ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
    $professeurs = $pdo->query("SELECT num_prof AS id, CONCAT(nom_prof, ' ', prenom_prof) AS nom FROM professeur ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur lors de la récupération des données : " . $e->getMessage());
}

echo $twig->render('stagiaire/inscription.html.twig', [
    'choix' => [
        ['champ' => 'num_entreprise', 'libelle' => 'Entreprise', 'options' => $entreprises],
        ['champ' => 'num_etudiant', 'libelle' => 'Étudiant', 'options' => $etudiants],
        ['champ' => 'num_prof', 'libelle' => 'Professeur', 'options' => $professeurs],
    ],
    'valeurs' => $valeurs,
    'message' => $_GET['message'] ?? null,
    'error' => $erreur,
]);
