<?php
require_once __DIR__ . '/../services/reservationService.php';

class ReservationController {
    private ReservationService $service;

    public function __construct(ReservationService $service) {
        $this->service = $service;
    }

    public function handleRequest(string $method, array $params = [], array $body = []): void {
        header('Content-Type: application/json');

        switch ($method) {
            case 'GET':
                if (!empty($params['user_id'])) {
                    $userId = (int)$params['user_id'];
                    $data = $this->service->getReservationByUser($userId);
                    
                    if (empty($data)) {
                        http_response_code(200);
                        echo json_encode([]); 
                    } else {
                        http_response_code(200);
                        echo json_encode($data);
                    }
                } 
                else if (!empty($params['id'])) {
                    $data = $this->service->getById((int)$params['id']);
                    echo json_encode($data ? $data : (object)[]);
                } else {
                    $data = $this->service->getAll();
                    echo json_encode($data ? $data : []);
                }
                break;

           case 'POST':
                error_log("Données reçues: " . json_encode($body));
                $response = ['success' => false];
                $userId = null;
                if (isset($body['user_id']) && !empty($body['user_id'])) {
                    $userId = (int)$body['user_id'];
                } else {
                    $userId = 3; 
                }

                list($type, $relatedId) = explode('-', $body['activity_id']);
                $placesCount = (int)$body['places_count'];

                $reservationData = [
                    'user_id' => $userId,
                    'type' => $type,
                    'related_id' => $relatedId,
                    'places_count' => $placesCount,
                    'guest_firstname' => $body['guest_firstname'] ?? null, 
                    'guest_lastname' => $body['guest_lastname'] ?? null
                ];

                if ($this->service->createReservation($reservationData)) {
                    $response['success'] = true;
                    $response['message'] = "Réservation créée avec succès.";
                } else {
                    $response['error'] = "Impossible de créer la réservation. Places insuffisantes ou erreur interne.";
                }
                echo json_encode($response);
                break;

            case 'PUT':
                $reservation = new Reservation($body);
                echo json_encode($this->service->update($reservation));
                break;
           

    case 'DELETE':
    // L'ID est maintenant dans $params, grâce au routeur
    if (!empty($params['id'])) {
        $id = (int) $params['id'];
        $success = $this->service->delete($id);

        if ($success) {
            http_response_code(200);
            echo json_encode(['message' => "Réservation {$id} supprimée avec succès."]);
        } else {
            http_response_code(400);
            echo json_encode(['error' => "Impossible de supprimer la réservation {$id}."]);
        }
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'ID manquant pour la suppression.']);
    }
    break;

            default:
                http_response_code(405);
                echo json_encode(['error' => 'Method Not Allowed']);
        }
    }
}

?>