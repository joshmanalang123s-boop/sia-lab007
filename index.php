<?php

require __DIR__ . '/vendor/autoload.php';

use Josh\SiaLab7\Models\CatModel;
use Josh\SiaLab7\Controllers\CatsController;

// Load database connection
require __DIR__ . '/config/database.php';
$db = getConnection();

// Initialize model and controller
$catModel = new CatModel($db);
$catsController = new CatsController($catModel);

// Create router
$router = new \Bramus\Router\Router();

// Routes
$router->get('/cats', function() use ($catsController) {
    $catsController->index();
});

$router->get('/cats/{id}', function($id) use ($catsController) {
    $catsController->show($id);
});

$router->post('/cats', function() use ($catsController) {
    $catsController->store();
});

$router->put('/cats/{id}', function($id) use ($catsController) {
    $catsController->update($id);
});

$router->delete('/cats/{id}', function($id) use ($catsController) {
    $catsController->destroy($id);
});

$router->get('/', function() {
    echo "Welcome to the AUF SIA API Platform";
});

$router->run();