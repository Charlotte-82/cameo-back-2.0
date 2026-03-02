<?php

require_once 'dev config/config-dev.php';
// require_once 'config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Origin: " . CORS_ORIGIN);
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
    http_response_code(200);
    exit();
}

require_once 'vendor/autoload.php';

require_once __DIR__ . '/config/database.php';

$database = new Database();
$db = $database->getConnection(); 

header('Content-Type: application/json'); 

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = explode('/', trim($uri, '/'));
$segments = array_values(array_filter($segments));

$base = basename(__DIR__);

if (!empty($segments) && $segments[0] === $base) {
    array_shift($segments);
}

$resource = $segments[0] ?? null;

switch ($resource) {
    case 'product':
        require_once __DIR__ . '/ProductFolder/ProductRoutes.php';
        break;
    case 'activity':
        require_once __DIR__ . '/ActivityFolder/ActivityRoutes.php';
        break;
    case 'booking':
        require_once __DIR__ . '/BookingFolder/BookingRoutes.php';
        break;
    case 'article':
        require_once __DIR__ . '/ArticleFolder/ArticleRoutes.php';
        break;
    case 'client':
        require_once __DIR__ . '/ClientFolder/ClientRoutes.php';
        break;
    case 'collection':
        require_once __DIR__ . '/CollectionFolder/CollectionRoutes.php';
        break;
    case 'comment':
        require_once __DIR__ . '/CommentFolder/CommentRoutes.php';
        break;
    case 'contain':
        require_once __DIR__ . '/CollectionFolder/ContainRoutes.php';
        break;
    case 'media':
        require_once __DIR__ . '/MediaFolder/MediaRoutes.php';
        break;
    case 'weekly':
        require_once __DIR__ . '/WeeklyFolder/WeeklyRoutes.php';
        break;
    case 'auth':
        require_once __DIR__ . '/AuthFolder/AuthRoutes.php';
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
}
?>