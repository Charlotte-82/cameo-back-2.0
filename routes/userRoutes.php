<?php
require_once __DIR__ . '/../controllers/userController.php';
require_once __DIR__ . '/../services/userService.php';
require_once __DIR__ . '/../config/database.php';

$db = (new Database())->getConnection();
$userService = new UserService($db);
$mailService = new MailService();
$controller = new UserController($userService, $mailService, $db);

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$body = json_decode(file_get_contents("php://input"), true) ?? [];
$params = $_GET;

if (preg_match('/\/users\/(\d+)$/', $uri, $matches)) {
    $params['id'] = $matches[1];
}

$controller->handleRequest($method, $params, $body);
