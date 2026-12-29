<?php
require_once __DIR__ . '/../config/auth_professeur.php';
require_once __DIR__ . '/../config/twig.php';

echo $twig->render('entreprise/formulaire.html.twig');
