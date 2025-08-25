<?php
require_once __DIR__ . '/../models/Media.php';
require_once __DIR__ . '/../services/MediaService.php';

class MediaController {
    private MediaService $service;

    public function __construct(MediaService $service) {
        $this->service = $service;
    }

    public function handleRequest(string $method, array $params = [], array $body = [], array $files = []): void {
        header('Content-Type: application/json');

        switch ($method) {
            // case 'GET':
            //     if (!empty($params['id'])) {
            //         $media = $this->service->getById((int)$params['id']);
            //         echo json_encode($media ?? ['error' => 'Media non trouvé']);
            //     } else {
            //         echo json_encode($this->service->getAll());
            //     }
            //     break;

            case 'GET':
    if (!empty($params['latest'])) {
        $latestMedia = $this->service->getMostRecent();
        echo json_encode($latestMedia ?? ['error' => 'Aucun média trouvé']);
        return;
    }

    if (!empty($params['id'])) {
        $media = $this->service->getById((int)$params['id']);
        echo json_encode($media ?? ['error' => 'Media non trouvé']);
        return;
    }

    echo json_encode($this->service->getAll());
    break;


            case 'POST':
                $media = new Media([
                    'youtube_url' => $_POST['youtube_url'] ?? null,
                    'type' => $_POST['type'] ?? 'image'
                ]);
                $result = $this->service->create($media, $files);
                echo json_encode($result);
                break;

            case 'DELETE':
                if (empty($params['id'])) {
                http_response_code(400);
                echo json_encode(['error' => 'ID manquant']);
                break;
                }
                
                $result = $this->service->delete((int)$params['id']);
                if ($result['deleted'] > 0) {
                    http_response_code(204); 
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Fichier non trouvé']);
                }
                break;

            default:
                http_response_code(405);
                echo json_encode(['error' => 'Méthode non autorisée']);
                break;
        }
    }
}
?>