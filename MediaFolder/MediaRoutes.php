<?php
declare(strict_types=1);

/**
 * MediaRoutes.php
 * * Ce fichier sert de routeur spécifique pour l'entité Media.
 * Il intercepte les requêtes HTTP, vérifie la validité de la connexion DB,
 * et redirige vers la méthode appropriée du MediaController.
 */

require_once __DIR__ . '/MediaController.php';

$id = null;
foreach ($segments as $seg) {
    if (is_numeric($seg)) {
        $id = (int)$seg;
        break;
    }
}


$method = $_SERVER['REQUEST_METHOD'];
$rawInput = file_get_contents("php://input");
$payload = json_decode($rawInput, true);

if (isset($payload['_method'])) {
    $method = strtoupper($payload['_method']);
}

/**
 * Vérification de la connexion à la base de données.
 * Assure que l'objet $db (PDO) est disponible pour le contrôleur.
 */
if (!isset($db) && isset($conn)) {
    $db = $conn;
}

if (!isset($db) || !$db instanceof PDO) {
    http_response_code(500);
    echo json_encode(['error' => 'Pas de connexion à la base de données']);
    exit;
}

$controller = new MediaController($db);

/**
 * Requêtes selon la méthode HTTP
 */
switch ($method) {
    
     case 'GET':
        if (isset($_GET['featured'])) {
            $controller->showFeatured();
        } elseif (isset($_GET['weekly'])) {
            $controller->showWeekly();
        } elseif (isset($_GET['video']) && $_GET['video'] === 'weekly') {
            $controller->showWeeklyVideo();
        } elseif ($id) {
            $controller->show($id);
        } else {
            $controller->list();
        }
        break;

    case 'PATCH':
        if ($id) {
            $controller->makeStatus($id);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'ID manquant pour PATCH']);
        }
        break;

    case 'POST':
        if (isset($_GET['type']) && $_GET['type'] === 'video') {
            $controller->uploadVideo();
        } else {
            $controller->create();
        }
        break;

    case 'DELETE':
        if ($id) {
            $controller->delete($id);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'ID manquant pour DELETE']);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Méthode non autorisée']);
}