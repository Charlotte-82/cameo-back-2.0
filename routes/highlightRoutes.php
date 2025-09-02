<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/HighlightService.php';
require_once __DIR__ . '/../controllers/HighlightController.php';

$db = new Database();
$pdo = $db->getConnection();

$service = new HighlightService($pdo);
$controller = new HighlightController($service);

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];

$path = parse_url($uri, PHP_URL_PATH);

// $route = str_replace('/api/highlight', '', $path);
$route = str_replace('/cameo-back/highlight', '', $path);
$route = trim($route, '/');

switch ($method) {
    case 'GET':
        if ($route === 'featured') {
            $controller->getFeaturedItem();
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Route GET inconnue']);
        }
        break;

    case 'POST':
        if ($route === '') { 
            $controller->updateFeaturedItemWithPhoto($_POST, $_FILES);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Route POST inconnue']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Méthode non autorisée']);
        break;
}
