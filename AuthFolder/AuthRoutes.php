<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/AuthService.php';
require_once __DIR__ . '/AuthController.php';
require_once __DIR__ . '/../ClientFolder/ClientService.php';
require_once __DIR__ . '/../MailingFolder/MailService.php';

$db = (new Database())->getConnection();
$mailer = new MailService();
$authService = new AuthService($db);
$clientService = new ClientService($db, $mailer);

$authController = new AuthController($authService, $clientService);
// $authController = new AuthController(new AuthService($db));

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// $segments = explode('/', trim($uri, '/')); 
$basePath = parse_url(BASE_URL_AUTH, PHP_URL_PATH); 
$action = trim(str_replace($basePath, '', $uri), '/');
$body = json_decode(file_get_contents("php://input"), true) ?? [];

// DEBUG TEMPORAIRE
//  echo "Action détectée : " . $action; 
//  exit;

switch ($action) {
    case 'login':
        if ($method === 'POST') {
            $authController->login($body);
        } else {
            http_response_code(405);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Method Not Allowed']);
        }
        break;

    case 'logout':
        if ($method === 'POST' || $method === 'GET') {
            $authController->logout();
        } else {
            http_response_code(405);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Method Not Allowed']);
        }
        break;

    case 'status':
        if ($method === 'GET') {
            $authController->status();
        } else {
            http_response_code(405);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Method Not Allowed']);
        }
        break;

    case 'reset-password':
        if ($method === 'POST') {
            $data = json_decode(file_get_contents('php://input'), true);
            
            $token = $data['token'] ?? '';
            $newPassword = $data['password'] ?? '';

            if (empty($token) || empty($newPassword)) {
                http_response_code(400);
                echo json_encode(['error' => 'Données incomplètes.']);
                break;
            }

            $authController->resetPassword($token, $newPassword);
        } else {
            http_response_code(405); 
        }
        break;

    case 'verify-email':
        if ($method === 'GET') {
            $token = $_GET['token'] ?? '';
            
            if (empty($token)) {
                http_response_code(400);
                echo json_encode(['error' => 'Token manquant.']);
                break;
            }
            $authController->verifyEmail($token);
        } else {
            http_response_code(405);
            echo json_encode(['error' => 'Method Not Allowed']);
        }
        break;

        case 'request-password-reset':
            if ($method === 'POST') {
                $data = json_decode(file_get_contents('php://input'), true);
                $email = $data['mail'] ?? '';

                if (empty($email)) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Email requis.']);
                    break;
                }
                $authController->requestPasswordReset($email); 
            } else {
                http_response_code(405);
            }
            break;

    default:
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Endpoint auth inconnu']);
}
