<?php
require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../app/Controllers/ProverbsController.php';

$router = new Router();

$router->get('/proverbs', [ProverbsController::class, 'index']);