<?php
include('sidebar.php');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../config/twig.php';

// Rendu de la page avec Twig
echo $twig->render('entreprise/creer.html.twig');
?>
