<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Affiche la réponse de maintenance avant de démarrer Laravel si nécessaire.
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Charge les classes PHP installées par Composer.
require __DIR__.'/../vendor/autoload.php';

// Démarre l'application puis transmet la requête HTTP entrante.
/** @var Application $app */
$app = require_once __DIR__.'/../bootstrap/app.php';

$app->handleRequest(Request::capture());
