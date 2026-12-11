<?php

declare(strict_types=1);

use Symfony\Component\Dotenv\Dotenv;

// Vérifiez que le chemin vers autoload.php est correct
require __DIR__ . '/../vendor/autoload.php';

// Vérifiez que le chemin vers le fichier .env est correct
new Dotenv()->bootEnv(__DIR__ . '/../.env');

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
}
