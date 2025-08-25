<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/workshopController.php';

$db = (new Database())->getConnection();
$controller = new WorkshopController(new WorkshopService($db));

$method = $_SERVER['REQUEST_METHOD'];
$body = json_decode(file_get_contents("php://input"), true) ?? [];

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = explode('/', trim($uri, '/'));
$segments = array_values(array_filter($segments)); 

$params = [];

$base = basename(dirname(__DIR__)); 
if (!empty($segments) && $segments[0] === $base) {
    array_shift($segments);
}

if (isset($segments[1])) {
    $params['id'] = $segments[1];
}


$controller->handleRequest($method, $params, $body);

