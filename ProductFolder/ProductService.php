<?php
/**
 * ProductService
 *
 * Gère toutes les opérations liées aux produits vendus dans le salon de thé.
 * Fournit des méthodes CRUD et utilise des transactions pour la création et la mise à jour.
 */
class ProductService {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Crée un produit en base avec transaction.
     * @param Product $product
     * @return int ID du produit créé
     * @throws Exception si une erreur survient
     */
    public function create(Product $product): int {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO PRODUCT
                (product_name, product_price, product_photo_filename, product_ingredients, product_type)
                VALUES (:name, :price, :photo, :ingredients, :type)
            ");

            $stmt->execute([
                ':name'  => $product->getProductName(),
                ':price'   => $product->getProductPrice(),
                ':photo'       => $product->getProductPhoto(),
                ':ingredients'        => $product->getProductIngredients(),
                ':type' => $product->getProductType(),
            ]);

            $productId = (int)$this->db->lastInsertId();
            $this->db->commit();

            return $productId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Met à jour un produit avec transaction.
     * @param Product $product
     * @return bool succès
     * @throws Exception
     */
    public function update(Product $product): bool {
        if ($product->getProductId() === 0) {
            throw new InvalidArgumentException("Impossible de mettre à jour un produit sans ID.");
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                UPDATE PRODUCT SET
                    product_name = :name,
                    product_price  = :price,
                    product_photo_filename      = :photo,
                    product_ingredients = :ingredients,
                    product_type = :type
                WHERE id_product = :id
            ");

            $success = $stmt->execute([
                ':name' => $product->getProductName(),
                ':price'  => $product->getProductPrice(),
                ':photo'      => $product->getProductPhoto(),
                ':ingredients'       => $product->getProductIngredients(),
                ':type'=> $product->getProductType(),
                ':id'        => $product->getProductId(),
            ]);

            $this->db->commit();
            return $success;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Supprime un produit
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM PRODUCT WHERE id_product = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Récupère un produit par ID
     */
    public function getProductById(int $id): ?Product {
        $stmt = $this->db->prepare("SELECT * FROM PRODUCT WHERE id_product = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Product($data) : null;
    }

    /**
     * Récupère un ou plusieurs produits par type
     * @return Product[]|array
     */
    public function getProductsByType(string $type): array { 
        $stmt = $this->db->prepare("SELECT * FROM PRODUCT WHERE product_type = :type");
        $stmt->execute([':type' => $type]);
        
        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
            $products[] = new Product($row);
        }
        return $products; 
    }

    /**
     * Récupère tous les produits
     */
    public function getAllProducts(): array {
        $stmt = $this->db->query("SELECT * FROM PRODUCT ORDER BY product_type ASC");
        $products = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $products[] = new Product($row);
        }
        return $products;
    }
}
?>
