<?php
declare(strict_types=1);

require_once __DIR__ . '/Collection.php';
require_once __DIR__ . '/CollectionService.php';
require_once __DIR__ . '/../ParentFiles/ParentController.php';

class CollectionController extends ParentController {

    private CollectionService $service;

    public function __construct(PDO $db) {
        $this->service = new CollectionService($db);
    }

    /**
     * GET /collection
     */
    public function list(): void {
        $collections = $this->service->getAllCollections();
        $this->json($this->serializeArray($collections));
    }

    /**
     * GET /collection?name=xxx
     */
    public function listByName(string $name): void {
        try {
            $collections = $this->service->getCollectionByName($name);
            $this->json($this->serializeArray($collections));
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    /**
     * GET /collection/{id}
     */
    public function show(int $id): void {
        $collection = $this->service->getCollectionById($id);

        if (!$collection) {
            $this->error("Collection introuvable.", 404);
            return;
        }

        $this->json($this->serialize($collection));
    }

    /**
     * POST /collection
     * Création d’une collection
     */
    public function create(): void {

        $data = $this->getJsonBody();
        if (!$data) {
            return;
        }

        try {
            $collection = new Collection([
                'id_collection'          => 0,
                'collection_name'       => $data['name'] ?? null,
            ]);

            $id = $this->service->create($collection);

            http_response_code(201);
            $this->json(['message' => "Collection créée.", 'id' => $id]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * PUT /collection/{id}
     */
    public function update(int $id): void {
        $data = $this->getJsonBody();
        if (!$data) {
            return;
        }

        $existing = $this->service->getCollectionById($id);
        if (!$existing) {
            $this->error("Collection introuvable.", 404);
            return;
        }

        try {
            $collection = new Collection([
                'id_collection'          => $id,
                'collection_name'       => $data['name'] ?? $existing->getCollectionName(),
            ]);

            $this->service->update($collection);
            $this->json(['message' => "Collection mise à jour.", 'id' => $id]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * DELETE /collection/{id}
     */
    public function delete(int $id): void {
        $existing = $this->service->getCollectionById($id);

        if (!$existing) {
            $this->error("Collection introuvable.", 404);
            return;
        }

        $this->service->delete($id);
        http_response_code(204);
    }

    /**
     * SERIALIZATION
     */
    private function serialize(Collection $col): array {
        return [
            ':id'          => $col->getCollectionId(),
            ':name'       => $col->getCollectionName(),
        ];
    }

    private function serializeArray(array $collections): array {
        return array_map(fn(Collection $col) => $this->serialize($col), $collections);
    }
}
