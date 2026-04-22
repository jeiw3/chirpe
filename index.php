<?php


require_once 'config/Database.php';
require_once 'app/models/User.php';
require_once '../chirpe/app/models/ChirpModel.php';
require_once 'services/UserService.php';
require_once 'core/Router.php';
require_once 'app/controllers/UserController.php';
require_once 'app/controllers/ChirpController';
require_once '../chirpe/services/ChirpService.php';


$conn = new Database('root', '');
$user = new User();
$services = new UserService($conn);


$router = new Router();
$router->get('/users', [UserController::class, 'index']);

$router->get('/users/create', [UserController::class, 'create']);

$router->post('/users/create', [UserController::class, 'store']);


$router->get('/users/{id}', [UserController::class, 'show']);

$router->post('/chirp/create', [ChirpController::class, 'createChirp']);




//traemos la ruta ingresada por el usuario para ejecutarla
$uri = $_SERVER['REQUEST_URI'];
//normalizamos la uri
$uri = str_replace('/chirpe', '', $uri);
$method = $_SERVER['REQUEST_METHOD'];

$router->resolve($method, $uri);
