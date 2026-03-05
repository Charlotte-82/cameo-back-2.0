<?php
require_once __DIR__ . '/AuthService.php';
require_once __DIR__ . '/../ClientFolder/ClientService.php';

class AuthController {
    private AuthService $service;
    private ClientService $clientService;

    public function __construct(AuthService $service, ClientService $clientService) {
        $this->service = $service;
        $this->clientService = $clientService;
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

        if ((int)$client['client_is_verified'] === 0) {
            http_response_code(403);
            echo json_encode([
                'error' => 'ACCOUNT_NOT_VERIFIED',
                'message' => 'Votre compte doit être activé. Si vous étiez déjà client sur l\'ancienne version du site, merci d\'utiliser "Mot de passe oublié" pour réinitialiser votre accès.'
            ]);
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

    public function verifyEmail(string $token): void {
        $clientData = $this->service->activateAccount($token); 

        if ($clientData) {
            try {
                $this->clientService->handleCreationClientEmails(
                    $clientData['id_client'], 
                    $clientData
                );
            } catch (Exception $e) {
                error_log("Erreur envoi email suite activation : " . $e->getMessage());
            }

            header("Location: " . CORS_ORIGIN . "/?status=verified");
        } else {
            header("Location: " . CORS_ORIGIN . "/?status=error");
        }
        exit;
    }

    public function requestPasswordReset(string $email): void {
        header('Content-Type: application/json');

        $token = $this->service->generatePasswordResetToken($email);

        if ($token) {
            $this->clientService->sendResetPasswordEmail($email, $token);
        }

        echo json_encode(['message' => 'Si cet email existe, un lien a été envoyé.']);
    }

    public function resetPassword(string $token, string $password): void {
        $success = $this->service->resetPassword($token, $password);

        if ($success) {
            http_response_code(200);
            echo json_encode(['message' => 'Le mot de passe a été mis à jour avec succès.']);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Le lien est invalide ou a expiré.']);
        }
    }
}
