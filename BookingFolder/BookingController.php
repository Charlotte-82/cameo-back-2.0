<?php
declare(strict_types=1);

require_once __DIR__ . '/Booking.php';
require_once __DIR__ . '/BookingService.php';
require_once __DIR__ . '/../ParentFiles/ControllerParent.php';

class BookingController extends ParentController {

    private BookingService $service;

    public function __construct(PDO $db) {
        $mailService = new MailService();
        $this->service = new BookingService($db, $mailService);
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
    if (!$data) return;

    try {
        $booking = new Booking([
            'client_id'       => $data['client_id'] ?? null,
            'activity_id'     => $data['activity_id'] ?? null,
            'places_reserved' => $data['places_reserved'] ?? null, 
            'created_at'      => $data['created_at'] ?? null,
            'updated_at'      => $data['updated_at'] ?? null,
        ]);

        $id = $this->service->create($booking);

        try {
            $this->service->handleBookingEmails(
                $data['client_id'],
                $data
            );
        } catch (Exception $e) {
            error_log("Erreur envoi email de réservation: " . $e->getMessage());
        }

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
                'client_id'       => $client, 
                'activity_id'     => $activity,
                'places_reserved' => $data['places_reserved'] ?? $existing->getPlaces(),
                'created_at'      => $existing->getCreatedAt()->format('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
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
     * DELETE /booking/{client}/{activity}
     */
    public function delete(int $client, int $activity): void {
        $existing = $this->service->getBookingByIds($client, $activity);

        if (!$existing) {
            $this->error("Réservation introuvable.", 404);
            return;
        }

         $data = [
            'client_id' => $client,
            'activity_id' => $activity,
            'places_reserved' => $existing->getPlaces()
        ];

        $this->service->delete($client, $activity);
        try {
            $this->service->handleDeleteBookingEmails($client, $data);
        } catch (Exception $e) {
            error_log("Erreur envoi email d'annulation: " . $e->getMessage());
        }
        http_response_code(204);
    }

    /**
     * SERIALIZATION
     */
   private function serialize(Booking $b): array {
    $updatedAt = $b->getUpdatedAt();
    
    return [
        'client'   => $b->getBookingClient(),
        'activity' => $b->getBookingActivity(),
        'places'   => $b->getPlaces(),
        'created'  => $b->getCreatedAt()->format('c'),
        'updated'  => $updatedAt ? $updatedAt->format('c') : null,
    ];
}


    private function serializeArray(array $bookings): array {
        return array_map(fn(Booking $b) => $this->serialize($b), $bookings);
    }
}
