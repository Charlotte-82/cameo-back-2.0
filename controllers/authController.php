<?php
require_once __DIR__ . '/../services/AuthService.php';

class AuthController {
    private AuthService $service;

    public function __construct(AuthService $service) {
        $this->service = $service;
    }

    public function login(array $body): void {
        header('Content-Type: application/json');

        if (empty($body['email']) || empty($body['password'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Email et mot de passe requis']);
            return;
        }

        $user = $this->service->getByEmail($body['email']);
        if (!$user || !password_verify($body['password'], $user['password'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Identifiants incorrects']);
            return;
        }

        unset($user['password']);
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user'] = $user;

        echo json_encode(['message' => 'Connexion réussie', 'user' => $user]);
    }

    public function logout(): void {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_destroy();
        echo json_encode(['message' => 'Déconnexion réussie']);
    }

     public function status(): void {
        header('Content-Type: application/json');
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // C'est ici que tu ajoutes la logique de statut HTTP
        if (!empty($_SESSION['user'])) {
            http_response_code(200); // OK
            echo json_encode(['loggedIn' => true, 'user' => $_SESSION['user']]);
        } else {
            http_response_code(401); // Unauthorized
            echo json_encode(['loggedIn' => false]);
        }
    }
}
