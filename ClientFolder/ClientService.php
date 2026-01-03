<?php
/**
 * ClientService
 *
 * Gère toutes les opérations liées aux clients du salon de thé.
 * Fournit des méthodes CRUD et utilise des transactions pour la création et la mise à jour.
 */
class ClientService {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Crée un client en base avec transaction.
     * @param Client $client
     * @return int ID du client créé
     * @throws Exception si une erreur survient
     */
    public function create(Client $client): int {
        try {
            $this->db->beginTransaction();

            // Vérifie si l'email existe déjà
            if ($this->getClientByMail($client->getMail())) {
                throw new InvalidArgumentException("Un client avec cet email existe déjà.");
            }

            $stmt = $this->db->prepare("
                INSERT INTO CLIENT
                (client_firstname, client_lastname, client_mail, client_telephone, client_newsletter_agreement, product_id, client_password)
                VALUES (:firstname, :lastname, :mail, :tel, :newsletter, :product_id, :password)
            ");

            $stmt->execute([
                ':firstname'  => $client->getFirstname(),
                ':lastname'   => $client->getLastname(),
                ':mail'       => $client->getMail(),
                ':tel'        => $client->getTel(),
                ':newsletter' => $client->getNewsletter(),
                ':product_id' => $client->getFavoriteProductId(),
                ':password'   => password_hash($client->getPassword(), PASSWORD_DEFAULT),
            ]);

            $clientId = (int)$this->db->lastInsertId();
            $this->db->commit();

            return $clientId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Met à jour un client avec transaction.
     * @param Client $client
     * @return bool succès
     * @throws Exception
     */

public function update(int $id, array $data): bool {
    $fields = [];
    $values = [];
    
    foreach ($data as $key => $value) {
        $fields[] = "$key = ?";
        $values[] = $value;
    }
    
    $values[] = $id;
    
    $sql = "UPDATE CLIENT SET " . implode(', ', $fields) . " WHERE id_client = ?";
    $stmt = $this->db->prepare($sql);
    
    return $stmt->execute($values);
}

public function getById(int $id): ?array {
    $stmt = $this->db->prepare("SELECT * FROM CLIENT WHERE id_client = ?");
    $stmt->execute([$id]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$client) {
        return null;
    }
    
    // Récupérer le nom du produit si existe
    $client['product_name'] = null;
    if (!empty($client['product_id'])) {
        $stmtProduct = $this->db->prepare("SELECT product_name FROM PRODUCT WHERE id_product = ?");
        $stmtProduct->execute([$client['product_id']]);
        $client['product_name'] = $stmtProduct->fetchColumn() ?: null;
    }
    
    return $client;
}

    // public function update(Client $client): bool {
    //     if ($client->getClientId() === 0) {
    //         throw new InvalidArgumentException("Impossible de mettre à jour un client sans ID.");
    //     }

    //     try {
    //         $this->db->beginTransaction();

    //         $stmt = $this->db->prepare("
    //             UPDATE CLIENT SET
    //                 client_firstname = :firstname,
    //                 client_lastname  = :lastname,
    //                 client_mail      = :mail,
    //                 client_telephone = :tel,
    //                 client_newsletter_agreement = :newsletter,
    //                 product_id       = :product_id,
    //                 client_password  = :password
    //             WHERE id_client = :id
    //         ");

    //         $success = $stmt->execute([
    //             ':firstname' => $client->getFirstname(),
    //             ':lastname'  => $client->getLastname(),
    //             ':mail'      => $client->getMail(),
    //             ':tel'       => $client->getTel(),
    //             ':newsletter'=> $client->getNewsletter(),
    //             ':product_id'=> $client->getFavoriteProductId(),
    //             ':password'  => password_hash($client->getPassword(), PASSWORD_DEFAULT),
    //             ':id'        => $client->getClientId(),
    //         ]);

    //         $this->db->commit();
    //         return $success;

    //     } catch (Exception $e) {
    //         $this->db->rollBack();
    //         throw $e;
    //     }
    // }

    /**
     * Supprime un client
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM CLIENT WHERE id_client = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Récupère un client par ID
     */
    public function getClientById(int $id): ?Client {
        $stmt = $this->db->prepare("SELECT * FROM CLIENT WHERE id_client = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Client($data) : null;
    }

    /**
     * Récupère un client par email
     */
    public function getClientByMail(string $mail): ?Client {
        $stmt = $this->db->prepare("SELECT * FROM CLIENT WHERE client_mail = :mail");
        $stmt->execute([':mail' => $mail]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Client($data) : null;
    }

    /**
     * Récupère tous les clients
     */
    public function getAllClients(): array {
        $stmt = $this->db->query("SELECT * FROM CLIENT ORDER BY client_lastname ASC");
        $clients = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $clients[] = new Client($row);
        }
        return $clients;
    }
}
?>
