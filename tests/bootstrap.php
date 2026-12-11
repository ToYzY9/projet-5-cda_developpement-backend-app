<?php

use Symfony\Component\Dotenv\Dotenv;

require dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = new Dotenv();

// Vérification de la version de Symfony Dotenv
if (method_exists($dotenv, 'bootEnv')) {
    $dotenv->bootEnv(dirname(__DIR__) . '/.env');
} else {
    // Gestion alternative si bootEnv n'est pas disponible
    $dotenv->load(dirname(__DIR__) . '/.env');
}

// Vérification de la constante VERSION
if (defined('Symfony\Component\Dotenv\Dotenv::VERSION')) {
    echo 'Version de Dotenv : ' . Dotenv::VERSION;
} else {
    echo 'La constante VERSION n\'est pas définie.';
}

if ($_SERVER['APP_DEBUG']) {
    umask(0000);
}
