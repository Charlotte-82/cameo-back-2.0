<?php
require_once __DIR__ . '/../services/boissonsFroidesService.php';

class BoissonsFroidesController {
    private BoissonsFroidesService $service;

    public function __construct(BoissonsFroidesService $service) {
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
                if (!empty($body['id_boissonsfroides'])) {
                    $boissonsfroides = new BoissonsFroides($body);
                    echo json_encode($this->service->update($boissonsfroides));
                } else {
                    $boissonsfroides = new BoissonsFroides($body);
                    echo json_encode($this->service->create($boissonsfroides));
                }
                break;

            case 'PUT':
                $boissonsfroides = new BoissonsFroides($body);
                echo json_encode($this->service->update($boissonsfroides));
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