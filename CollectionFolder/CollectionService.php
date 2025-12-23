<?php
/**
 * CollectionService
 *
 * Gère toutes les opérations liées aux collections de produits du salon de thé.
 * Fournit des méthodes CRUD et utilise des transactions pour la création et la mise à jour.
 */
class CollectionService {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Crée une collection en base avec transaction.
     * @param Collection $collection
     * @return int ID de la collection créée
     * @throws Exception si une erreur survient
     */
    public function create(Collection $collection): int {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO COLLECTION
                (collection_name)
                VALUES (:name)
            ");

            $stmt->execute([
                ':name'  => $collection->getCollectionName()
            ]);

            $collectionId = (int)$this->db->lastInsertId();
            $this->db->commit();

            return $collectionId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Met à jour une collection avec transaction.
     * @param Collection $collection
     * @return bool succès
     * @throws Exception
     */
    public function update(Collection $collection): bool {
        if ($collection->getCollectionId() === 0) {
            throw new InvalidArgumentException("Impossible de mettre à jour une collection sans ID.");
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                UPDATE COLLECTION SET
                    collection_name = :name
                WHERE id_collection= :id
            ");

            $success = $stmt->execute([
                ':name' => $collection->getCollectionName(),
                ':id'        => $collection->getCollectionId(),
            ]);

            $this->db->commit();
            return $success;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Supprime une collection
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM COLLECTION WHERE id_collection = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Récupère une collection par ID
     */
    public function getCollectionById(int $id): ?Collection {
        $stmt = $this->db->prepare("SELECT * FROM COLLECTION WHERE id_collection = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Collection($data) : null;
    }

    /**
     * Récupère une collection par nom
     * @return Collections[]|array
     */
    public function getCollectionByName(string $name): array { 
        $stmt = $this->db->prepare("SELECT * FROM COLLECTION WHERE collection_name = :name");
        $stmt->execute([':name' => $name]);

        $collections = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
            $collections[] = new Article($row);
        }
        return $collections; 
    }

    /**
     * Récupère tous les collections
     */
    public function getAllCollections(): array {
        $stmt = $this->db->query("SELECT * FROM COLLECTION ORDER BY collection_name ASC");
        $collections = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $collections[] = new Collection($row);
        }
        return $collections;
    }
}
?>