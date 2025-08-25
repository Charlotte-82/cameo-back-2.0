<?php
require_once __DIR__ . '/../controllers/userController.php';
require_once __DIR__ . '/../services/UserService.php';
require_once __DIR__ . '/../config/database.php';

$db = (new Database())->getConnection();
$controller = new UserController(new UserService($db));

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$body = json_decode(file_get_contents("php://input"), true) ?? [];
$params = $_GET;

// Extraire l'ID de l'URI pour les méthodes PUT, GET, DELETE
if (preg_match('/\/users\/(\d+)$/', $uri, $matches)) {
    $params['id'] = $matches[1];
}

$controller->handleRequest($method, $params, $body);
