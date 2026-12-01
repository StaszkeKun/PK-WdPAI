<?php

declare(strict_types=1);

use App\Controller\DefaultController;
use App\Controller\RecipeController;
use App\Controller\AuthController;
use App\Routing;

require_once dirname(__DIR__) . '/vendor/autoload.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$routing = new Routing();

$routing->get('/recipes', RecipeController::class, 'index');
$routing->get('/recipes/{id}', RecipeController::class, 'show');
$routing->get('/', DefaultController::class, 'index');
$routing->post('/', DefaultController::class, 'addItem');
$routing->post('/ingredients/{id}/delete', DefaultController::class, 'deleteItem');
$routing->post('/ingredients/{id}/threshold', DefaultController::class, 'setThreshold');

$routing->get('/login', AuthController::class, 'loginForm');
$routing->post('/login', AuthController::class, 'login');
$routing->get('/register', AuthController::class, 'registerForm');
$routing->post('/register', AuthController::class, 'register');
$routing->get('/logout', AuthController::class, 'logout');

$routeFound = $routing->dispatch(
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REQUEST_URI'],
);

if (!$routeFound) {
    http_response_code(404);
    (new DefaultController())->notFound();
}
