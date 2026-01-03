<?php
require_once __DIR__ . '/AuthService.php';

class AuthController {
    private AuthService $service;

    public function __construct(AuthService $service) {
        $this->service = $service;
    }

    public function login(array $body): void {
        header('Content-Type: application/json');

        if (empty($body['client_mail']) || empty($body['client_password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Email et mot de passe requis']);
            return;
        }

        $client = $this->service->getByEmail($body['client_mail']);
        
        if (!$client || !password_verify($body['client_password'], $client['client_password'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Identifiants incorrects']);
            return;
        }

        unset($client['client_password']);
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION['client'] = $client;

        http_response_code(200);
        echo json_encode(['message' => 'Connexion réussie', 'client' => $client]);
    }

    public function logout(): void {
        header('Content-Type: application/json');
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $_SESSION = [];
        
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        
        session_destroy();
        
        http_response_code(200);
        echo json_encode(['message' => 'Déconnexion réussie']);
    }

    public function status(): void {
        header('Content-Type: application/json');
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!empty($_SESSION['client'])) {
            $email = $_SESSION['client']['client_mail'];
            $client = $this->service->getByEmail($email);
            
            if ($client) {
                unset($client['client_password']);
                http_response_code(200); 
                echo json_encode(['loggedIn' => true, 'client' => $client]);
            } else {
                http_response_code(401); 
                echo json_encode(['loggedIn' => false]);
            }
        } else {
            http_response_code(401); 
            echo json_encode(['loggedIn' => false]);
        }
    }
}
