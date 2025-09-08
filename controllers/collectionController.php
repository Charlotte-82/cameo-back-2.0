<?php
require_once __DIR__ . '/../services/collectionService.php';

class CollectionController {
    private CollectionService $collectionService;

    public function __construct(CollectionService $collectionService) {
        $this->collectionService = $collectionService;
    }

    public function getCollectionById(int $id) {
        $data = $this->collectionService->getCollectionAndItsProducts($id);

        if (empty($data)) {
            http_response_code(404);
            echo json_encode(['message' => 'Collection non trouvée.']);
            return;
        }

        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($data);
    }

public function getCollectionByName(string $collectionName) {
    $collection = $this->collectionService->getCollectionByNom($collectionName);
    if ($collection) {
        http_response_code(200);
        echo json_encode($collection);
    } else {
        http_response_code(404);
        echo json_encode(["error" => "Collection not found"]);
    }
}

    public function createCollection() {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['nom']) || !isset($input['produits'])) {
            http_response_code(400); 
            echo json_encode(['message' => 'Données de requête invalides.']);
            return;
        }
        
        $nom = $input['nom'];
        $produits = $input['produits'];

        if ($this->collectionService->createCollection($nom, $produits)) {
            http_response_code(201); 
            echo json_encode(['message' => 'Collection créée avec succès.']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Erreur lors de la création de la collection.']);
        }
    }

    public function updateCollection(int $id) {
        $input = json_decode(file_get_contents('php://input'), true);

        if (!isset($input['produits'])) {
            http_response_code(400);
            echo json_encode(['message' => 'Données de requête invalides.']);
            return;
        }
        
        $produits = $input['produits'];

        if ($this->collectionService->updateCollection($id, $produits)) {
            http_response_code(200);
            echo json_encode(['message' => 'Collection mise à jour avec succès.']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Erreur lors de la mise à jour de la collection.']);
        }
    }

    public function deleteCollection(int $id) {
        if ($this->collectionService->deleteCollection($id)) {
            http_response_code(200);
            echo json_encode(['message' => 'Collection supprimée avec succès.']);
        } else {
            http_response_code(500);
            echo json_encode(['message' => 'Erreur lors de la suppression de la collection.']);
        }
    }

    public function getAllCollections() {
    $data = $this->collectionService->getAllCollections();
    http_response_code(200);
    echo json_encode($data);
}
}
?>