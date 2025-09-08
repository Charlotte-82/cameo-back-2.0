<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/FullCakeController.php';
require_once __DIR__ . '/../services/FullCakeService.php';

$db = (new Database())->getConnection();

$fullCakeService = new FullCakeService($db);
$fullCakeController = new FullCakeController($db);

$method = $_SERVER['REQUEST_METHOD'];

// Les données JSON sont lues pour les requêtes non-GET et non-POST
if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
    $json = file_get_contents('php://input');
    $body = json_decode($json, true) ?? [];
} else {
    $body = $_POST ?? [];
}

$files = $_FILES ?? [];

$uri = $_SERVER['REQUEST_URI'];
$path = parse_url($uri, PHP_URL_PATH);
$segments = explode('/', trim($path, '/'));

$params = [];
$resourceIndex = array_search('fullcakes', $segments);

if ($resourceIndex !== false && isset($segments[$resourceIndex + 1]) && is_numeric($segments[$resourceIndex + 1])) {
    $params['id'] = (int)$segments[$resourceIndex + 1];
}

// Gérer la requête DELETE séparément
if ($method === 'DELETE' && isset($params['id'])) {
    try {
        $result = $fullCakeService->delete($params['id']);
        if ($result) {
            http_response_code(200);
            echo json_encode(['message' => 'Gâteau supprimé avec succès.']);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Gâteau non trouvé ou n\'a pas pu être supprimé.']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit;
}

try {
    $fullCakeController->handleRequest($method, $params, $body, $files);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}