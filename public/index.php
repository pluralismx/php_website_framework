<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once '../src/router.php';
require_once '../vendor/autoload.php';

// Cargar controladores
use Pluralis\Website\Router;
use Pluralis\Website\Controllers\PageController;
use Pluralis\Website\Controllers\ContactController;

// Crear una instancia del enrutador
$router = new Router();

// Definir las rutas
$router->add('/', function() {
    $controller = new PageController();
    $controller->home();
});

$router->add('/home', function() {
    $controller = new PageController();
    $controller->home();
});

$router->add('/services', function() {
    $controller = new PageController();
    $controller->services();
});

$router->add('/dental-house-tijuana', function() {
    $controller = new PageController();
    $controller->about();
});

$router->add('/contact', function() {
    $controller = new PageController();
    $controller->contact();
});

// Contact
$router->add('/send-message', function() {
    $controller = new ContactController();
    $controller->sendEmail();
});

// Obtener la ruta solicitada
$requestedRoute = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// echo $requestedRoute;
// die();
// Despachar la ruta solicitada
$router->dispatch($requestedRoute);
