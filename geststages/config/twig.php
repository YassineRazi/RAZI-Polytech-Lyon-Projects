<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Twig\Loader\FilesystemLoader;
use Twig\Environment;

// Chemin vers vos templates
$loader = new FilesystemLoader('/Applications/XAMPP/htdocs/geststages/templates');

// Initialisation de Twig
$twig = new Environment($loader, [
    'cache' => '/Applications/XAMPP/htdocs/geststages/cache', // Répertoire de cache
    'debug' => true,                                         // Mode débogage
]);

return $twig;
