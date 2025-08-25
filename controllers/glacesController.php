<?php
require_once __DIR__ . '/../services/glacesService.php';

class GlacesController {
    private GlacesService $service;

    public function __construct(GlacesService $service) {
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
                if (!empty($body['id_glaces'])) {
                    $glaces = new Glaces($body);
                    echo json_encode($this->service->update($glaces));
                } else {
                    $glaces = new Glaces($body);
                    echo json_encode($this->service->create($glaces));
                }
                break;

            case 'PUT':
                $glaces = new Glaces($body);
                echo json_encode($this->service->update($glaces));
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