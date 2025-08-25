<?php
require_once __DIR__ . '/../models/Wpastry.php';

class WpastryController {
    private $service;

    public function __construct($service) {
        $this->service = $service;
    }

    private function arrayToWpastry(array $data): Wpastry {
        $wpastry = new Wpastry();
        if (isset($data['id_pastry'])) $wpastry->id_pastry = $data['id_pastry'];
        if (isset($data['name'])) $wpastry->name = $data['name'];
        if (isset($data['price'])) $wpastry->price = $data['price'];
        if (isset($data['film_title'])) $wpastry->film_title = $data['film_title'];
        if (isset($data['film_director'])) $wpastry->film_director = $data['film_director'];
        if (isset($data['film_release_date'])) $wpastry->film_release_date = $data['film_release_date'];
        return $wpastry;
    }

    public function handleRequest(string $method, array $params = [], array $body = []): void {
        header('Content-Type: application/json');

        switch ($method) {
            case 'GET':
                if (isset($params['latest'])) {
                    $this->getMostRecent();
                    return;
                }

                if (!empty($params['id'])) {
                    $item = $this->service->getById((int)$params['id']);
                    if ($item) {
                        echo json_encode($item);
                    
                    } else {
                        http_response_code(404);
                        echo json_encode(['error' => 'Introuvable']);
                    }
                } else {
                    echo json_encode($this->service->getAll());
                }
                break;

            case 'POST':
                $wpastry = $this->arrayToWpastry($body);
                if (empty($wpastry->name) || empty($wpastry->price) || empty($wpastry->film_title) || empty($wpastry->film_director) || empty($wpastry->film_release_date)) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Champs manquants']);
                    break;
                }
                $res = $this->service->create($wpastry);
                http_response_code(201);
                echo json_encode($res);
                break;

            case 'PUT':
            case 'PATCH':
                if (empty($body['id_pastry'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'ID manquant pour mise à jour']);
                    break;
                }
                $wpastry = $this->arrayToWpastry($body);
                $res = $this->service->update($wpastry);
                echo json_encode($res);
                break;

            case 'DELETE':
                if (empty($params['id'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'ID manquant pour suppression']);
                    break;
                }
                $res = $this->service->delete((int)$params['id']);
                echo json_encode($res);
                break;

            default:
                http_response_code(405);
                echo json_encode(['error' => 'Méthode non autorisée']);
                break;
        }
    }

    public function getMostRecent() {
    echo json_encode($this->service->getMostRecent());
}

}
?>
