<?php
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ .'/../controllers/UserControllers.php';
require_once __DIR__ . '/../config/database.php';

$db = (new Database())->connect();
$repo = new UserRepository($db);
$service = new UserService($repo);
$controller = new UserController($service);

$router = new Router();

$router->add('GET', '/users', [$controller, 'getAll']);
$router->add('POST', '/users', [$controller, 'create']);

$router->run();
