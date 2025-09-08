<?php


require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/WpastryService.php';
require_once __DIR__ . '/../controllers/WpastryController.php';

$db = (new Database())->getConnection();
$controller = new WpastryController(new WpastryService($db));

$method = $_SERVER['REQUEST_METHOD'];

$body = [];


if ($method === 'POST') {
    $body = $_POST;

   if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false)
     {
        $json_input = file_get_contents("php://input");
        $decoded_json = json_decode($json_input, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $body = array_merge($body, $decoded_json); 
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Corps de requête JSON invalide.']);
            exit;
        }
    }
}

elseif ($method === 'PUT' || $method === 'PATCH') { 
    $json_input = file_get_contents("php://input");
    $decoded_json = json_decode($json_input, true);

    if (json_last_error() === JSON_ERROR_NONE) {
        $body = $decoded_json ?? [];
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Corps de requête JSON invalide pour PUT/PATCH.']);
        exit;
    }
}

$uri = $_SERVER['REQUEST_URI'];
$path = str_replace('/cameo-back', '', parse_url($uri, PHP_URL_PATH));
// $path = str_replace('/api', '', parse_url($uri, PHP_URL_PATH)); 
$segments = explode('/', trim($path, '/'));

$params = [];

if (isset($segments[1]) && is_numeric($segments[1])) {
    $params['id'] = $segments[1];
} elseif (isset($segments[1]) && $segments[1] === 'latest') {
    $params['latest'] = true;
}

$controller->handleRequest($method, $params, $body);

?>
