<?php

require_once 'config-dev.php';
// require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Origin: " . CORS_ORIGIN);
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
    http_response_code(200);
    exit();
}


require_once 'vendor/autoload.php';

require_once __DIR__ . '/config/database.php';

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
    case 'media':
        require_once __DIR__ . '/routes/media.php';
        break;
    case 'glaces':
        require_once __DIR__ . '/routes/glacesRoutes.php';
        break;
    case 'boissonsfroides':
        require_once __DIR__ . '/routes/boissonsFroidesRoutes.php';
        break;
    case 'boissonschaudes':
        require_once __DIR__ . '/routes/boissonsChaudesRoutes.php';
        break;
    case 'cakes':
        require_once __DIR__ . '/routes/cakeRoutes.php';
        break;
    case 'users':
        require_once __DIR__ . '/routes/userRoutes.php';
        break;
    case 'workshops':
        require_once __DIR__ . '/routes/workshopRoutes.php';
        break;
    case 'events':
        require_once __DIR__ . '/routes/eventRoutes.php';
        break;
    case 'articles':
        require_once __DIR__ . '/routes/articleRoutes.php';
        break;
    case 'comments':
        require_once __DIR__ . '/routes/commentRoutes.php';
        break;
    case 'reservations':
        require_once __DIR__ . '/routes/reservationRoutes.php';
        break;
    case 'wpastry':
        require_once __DIR__ . '/routes/wpastry.php';
        break;
    case 'highlight':
        require_once __DIR__ . '/routes/highlightRoutes.php';
        break;
    case 'upcoming':
        require_once __DIR__ . '/routes/upcomingRoutes.php';
        break;
    case 'auth':
        require_once __DIR__ . '/routes/authRoutes.php';
        break;
    case 'collections':
        require_once __DIR__ . '/routes/collectionRoutes.php';
        break;
    case 'thes':
        require_once __DIR__ . '/routes/teaRoutes.php';
        break;
    case 'fullcakes':
        require_once __DIR__ . '/routes/fullcakeRoutes.php';
        break;


    default:
        http_response_code(404);
        echo json_encode(['error' => 'Route not found']);
}
?>