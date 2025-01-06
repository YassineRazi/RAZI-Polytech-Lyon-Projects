<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <ul>
        <li class="<?= ($currentPage == 'connexion.php') ? 'active' : ''; ?>">
            <a href="/geststages/connexion.php"><i class="fa fa-home"></i> Accueil</a>
        </li>
        <li class="<?= ($currentPage == 'entreprise/liste.php') ? 'active' : ''; ?>">
            <a href="/geststages/entreprise/liste.php"><i class="fa fa-building"></i> Entreprise</a>
        </li>
        <li class="<?= ($currentPage == 'stagiaire/liste.php') ? 'active' : ''; ?>">
            <a href="/geststages/stagiaire/liste.php"><i class="fa fa-user"></i> Stagiaire</a>
        </li>
        <li class="<?= ($currentPage == 'stagiaire/ajouter.php') ? 'active' : ''; ?>">
            <a href="/geststages/stagiaire/ajouter.php"><i class="fa fa-clipboard"></i> Inscription</a>
        </li>
        <li class="<?= ($currentPage == 'aide.php') ? 'active' : ''; ?>">
            <a href="/geststages/aide.php"><i class="fa fa-question-circle"></i> Aide</a>
        </li>
    </ul>
    <!-- Formulaire de déconnexion -->
    <form method="post" action="/geststages/deconnexion.php" class="logout-form" style="margin-top: 20px;">
        <button type="submit" class="logout-button">
            <i class="fa fa-sign-out-alt"></i> Déconnexion
        </button>
    </form>
</div>
