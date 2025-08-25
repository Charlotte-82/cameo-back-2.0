<?php

header('Content-Type: application/json'); 

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/MediaController.php';
require_once __DIR__ . '/../services/MediaService.php';

$db = new Database();
$pdo = $db->getConnection();

$service = new MediaService($pdo);
$controller = new MediaController($service);

$method = $_SERVER['REQUEST_METHOD'];
if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
    $json = file_get_contents('php://input');
    $body = json_decode($json, true) ?? [];
} else {
    $body = $_POST ?? [];
}

$files = $_FILES ?? [];

// Analyse de l'URI
$uri = $_SERVER['REQUEST_URI'];
$scriptName = $_SERVER['SCRIPT_NAME'];
$path = str_replace(dirname($scriptName), '', $uri);
$path = strtok($path, '?');
$segments = explode('/', trim($path, '/'));

$params = [];

// /media/123 → id
if (isset($segments[1]) && is_numeric($segments[1])) {
    $params['id'] = (int)$segments[1];
}
// /media/latest → latest
elseif (isset($segments[1]) && $segments[1] === 'latest') {
    $params['latest'] = true;
}

// Supprimer un média
if ($method === 'DELETE' && isset($params['id'])) {
    try {
        $result = $service->delete($params['id']);
        echo json_encode($result);
        http_response_code(200);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

// Exécuter le contrôleur
try {
    $controller->handleRequest($method, $params, $body, $files);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

