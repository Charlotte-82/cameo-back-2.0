<?php
declare(strict_types=1);

class ContainService {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Retourne toutes les relations contain.
     */
    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM contain");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne tous les produits d'une collection.
     */
    public function getByCollection(int $collection_id): array {
        $stmt = $this->db->prepare("
            SELECT c.*, p.product_name, p.product_price, p.product_ingredients 
            FROM contain c
            JOIN product p ON c.product_id = p.id_product
            WHERE c.collection_id = :cid
        ");
        $stmt->execute([':cid' => $collection_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne toutes les collections dans lesquelles apparaît un produit.
     */
    public function getByProduct(int $product_id): array {
        $stmt = $this->db->prepare("SELECT * FROM contain WHERE product_id = :pid");
        $stmt->execute([':pid' => $product_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne une relation spécifique.
     */
    public function get(int $product_id, int $collection_id): ?array {
        $stmt = $this->db->prepare("
            SELECT * FROM contain 
            WHERE product_id = :pid AND collection_id = :cid
        ");
        $stmt->execute([
            ':pid' => $product_id,
            ':cid' => $collection_id
        ]);

        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ?: null;
    }

    /**
     * Crée une relation contain.
     */
    public function create(int $product_id, int $collection_id): bool {
        $stmt = $this->db->prepare("
            INSERT INTO contain (product_id, collection_id)
            VALUES (:pid, :cid)
        ");

        return $stmt->execute([
            ':pid' => $product_id,
            ':cid' => $collection_id
        ]);
    }

    /**
     * Supprime une relation contain.
     */
    public function delete(int $product_id, int $collection_id): bool {
        $stmt = $this->db->prepare("
            DELETE FROM contain
            WHERE product_id = :pid AND collection_id = :cid
        ");

        return $stmt->execute([
            ':pid' => $product_id,
            ':cid' => $collection_id
        ]);
    }
}
