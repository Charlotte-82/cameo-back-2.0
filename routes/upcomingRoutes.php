<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/HighlightService.php';
require_once __DIR__ . '/../controllers/HighlightController.php';

$db = (new Database())->getConnection();
$controller = new HighlightController(new HighlightService($db));

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $controller->getUpcomingItems();
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Méthode non autorisée']);
}
