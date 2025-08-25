<?php
require_once __DIR__ . '/../services/eventService.php';

class EventController {
    private EventService $service;

    public function __construct(EventService $service) {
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
                $event = new Event($body);
                echo json_encode($this->service->create($event));
                break;
            case 'PUT':
                $data = json_decode(file_get_contents("php://input"), true);
                $event = new Event($data);
                $success = $this->service->update($event);
                if ($success) {
                    echo json_encode(["message" => "Événement mis à jour"]);
                } else {
                    http_response_code(500);
                    echo json_encode(["error" => "Échec de la mise à jour"]);
                }
                break;

            case 'DELETE':
                if (empty($params['id'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'ID manquant']);
                    return;
                }

                $id = (int)$params['id'];
                $result = $this->service->delete($id);

                if (is_array($result) && isset($result['deleted_event_count']) && $result['deleted_event_count'] > 0) {
                    http_response_code(204);
                    return;
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Événement non trouvé']);
                    return;
                }
                break;

            default:
                http_response_code(405);
                echo json_encode(['error' => 'Method Not Allowed']);
        }
    }
}

?>