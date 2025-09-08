<?php

require_once __DIR__ . '/../models/fullCakeModel.php';
require_once __DIR__ . '/../services/FullCakeService.php';
require_once __DIR__ . '/../middlewares/uploadHelper.php'; // On garde l'inclusion du fichier de fonctions

class FullCakeController {
    private $fullCakeService;
    private $db;

    public function __construct($db) {
        $this->db = $db;
        $this->fullCakeService = new FullCakeService($db);
    }

    public function handleRequest(string $method, array $params, array $body, array $files): void {
        switch ($method) {
            case 'GET':
                $this->handleGetRequest($params);
                break;
            case 'POST':
                $this->handlePostRequest($params, $body, $files);
                break;
            case 'DELETE':
                $this->handleDeleteRequest($params);
                break;
            default:
                http_response_code(405);
                echo json_encode(['message' => 'Méthode non autorisée.']);
                break;
        }
    }

    private function handleGetRequest(array $params): void {
        if (isset($params['id'])) {
            $fullCake = $this->fullCakeService->getById($params['id']);
            if ($fullCake) {
                http_response_code(200);
                echo json_encode($fullCake);
            } else {
                http_response_code(404);
                echo json_encode(['message' => 'Gâteau non trouvé.']);
            }
        } else {
            $fullCakes = $this->fullCakeService->getAll();
            http_response_code(200);
            echo json_encode($fullCakes);
        }
    }

    private function handlePostRequest(array $params, array $body, array $files): void {
        if (isset($params['id'])) {
            $this->handlePutRequest($params, $body, $files);
            return;
        }
    
        $input = $body;
        $photo_filename = '';
    
        if (isset($files['photo']) && $files['photo']['error'] === UPLOAD_ERR_OK) {
            try {
                // Appel direct de la fonction
                $photo_filename = moveUploadedFile($files['photo']);
            } catch (Exception $e) {
                http_response_code(400);
                echo json_encode(['message' => $e->getMessage()]);
                return;
            }
        }
    
        $input['photo_filename'] = $photo_filename;
        $fullCake = new FullCake($input);
    
        if ($this->fullCakeService->create($fullCake)) {
            http_response_code(201);
            echo json_encode(['message' => 'Gâteau créé avec succès.']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Échec de la création du gâteau.']);
        }
    }

    private function handlePutRequest(array $params, array $body, array $files): void {
        if (!isset($params['id'])) {
            http_response_code(400);
            echo json_encode(['message' => 'L\'ID est requis.']);
            return;
        }
        
        $id = (int)$params['id'];
        $input = $body;
        $input['id'] = $id;
    
        if (isset($files['photo']) && $files['photo']['error'] === UPLOAD_ERR_OK) {
            try {
                // Appel direct de la fonction
                $photo_filename = moveUploadedFile($files['photo']);
                $input['photo_filename'] = $photo_filename;
            } catch (Exception $e) {
                http_response_code(400);
                echo json_encode(['message' => $e->getMessage()]);
                return;
            }
        } else {
            $existingCake = $this->fullCakeService->getById($id);
            if ($existingCake) {
                $input['photo_filename'] = $existingCake['photo_filename'] ?? null;
            }
        }
        
        $fullCake = new FullCake($input);
    
        if ($this->fullCakeService->update($fullCake)) {
            http_response_code(200);
            echo json_encode(['message' => 'Gâteau mis à jour avec succès.']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Échec de la mise à jour du gâteau.']);
        }
    }
    
    private function handleDeleteRequest(array $params): void {
        if (!isset($params['id'])) {
            http_response_code(400);
            echo json_encode(['message' => 'L\'ID est requis.']);
            return;
        }

        $id = (int)$params['id'];

        if ($this->fullCakeService->delete($id)) {
            http_response_code(204);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Échec de la suppression du gâteau.']);
        }
    }
}