<?php
require_once __DIR__ . '/../services/teaService.php';

class ThesController {
    private ThesService $service;

    public function __construct(ThesService $service) {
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
                if (!empty($body['id_boissonschaudes'])) {
                    $thes = new Thes($body);
                    echo json_encode($this->service->update($thes));
                } else {
                    $thes = new Thes($body);
                    echo json_encode($this->service->create($thes));
                }
                break;

            case 'PUT':
                $thes = new Thes($body);
                echo json_encode($this->service->update($thes));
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