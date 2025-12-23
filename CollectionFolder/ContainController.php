<?php
declare(strict_types=1);

require_once __DIR__ . '/../ParentFiles/ControllerParent.php';
require_once __DIR__ . '/ContainService.php';

class ContainController extends ParentController {

    private ContainService $service;

    public function __construct(PDO $db) {
        $this->service = new ContainService($db);
    }

    /**
     * GET /contain
     */
    public function list(): void {
        $data = $this->service->getAll();
        $this->json($data);
    }

    /**
     * GET /contain?collection=ID
     */
    public function listByCollection(int $collection): void {
        $data = $this->service->getByCollection($collection);
        $this->json($data);
    }

    /**
     * GET /contain?product=ID
     */
    public function listByProduct(int $product): void {
        $data = $this->service->getByProduct($product);
        $this->json($data);
    }

    /**
     * GET /contain/{product}/{collection}
     */
    public function show(int $product, int $collection): void {
        $record = $this->service->get($product, $collection);

        if (!$record) {
            $this->error("Aucune relation trouvée.", 404);
            return;
        }

        $this->json($record);
    }

    /**
     * POST /contain
     */
    public function create(): void {
        $data = $this->getJsonBody();
        if (!$data) return;

        $product    = $data['product'] ?? null;
        $collection = $data['collection'] ?? null;

        if (!$product || !$collection) {
            $this->error("product et collection sont obligatoires.", 400);
            return;
        }

        $this->service->create((int)$product, (int)$collection);
        http_response_code(201);
        $this->json(['message' => 'Relation ajoutée.']);
    }

    /**
     * DELETE /contain/{product}/{collection}
     */
    public function delete(int $product, int $collection): void {
        $record = $this->service->get($product, $collection);

        if (!$record) {
            $this->error("Relation introuvable.", 404);
            return;
        }

        $this->service->delete($product, $collection);
        http_response_code(204);
    }
}
