<?php
require_once __DIR__ . '/../services/cakeService.php';

class CakeController {
    private CakeService $service;

    public function __construct(CakeService $service) {
        $this->service = $service;
    }

    public function handleRequest(string $method, array $params = [], array $body = []): void {
    header('Content-Type: application/json');

    try {
        switch ($method) {
            case 'GET':
                if (!empty($params['id'])) {
                    $cake = $this->service->getById((int)$params['id']);
                    if ($cake) {
                        echo json_encode($cake);
                    } else {
                        http_response_code(404);
                        echo json_encode(['error' => 'Gâteau non trouvé']);
                    }
                } else {
                    echo json_encode($this->service->getAll());
                }
                break;
            case 'POST':
                $cake = new Cake($body); 
                if ($this->service->create($cake)) {
                    http_response_code(201); 
                    echo json_encode(['message' => 'Gâteau créé avec succès']);
                } else {
                    http_response_code(500); 
                    echo json_encode(['error' => 'Échec de la création du gâteau']);
                }
                break;
            case 'PUT':
                
                if (empty($body['id_cake'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'ID du gâteau manquant pour la mise à jour']);
                    break;
                }
                $cake = new Cake($body);
                if ($this->service->update($cake)) {
                    http_response_code(200);
                    echo json_encode(['message' => 'Gâteau mis à jour avec succès']);
                } else {
                    http_response_code(500); 
                    echo json_encode(['error' => 'Échec de la mise à jour du gâteau ou gâteau non trouvé']);
                }
                break;
            case 'DELETE':
                if (empty($params['id'])) {
                    http_response_code(400); 
                    echo json_encode(['error' => 'ID du gâteau manquant pour la suppression']);
                    break;
                }
                if ($this->service->delete((int)$params['id'])) {
                    http_response_code(204); 
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Échec de la suppression ou gâteau non trouvé']);
                }
                break;
            default:
                http_response_code(405); 
                echo json_encode(['error' => 'Méthode non autorisée']);
        }
    } catch (InvalidArgumentException $e) {
        http_response_code(400); 
        echo json_encode(['error' => $e->getMessage()]);
    } catch (PDOException $e) {
        
        if ($e->getCode() === '23000' && strpos($e->getMessage(), 'Duplicate entry') !== false) {
            http_response_code(409); 
            echo json_encode(['error' => 'Un gâteau avec ce nom existe déjà.']);
        } else {
            http_response_code(500); 
            echo json_encode(['error' => 'Erreur serveur interne : ' . $e->getMessage()]);
        }
       
    } catch (Exception $e) {
        http_response_code(500); 
        echo json_encode(['error' => 'Une erreur inattendue est survenue : ' . $e->getMessage()]);
    }
}
}

?>