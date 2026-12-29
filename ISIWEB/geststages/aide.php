<?php
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/twig.php';

echo $twig->render('aide.html.twig');
