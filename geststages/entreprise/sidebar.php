<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar" style="position: relative; padding-bottom: 50px; background-color: #2c3e50; color: white; height: 100vh;">
    <ul style="list-style: none; padding: 0; margin: 0;">
        <li class="<?= ($currentPage == 'connexion.php') ? 'active' : ''; ?>" style="margin-bottom: 10px;">
            <a href="/geststages/connexion.php" style="text-decoration: none; color: white; display: flex; align-items: center; padding: 10px 15px;">
                <img src="/geststages/images/home.png" alt="Accueil" style="width: 20px; height: 20px; margin-right: 10px;">
                Accueil
            </a>
        </li>
        <li class="<?= ($currentPage == 'entreprise/liste.php') ? 'active' : ''; ?>" style="margin-bottom: 10px;">
            <a href="/geststages/entreprise/liste.php" style="text-decoration: none; color: white; display: flex; align-items: center; padding: 10px 15px;">
                <img src="/geststages/images/entreprise.png" alt="Entreprise" style="width: 20px; height: 20px; margin-right: 10px;">
                Entreprise
            </a>
        </li>
        <li class="<?= ($currentPage == 'stagiaire/liste.php') ? 'active' : ''; ?>" style="margin-bottom: 10px;">
            <a href="/geststages/stagiaire/liste.php" style="text-decoration: none; color: white; display: flex; align-items: center; padding: 10px 15px;">
                <img src="/geststages/images/stage.png" alt="Stagiaire" style="width: 20px; height: 20px; margin-right: 10px;">
                Stagiaire
            </a>
        </li>
        <li class="<?= ($currentPage == 'stagiaire/ajouter.php') ? 'active' : ''; ?>" style="margin-bottom: 10px;">
            <a href="/geststages/stagiaire/ajouter.php" style="text-decoration: none; color: white; display: flex; align-items: center; padding: 10px 15px;">
                <img src="/geststages/images/inscrire.png" alt="Inscription" style="width: 20px; height: 20px; margin-right: 10px;">
                Inscription
            </a>
        </li>
        <li class="<?= ($currentPage == 'aide.php') ? 'active' : ''; ?>" style="margin-bottom: 10px;">
            <a href="/geststages/aide.php" style="text-decoration: none; color: white; display: flex; align-items: center; padding: 10px 15px;">
                <img src="/geststages/images/aide.png" alt="Aide" style="width: 20px; height: 20px; margin-right: 10px;">
                Aide
            </a>
        </li>
    </ul>
    <form method="post" action="/geststages/deconnexion.php" class="logout-form" style="
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        margin: 0;
        padding: 0;
        text-align: left;
        background-color: transparent;
    ">
        <button type="submit" class="logout-button" style="
            display: flex;
            align-items: center;
            justify-content: flex-start;
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 0;
            padding: 10px;
            font-size: 12px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            outline: none;
            box-shadow: none;
            width: 100%;
        ">
            <img src="/geststages/images/deconnexion.png" alt="Déconnexion" style="width: 20px; height: 20px; margin-right: 5px;">
            Déconnexion
        </button>
    </form>
</div>
