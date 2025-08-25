<?php
require_once __DIR__ . '/../services/commentService.php';

class CommentController {
    private CommentService $service;

    public function __construct(CommentService $service) {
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
                $comment = new Comment($body);
                echo json_encode($this->service->create($comment));
                break;
            case 'PUT':
                $comment = new Comment($body);
                echo json_encode($this->service->update($comment));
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