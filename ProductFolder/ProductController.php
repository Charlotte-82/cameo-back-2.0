<?php
declare(strict_types=1);

require_once __DIR__ . '/Product.php';
require_once __DIR__ . '/ProductService.php';
require_once __DIR__ . '/../ParentFiles/ControllerParent.php';

class ProductController extends ParentController {

    private ProductService $service;

    public function __construct(PDO $db) {
        $this->service = new ProductService($db);
    }

    /**
     * GET /product
     */
    public function list(): void {
        $products = $this->service->getAllProducts();
        $this->json($this->serializeArray($products));
    }

    /**
     * GET /product?type=xxx
     */
    public function listByType(string $type): void {
        try {
            $products = $this->service->getProductsByType($type);
            $this->json($this->serializeArray($products));
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    /**
     * GET /product/{id}
     */
    public function show(int $id): void {
        $product = $this->service->getProductById($id);

        if (!$product) {
            $this->error("Produit introuvable.", 404);
            return;
        }

        $this->json($this->serialize($product));
    }

    /**
     * POST /product
     * Création d’un produit
     */
    public function create(?array $data): void {

        // $data = $this->getJsonBody();
        // if (!$data) {
        //     return;
        // }

        if (!$data) {
            $data = $_POST;
        }

        if (!$data) {
            $this->error("Requête vide.", 400);
            return;
        }

        $photoName = $this->handleUpload();

        try {
            $product = new Product([
                'id_product'             => 0,
                'product_name'           => $data['name'] ?? null,
                'product_price'          => $data['price'] ?? null,
                'product_photo_filename' => $photoName ?? ($data['photo'] ?? null),
                'product_ingredients'    => $data['ingredients'] ?? null,
                'product_type'           => $data['type'] ?? null,
            ]);

            $id = $this->service->create($product);

            http_response_code(201);
            $this->json(['message' => "Produit créé.", 'id' => $id]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * PUT /product/{id}
     */
    public function update(int $id, array $data): void {
        // $data = $this->getJsonBody();
        // if (!$data) {
        //     return;
        // }

        $existing = $this->service->getProductById($id);
        if (!$existing) {
            $this->error("Produit introuvable.", 404);
            return;
        }

        $photoName = $this->handleUpload() ?? $existing->getProductPhoto();

        try {
            $product = new Product([
                'id_product'             => $id,
                'product_name'           => $data['name'] ?? $existing->getProductName(),
                'product_price'          => $data['price'] ?? $existing->getProductPrice(),
                'product_photo_filename' => $photoName ?? ($data['photo'] ?? null),
                'product_ingredients'    => $data['ingredients'] ?? $existing->getProductIngredients(),
                'product_type'           => $data['type'] ?? $existing->getProductType(),
            ]);

            $this->service->update($product);
            $this->json(['message' => "Produit mis à jour.", 'id' => $id]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * DELETE /product/{id}
     */
    public function delete(int $id): void {
        $existing = $this->service->getProductById($id);

        if (!$existing) {
            $this->error("Produit introuvable.", 404);
            return;
        }

        $this->service->delete($id);
        http_response_code(204);
    }

    /**
     * UPLOAD PHOTO
     */
    private function handleUpload(): ?string {

        if (empty($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $file = $_FILES['photo'];

        $tmp = $file['tmp_name'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            throw new InvalidArgumentException("Format de fichier non autorisé.");
        }

        $newName = uniqid("prod_", true) . "." . $ext;
        $target = __DIR__ . '/../uploads/' . $newName;

        if (!move_uploaded_file($tmp, $target)) {
            throw new RuntimeException("Erreur lors de l’upload du fichier.");
        }

        return $newName;
    }

    /**
     * SERIALIZATION
     */
    private function serialize(Product $p): array {
        return [
            'id'          => $p->getProductId(),
            'name'        => $p->getProductName(),
            'price'       => $p->getProductPrice(),
            'photo'       => $p->getProductPhoto(),
            'ingredients' => $p->getProductIngredients(),
            'type'        => $p->getProductType(),
        ];
    }

    private function serializeArray(array $products): array {
        return array_map(fn(Product $p) => $this->serialize($p), $products);
    }
}
