<?php
declare(strict_types=1);

require_once __DIR__ . '/Client.php';
require_once __DIR__ . '/ClientService.php';
require_once __DIR__ . '/../ParentFiles/ControllerParent.php';

class ClientController extends ParentController {

    private ClientService $service;

    public function __construct(PDO $db) {
        $mailService = new MailService();
        $this->service = new ClientService($db, $mailService);
    }

    /**
     * GET /client
     */
    public function list(): void {
        $clients = $this->service->getAllclients();
        $this->json($this->serializeArray($clients));
    }

    /**
     * GET /client?mail=xxx
     */
    public function showByMail(string $mail): void {

        $client = $this->service->getClientByMail($mail);
        
        if (!$client) {
            $this->error("Utilisateur introuvable.", 404);
            return;
        }

        $this->json($this->serialize($client));
    }

    /**
     * GET /client/{id}
     */
    public function show(int $id): void {
        $client = $this->service->getClientById($id);

        if (!$client) {
            $this->error("Utilisateur introuvable.", 404);
            return;
        }

        $this->json($this->serialize($client));
    }

    /**
     * POST /client
     * Création d’un client
     */
    public function create(): void {

        $data = $this->getJsonBody();
        if (!$data) {
            return;
        }

        try {
            $client = new Client([
                'id_client'        => 0,
                'client_firstname' => $data['firstname'] ?? null,
                'client_lastname'  => $data['lastname'] ?? null,
                'client_mail'      => $data['mail'],
                'client_telephone' => $data['tel'] ?? null,
                'client_newsletter_agreement'  => $data['newsletter'] ?? null,
                'product_id'       => $data['product_id'] ?? null,
                'client_password'  => $data['password'] ?? null
            ]);

            $id = $this->service->create($client);

             try {
            $this->service->handleCreationClientEmails(
                $id,
                $data
            );
        } catch (Exception $e) {
            error_log("Erreur envoi email de création d'utilisateur: " . $e->getMessage());
        }

            http_response_code(201);
            $this->json(['message' => "Utilisateur créé.", 'id' => $id]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * PUT /client/{id}
     */

public function update(int $id, array $body): void {
    header('Content-Type: application/json');
    
    try {
        // Récupérer le client existant
        $client = $this->service->getById($id);
        
        if (!$client) {
            http_response_code(404);
            echo json_encode(['error' => 'Client non trouvé']);
            return;
        }
        
        // Préparer les données à mettre à jour
        $updateData = [
            'client_firstname' => $body['client_firstname'] ?? $client['client_firstname'],
            'client_lastname' => $body['client_lastname'] ?? $client['client_lastname'],
            'client_mail' => $body['client_mail'] ?? $client['client_mail'],
            'client_telephone' => $body['client_telephone'] ?? $client['client_telephone'],
            'client_newsletter_agreement' => isset($body['client_newsletter_agreement']) 
                ? (int)$body['client_newsletter_agreement'] 
                : $client['client_newsletter_agreement'],
            'product_id' => isset($body['product_id']) ? $body['product_id'] : $client['product_id'],
        ];
        
        // Hacher le mot de passe UNIQUEMENT s'il est fourni et non vide
        if (!empty($body['client_password'])) {
            $updateData['client_password'] = password_hash($body['client_password'], PASSWORD_DEFAULT);
        }
        
        $updated = $this->service->update($id, $updateData);
        
        if ($updated) {
            // Récupérer les données mises à jour
            $updatedClient = $this->service->getById($id);
            unset($updatedClient['client_password']);
            
            http_response_code(200);
            echo json_encode([
                'message' => 'Client mis à jour avec succès',
                'client' => $updatedClient
            ]);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Échec de la mise à jour']);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
}

    // public function update(int $id): void {
    //     $data = $this->getJsonBody();
    //     if (!$data) {
    //         return;
    //     }

    //     $existing = $this->service->getClientById($id);
    //     if (!$existing) {
    //         $this->error("Utilisateur introuvable.", 404);
    //         return;
    //     }

    //     try {
    //         $client = new Client([
    //             'id_client'          => $id,
    //             'client_firstname'   => $data['firstname'] ?? $existing->getFirstname(),
    //             'client_lastname'    => $data['lastname'] ?? $existing->getLastname(),
    //             'client_mail'        => $data['mail'] ?? $existing->getMail(),
    //             'client_telephone'   => $data['tel'] ?? $existing->getTel(),
    //             'client_newsletter_agreement' => $data['newsletter'] ?? $existing->getNewsletter(),
    //             'product_id'         => $data['product_id'] ?? $existing->getFavoriteProductId(),
    //             'client_password'    => $data['password'] ?? $existing->getPassword(),
    //         ]);

    //         $this->service->update($client);
    //         $this->json(['message' => "Utilisateur mis à jour.", 'id' => $id]);

    //     } catch (InvalidArgumentException $e) {
    //         $this->error($e->getMessage(), 400);
    //     } catch (Exception $e) {
    //         $this->error($e->getMessage(), 500);
    //     }
    // }

    /**
     * DELETE /client/{id}
     */
    public function delete(int $id): void {
        $existing = $this->service->getClientById($id);

        if (!$existing) {
            $this->error("Utilisateur introuvable.", 404);
            return;
        }

        $this->service->delete($id);
        http_response_code(204);
    }

    /**
     * SERIALIZATION
     */
    private function serialize(Client $cl): array {
        return [
            'id'          => $cl->getClientId(),
            'firstname'        => $cl->getFirstname(),
            'lastname'       => $cl->getLastname(),
            'mail'       => $cl->getMail(),
            'tel' => $cl->getTel(),
            'newsletter'        => $cl->getNewsletter(),
            'product_id'  => $cl->getFavoriteProductId(),
            'password'   => $cl->getPassword(),
        ];
    }

    private function serializeArray(array $clients): array {
        return array_map(fn(Client $cl) => $this->serialize($cl), $clients);
    }
}
