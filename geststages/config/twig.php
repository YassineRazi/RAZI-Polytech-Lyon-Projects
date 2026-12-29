<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Twig\Loader\FilesystemLoader;
use Twig\Environment;

// Chemin vers vos templates
$loader = new FilesystemLoader(__DIR__ . '/../templates');

// Initialisation de Twig
$twig = new Environment($loader, [
    'cache' => __DIR__ . '/../cache', // Répertoire de cache
    'debug' => true,                                         // Mode débogage
]);

return $twig;
