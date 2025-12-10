<?php
declare(strict_types=1);

require_once __DIR__ . '/CommentController.php';

if (!isset($db) && isset($conn)) {
    $db = $conn;
}
if (!isset($db) || !$db instanceof PDO) {
    http_response_code(500);
    echo json_encode(['error' => 'Pas de connexion à la base de données']);
    exit;
}

$controller = new CommentController($db);

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = array_values(array_filter(explode('/', $uri)));

$id = null;
if (isset($segments[1]) && is_numeric($segments[1])) {
    $id = (int)$segments[1];
} elseif (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}

$input = null;
$raw = file_get_contents('php://input');
if ($raw !== false && strlen($raw) > 0) {
    $input = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode(['error' => 'Le contenu JSON est invalide']);
        exit;
    }
}

try {
    switch ($method) {
        case 'GET':
            if ($id !== null) {
                $controller->show((int)$id);
            } else {
                $client = $_GET['client'] ?? null;
                if ($client !== null) {
                    $controller->listByAuthor((int)$client);
                } else {
                    $controller->list();
                }
            }
            break;

        case 'POST':
            $controller->create($input);
            break;

        case 'PUT':
        case 'PATCH':
            if ($id === null) {
                http_response_code(400);
                echo json_encode(['error' => 'Mise à jour impossible, ID manquant']);
                exit;
            }
            $controller->update((int)$id, $input);
            break;

        case 'DELETE':
            if ($id === null) {
                http_response_code(400);
                echo json_encode(['error' => 'Suppression impossible, ID manquant']);
                exit;
            }
            $controller->delete((int)$id);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
