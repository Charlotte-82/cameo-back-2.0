<?php
declare(strict_types=1);

require_once __DIR__ . '/Activity.php';
require_once __DIR__ . '/ActivityService.php';
require_once __DIR__ . '/../ParentFiles/ControllerParent.php';

class ActivityController extends ParentController {

    private ActivityService $service;

    public function __construct(PDO $db) {
        $this->service = new ActivityService($db);
    }

    /**
     * GET /activity
     */
    public function list(): void {
        $activities = $this->service->getAllWithRemainingPlaces();
        $this->json($this->serializeArray($activities));
    }

    /**
     * GET /activity?type=xxx
     */
    public function listByType(string $type): void {
        try {
            $activities = $this->service->getActivitiesByType($type);
            $this->json($this->serializeArray($activities));
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    /**
     * GET /activity/{id}
     */
    public function show(int $id): void {
        $activity = $this->service->getActivityById($id);

        if (!$activity) {
            $this->error("Activité introuvable.", 404);
            return;
        }

        $this->json($this->serialize($activity));
    }

    /**
     * POST /activity
     * Création d’une activité
     */
    public function create(): void {

        $data = $this->getJsonBody();
        if (!$data) {
            return;
        }

        try {
            $activity = new Activity([
                'id_activity'          => 0,
                'activity_title'       => $data['title'] ?? null,
                'activity_start'       => $data['start'] ?? null,
                'activity_end'         => $data['end'] ?? null,
                'activity_places'      => $data['places'] ?? null,
                'activity_price'       => $data['price'] ?? null,
                'activity_description' => $data['description'] ?? null,
                'activity_contributor' => $data['contributor'] ?? null,
                'activity_featured'    => $data['featured'] ?? null,
            ]);

            $id = $this->service->create($activity);

            http_response_code(201);
            $this->json(['message' => "Activité créée.", 'id' => $id]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * PUT /activity/{id}
     */
    public function update(int $id): void {
        $data = $this->getJsonBody();
        if (!$data) {
            return;
        }

        $existing = $this->service->getActivityById($id);
        if (!$existing) {
            $this->error("Activité introuvable.", 404);
            return;
        }

        try {
            $activity = new Activity([
                'id_activity'          => $id,
                'activity_title'       => $data['title'] ?? $existing->getActivityTitle(),
                'activity_type'        => $data['type'] ?? $existing->getActivityType(),
                'activity_start'       => $data['start'] ?? $existing->getActivityStart(),
                'activity_end'         => $data['end'] ?? $existing->getActivityEnd(),
                'activity_places'      => $data['places'] ?? $existing->getActivityPlaces(),
                'activity_price'       => $data['price'] ?? $existing->getActivityPrice(),
                'activity_description' => $data['description'] ?? $existing->getActivityDescription(),
                'activity_contributor' => $data['contributor'] ?? $existing->getActivityContributor(),
                'activity_featured'    => $data['featured'] ?? $existing->getActivityFeatured(),
            ]);

            $this->service->update($activity);
            $this->json(['message' => "Activité mise à jour.", 'id' => $id]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    public function makeFeatured(int $id): void {
        $success = $this->service->updateFeaturedStatus($id);

        if ($success) {
            $this->json(['message' => "Page d'accueil mise à jour."]);
        } else {
            $this->error("Erreur lors de la mise à jour", 500);
        }
    }

    /**
     * DELETE /activity/{id}
     */
    public function delete(int $id): void {
        $existing = $this->service->getActivityById($id);

        if (!$existing) {
            $this->error("Activité introuvable.", 404);
            return;
        }

        $this->service->delete($id);
        http_response_code(204);
    }

    /**
     * SERIALIZATION
     */
    private function serialize(Activity $a): array {
        return [
            ':id'          => $a->getActivityId(),
            ':title'       => $a->getActivityTitle(),
            ':type'        => $a->getActivityType(),
            ':start'       => $a->getActivityStart(),
            ':end'         => $a->getActivityEnd(),
            ':places'      => $a->getActivityPlaces(),
            ':price'       => $a->getActivityPrice(),
            ':description' => $a->getActivityDescription(),
            ':contributor' => $a->getActivityContributor(),
            ':featured'    => $a->getActivityFeatured(),
            'remaining_places' => $a->getRemainingPlaces()   
        ];
    }

    private function serializeArray(array $activities): array {
        return array_map(fn(Activity $a) => $this->serialize($a), $activities);
    }
}
