<?php
require_once __DIR__ . '/../services/userService.php';
require_once __DIR__ . '/../services/MailService.php';

class UserController {
    private UserService $service;
    private MailService $mailService;

    public function __construct(UserService $service, MailService $mailService) {
        $this->service = $service;
        $this->mailService = $mailService;
    }

    public function handleRequest(string $method, array $params = [], array $body = []): void {
        header('Content-Type: application/json');

        switch ($method) {
            case 'GET':
                if (!empty($params['id'])) {
                    $user = $this->service->getById((int)$params['id']);
                    if ($user) {
                        echo json_encode($user);
                    } else {
                        http_response_code(404);
                        echo json_encode(['error' => 'Utilisateur non trouvé.']);
                    }
                } else {
                    echo json_encode($this->service->getAll());
                }
                break;

            case 'POST':
               
                $result = $this->service->create($body);

                if ($result) {
                    $subject = "Bienvenue au Caméo !";
                    $emailBody = "Bonjour {$body['firstname']},<br><br>Votre compte a été créé avec succès. Bienvenue !";
                    $this->mailService->sendEmail($body['email'], $subject, $emailBody);

                    http_response_code(201); 
                    echo json_encode($result);
                } else {
                    http_response_code(500);
                    echo json_encode(['error' => 'Échec de la création de l\'utilisateur.']);
                }
                break;

            case 'PUT':
                if (empty($params['id'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'ID manquant pour la mise à jour.']);
                    break;
                }

                $id = (int)$params['id'];
                $result = $this->service->update($id, $body);

                if ($result) {
                    echo json_encode($result);
                } else {
                    http_response_code(404); 
                    echo json_encode(['error' => 'Échec de la mise à jour de l\'utilisateur ou utilisateur non trouvé.']);
                }
                break;

            case 'DELETE':
                if (empty($params['id'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'ID manquant pour la suppression.']);
                    break;
                }
                
                $id = (int)$params['id'];
                $result = $this->service->delete($id);

                if ($result) {
                    http_response_code(204); 
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Utilisateur non trouvé ou échec de la suppression.']);
                }
                break;

            default:
                http_response_code(405);
                echo json_encode(['error' => 'Method Not Allowed']);
                break;
        }
    }
}
?>