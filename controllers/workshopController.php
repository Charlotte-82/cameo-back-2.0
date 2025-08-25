<?php
require_once __DIR__ . '/../services/workshopService.php';

class WorkshopController {
    private WorkshopService $service;

    public function __construct(WorkshopService $service) {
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
                $workshop = new Workshop($body);
                echo json_encode($this->service->create($workshop));
                break;
            case 'PUT':
                $workshop = new Workshop($body);
                echo json_encode($this->service->update($workshop));
                break;
            case 'DELETE':
                if (isset($params['id'])) {
                    $id = (int) $params['id'];
                    $result = $this->service->delete($id);

                    if ($result['success']) {
                        http_response_code(200);
                        echo json_encode(['message' => "Atelier {$id} supprimé avec succès."]);
                    } else {
                        http_response_code(400); // Bad Request
                        echo json_encode(['error' => $result['error']]);
                    }
                } else {
                    http_response_code(400);
                    echo json_encode(['error' => "ID d'atelier manquant pour la suppression."]);
                }
                break;

            default:
                http_response_code(405);
                echo json_encode(['error' => 'Method Not Allowed']);
        }
    }
}

?>