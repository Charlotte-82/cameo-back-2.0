<?php
declare(strict_types=1);

require_once __DIR__ . '/Weekly.php';
require_once __DIR__ . '/WeeklyService.php';
require_once __DIR__ . '/../ParentFiles/ControllerParent.php';

class WeeklyController extends ParentController {
    private WeeklyService $service;

    public function __construct(PDO $db) {
        $this->service = new WeeklyService($db);
    }

    /**
     * POST /weekly
     */
    public function update(): void {
        $data = $this->getJsonBody();

        if (!$data) {
            $this->error("Données manquantes.", 400);
            return;
        }

        try {
            $weekly = new Weekly($data);
            
            $this->service->saveWeeklyPastry($weekly);
            
            $this->json(['message' => "Pâtisserie de la semaine mise à jour avec succès."]);
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error("Erreur serveur lors de la mise à jour.", 500);
        }
    }

    /**
     * GET /weekly
     */
    public function show(): void {
        $weekly = $this->service->getWeeklyPastry();
        if (!$weekly) {
            $this->error("Aucune donnée disponible.", 404);
            return;
        }
        $this->json($this->serialize($weekly));
    }

    /**
     * SERIALIZATION
     */
    private function serialize(Weekly $w): array {
        return [
            'id'        => $w->getWeeklyId(),
            'name'      => $w->getWeeklyName(),
            'price'     => $w->getWeeklyPrice(),
            'filmtitle' => $w->getWeeklyFilmTitle(),
            'filmreal'  => $w->getWeeklyFilmReal(),
            'filmdate'  => $w->getWeeklyFilmDate(),
        ];
    }
}
