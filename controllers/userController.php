<?php
require_once __DIR__ . '/../services/userService.php';

class UserController {
    private UserService $service;

    public function __construct(UserService $service) {
        $this->service = $service;
    }

    public function handleRequest(string $method, array $params = [], array $body = []): void {
        header('Content-Type: application/json');

        switch ($method) {
            case 'GET':
                if (!empty($params['id'])) {
                    echo json_encode($this->service->getById((int)$params['id']));
                } else {
                    echo json_encode($this->service->getAll());
                }
                break;
            case 'POST':
                $user = new User($body);
                echo json_encode($this->service->create($body));
                break;
            case 'PUT':
                if (!empty($params['id'])) {
                    $id = (int) $params['id'];
                    echo json_encode($this->service->update($id, $body));
                } else {
                    http_response_code(400);
                    echo json_encode(['error' => 'ID manquant pour la mise à jour.']);
                }
                break;
            case 'DELETE':
                echo json_encode($this->service->delete((int)$params['id']));
                break;
            default:
                http_response_code(405);
                echo json_encode(['error' => 'Method Not Allowed']);
        }
    }
}

?>