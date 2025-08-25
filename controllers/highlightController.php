<?php
require_once __DIR__ . '/../services/HighlightService.php';

class HighlightController {
    private HighlightService $service;

    public function __construct(HighlightService $service) {
        $this->service = $service;
    }

    public function getUpcomingItems(): void {
        header('Content-Type: application/json');
        try {
            $items = $this->service->getUpcomingItems();
            if (empty($items)) {
                echo json_encode(['message' => 'Aucun item trouvé']);
            } else {
                echo json_encode($items);
            }
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la récupération des activités à venir']);
        }
    }

    public function getFeaturedItem(): void {
        header('Content-Type: application/json');
        try {
            $featured = $this->service->getFeaturedItem();
            echo json_encode($featured);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la récupération de l’élément mis en avant']);
        }
    }

    public function updateFeaturedItemWithPhoto(array $post, array $files): void {
        header('Content-Type: application/json');
        try {
            if (!isset($post['type'], $post['related_id'])) {
                http_response_code(400);
                echo json_encode(['error' => 'Paramètres manquants']);
                return;
            }

            // Gérer l'upload du fichier si présent
            $photoFilename = null;
            if (isset($files['photo'])) {
                $photoFilename = $this->service->saveFile($files['photo']);
                if (!$photoFilename) {
                    http_response_code(500);
                    echo json_encode(['error' => 'Échec de l\'upload de la photo']);
                    return;
                }
            }

            // Mettre à jour le highlight
            $this->service->updateFeaturedItem($post['type'], (int)$post['related_id'], $photoFilename);
            
            // Si la mise à jour est réussie, retourner la photo utilisée
            echo json_encode(['success' => true, 'photo_filename' => $photoFilename]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur lors de la mise à jour de l’élément mis en avant : ' . $e->getMessage()]);
        }
    }

    public function createHighlight(array $post, array $files): void {
        header('Content-Type: application/json');
        $result = $this->service->create($post, $files);
        echo json_encode($result);
    }
}
