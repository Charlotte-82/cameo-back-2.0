<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/collectionController.php';
require_once __DIR__ . '/../services/collectionService.php';

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = trim($uri, '/');
$method = $_SERVER['REQUEST_METHOD'];

$subpath = '';
if (strpos($path, 'cameo-back/collections') !== false) {
    // if (strpos($path, 'api/collections') !== false) {
    $subpath = substr($path, strlen('cameo-back/collections'));
    // $subpath = substr($path, strlen('api/collections'));
    $subpath = trim($subpath, '/');
} 

$db = (new Database())->getConnection();
$collectionController = new CollectionController(new collectionService($db));

if ($subpath === '' && $method === 'GET') {
    $collectionController->getAllCollections();

} elseif ($subpath === '' && $method === 'POST') {
    $collectionController->createCollection();

} else if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['name'])) {
    $controller->getCollectionByName($_GET['nom']);

} elseif (preg_match('/^(\d+)$/', $subpath, $matches) && $method === 'GET') {
    $collectionId = (int)$matches[1];
    $collectionController->getCollectionById($collectionId);

} elseif (preg_match('/^(\d+)$/', $subpath, $matches) && $method === 'PUT') {
    $collectionId = (int)$matches[1];
    $collectionController->updateCollection($collectionId);

} elseif (preg_match('/^(\d+)$/', $subpath, $matches) && $method === 'DELETE') {
    $collectionId = (int)$matches[1];
    $collectionController->deleteCollection($collectionId);

} else {
    http_response_code(404);
    echo json_encode(['message' => 'Route de collection non trouvée.']);
}