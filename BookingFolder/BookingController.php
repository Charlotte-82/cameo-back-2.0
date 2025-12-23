<?php
declare(strict_types=1);

require_once __DIR__ . '/Booking.php';
require_once __DIR__ . '/BookingService.php';
require_once __DIR__ . '/../ParentFiles/ControllerParent.php';

class BookingController extends ParentController {

    private BookingService $service;

    public function __construct(PDO $db) {
        $this->service = new BookingService($db);
    }

    /**
     * GET /booking
     */
    public function list(): void {
        $bookings = $this->service->getAllBookings();
        $this->json($this->serializeArray($bookings));
    }

    /**
     * GET /booking?client=xxx
     */
    public function listByClient(int $client): void {
        try {
            $bookings = $this->service->getBookingByClient($client);
            $this->json($this->serializeArray($bookings));
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        }
    }

     /**
     * GET /booking?activity=xxx
     */
    public function listByActivity(int $activity): void {
        try {
            $bookings = $this->service->getBookingByActivity($activity);
            $this->json($this->serializeArray($bookings));
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    /**
     * GET /booking/{client}/{activity}
     */
    public function show(int $client, int $activity): void {
        $booking = $this->service->getBookingByIds($client, $activity);

        if (!$booking) {
            $this->error("Réservation introuvable.", 404);
            return;
        }

        $this->json($this->serialize($booking));
    }

    /**
     * POST /booking
     * Création d’une réservation
     */
    public function create(): void {

        $data = $this->getJsonBody();
        if (!$data) {
            return;
        }

        try {
            $booking = new Booking([
                'client_id'       => $data['client'] ?? null,
                'activity_id'       => $data['activity'] ?? null,
                'created_at'         => $data['created'] ?? null,
                'updated_at'      => $data['updated'] ?? null,
            ]);

            $id = $this->service->create($booking);

            http_response_code(201);
            $this->json(['message' => "Réservation créée."]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * PUT /booking/{client}/{activity}
     */
    public function update(int $client, int $activity): void {
        $data = $this->getJsonBody();
        if (!$data) {
            return;
        }

        $existing = $this->service->getBookingByIds($client, $activity);
        if (!$existing) {
            $this->error("Réservation introuvable.", 404);
            return;
        }

        try {
            $booking = new Booking([
                'client_id'       => $data['client'] ?? $existing->getBookingClient(),
                'activity_id'        => $data['activity'] ?? $existing->getBookingActivity(),
                'created_at'       => $data['created'] ?? $existing->getCreatedAt(),
                'updated_at'         => $data['updated'] ?? $existing->getUpdatedAt(),
            ]);

            $this->service->update($booking);
            $this->json(['message' => "Activité mise à jour."]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * DELETE /booking/{iclient}/{activity}
     */
    public function delete(int $client, int $activity): void {
        $existing = $this->service->getBookingByIds($client, $activity);

        if (!$existing) {
            $this->error("Réservation introuvable.", 404);
            return;
        }

        $this->service->delete($client, $activity);
        http_response_code(204);
    }

    /**
     * SERIALIZATION
     */
    private function serialize(Booking $b): array {
        return [
            ':client'          => $b->getBookingClient(),
            ':activity'       => $b->getBookingActivity(),
            ':created'        => $b->getCreatedAt(),
            ':updated'       => $b->getUpdatedAt(),           
        ];
    }

    private function serializeArray(array $bookings): array {
        return array_map(fn(Booking $b) => $this->serialize($b), $bookings);
    }
}
