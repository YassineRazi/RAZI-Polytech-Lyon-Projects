<?php
require_once __DIR__ . '/../config/auth_professeur.php';
include('sidebar.php');

require_once '../config/twig.php';

// Rendu de la page avec Twig
echo $twig->render('entreprise/creer.html.twig');
?>
