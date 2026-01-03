<?php
/**
 * BookingService
 *
 * Gère toutes les opérations liées aux réservations faites sur le site.
 * Fournit des méthodes CRUD et utilise des transactions pour la création et la mise à jour.
 */
class BookingService {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Crée une réservation en base avec transaction avec gestion du nombre de places.
     * @param Booking $booking
     * @return getBookingId ID composite de la réservation créée
     * @throws Exception si une erreur survient
     */
   public function create(Booking $booking): array
{
    try {
        $this->db->beginTransaction();

        $stmt = $this->db->prepare("
            SELECT activity_places
            FROM ACTIVITY
            WHERE id_activity = :activity
        ");
        $stmt->execute([':activity' => $booking->getBookingActivity()]);
        $capacity = $stmt->fetchColumn();

        if ($capacity === false) {
            throw new Exception("Activité introuvable.");
        }

        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(places_reserved), 0)
            FROM BOOKING
            WHERE activity_id = :activity
        ");
        $stmt->execute([':activity' => $booking->getBookingActivity()]);
        $reserved = (int) $stmt->fetchColumn();

        $remaining = max(0, $capacity - $reserved);

        if ($booking->getPlaces() > $remaining) {
            throw new Exception("Plus assez de places disponibles.");
        }

        $stmt = $this->db->prepare("
            INSERT INTO BOOKING
            (client_id, activity_id, places_reserved, created_at, updated_at)
            VALUES (:client, :activity, :places, :created, :updated)
        ");

        $stmt->execute([
            ':client'   => $booking->getBookingClient(),
            ':activity' => $booking->getBookingActivity(),
            ':places'   => $booking->getPlaces(),
            ':created'  => $booking->getCreatedAt()->format('Y-m-d H:i:s'),
            ':updated'  => $booking->getUpdatedAt()->format('Y-m-d H:i:s'),
        ]);

        $this->db->commit();
        return $booking->getBookingId();

    } catch (Exception $e) {
        $this->db->rollBack();
        throw $e;
    }
}

    /**
     * Met à jour une réservation avec transaction avec gestion du nombre de places.
     * @param Booking $booking
     * @return bool succès
     * @throws Exception
     */
    public function update(Booking $booking): bool {

    try {
        $this->db->beginTransaction();

        $stmt = $this->db->prepare("
            SELECT places_reserved 
            FROM BOOKING
            WHERE client_id = :client AND activity_id = :activity
            FOR UPDATE
        ");
        $stmt->execute([
            ':client'   => $booking->getBookingClient(),
            ':activity' => $booking->getBookingActivity()
        ]);

        $old = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$old) {
            throw new Exception("Réservation introuvable.");
        }

        $oldPlaces = (int) $old['places_reserved'];
        $newPlaces = $booking->getPlaces();

        $diff = $newPlaces - $oldPlaces;

        $stmt = $this->db->prepare("
            SELECT activity_places
            FROM ACTIVITY
            WHERE id_activity = :activity
            FOR UPDATE
        ");
        $stmt->execute([':activity' => $booking->getBookingActivity()]);
        $activity = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$activity) {
            throw new Exception("Activité introuvable.");
        }

        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(places_reserved), 0)
            FROM BOOKING
            WHERE activity_id = :activity
            AND NOT (client_id = :client)
        ");
        $stmt->execute([
            ':activity' => $booking->getBookingActivity(),
            ':client'   => $booking->getBookingClient()
        ]);

        $reserved = (int) $stmt->fetchColumn();

        $remaining = $activity['activity_places'] - $reserved;

        if ($newPlaces > $remaining) {
            throw new Exception("Nombre de places insuffisant.");
        }


        $stmt = $this->db->prepare("
            UPDATE BOOKING SET
                places_reserved = :places,
                updated_at = :updated
            WHERE client_id = :client AND activity_id = :activity
        ");

        $success = $stmt->execute([
            ':places'   => $newPlaces,
            ':updated'  => $booking->getUpdatedAt()->format('Y-m-d H:i:s'),
            ':client'   => $booking->getBookingClient(),
            ':activity' => $booking->getBookingActivity()
        ]);

        $this->db->commit();
        return $success;

    } catch (Exception $e) {
        $this->db->rollBack();
        throw $e;
    }
}


    /**
     * Supprime une réservation à partir de la clé composite avec gestion du nombre de places.
     */
    public function delete(int $client, int $activity): bool {

    try {
        $this->db->beginTransaction();
        $stmt = $this->db->prepare("
            SELECT places_reserved 
            FROM BOOKING 
            WHERE client_id = :client AND activity_id = :activity
        ");
        $stmt->execute([':client' => $client, ':activity' => $activity]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            throw new Exception("Réservation introuvable.");
        }

        $stmt = $this->db->prepare("
            DELETE FROM BOOKING 
            WHERE client_id = :client AND activity_id = :activity
        ");
        $success = $stmt->execute([
            ':client'   => $client,
            ':activity' => $activity
        ]);

        $this->db->commit();
        return $success;

    } catch (Exception $e) {
        $this->db->rollBack();
        throw $e;
    }
}


    /**
    * Récupère une réservation par ID composite
    */
    public function getBookingByIds(int $client, int $activity): ?Booking {
        $stmt = $this->db->prepare("
            SELECT *
            FROM booking
            WHERE client_id = :client
            AND activity_id = :activity
        ");

        $stmt->execute([
            ':client'   => $client,
            ':activity' => $activity
        ]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ? new Booking($data) : null;
    }


    /**
     * Récupère les réservations d'une activité
     * @return Bookings[]|array
     */
    public function getBookingByActivity(int $activity): array { 
        $stmt = $this->db->prepare("SELECT * FROM BOOKING WHERE activity_id = :activity");
        $stmt->execute([':activity' => $activity]);

        $bookings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
            $bookings[] = new Booking($row);
        }
        return $bookings; 
    }

    /**
     * Récupère les réservations d'un client
     * @return Bookings[]|array
     */
    public function getBookingByClient(int $client): array { 
        $stmt = $this->db->prepare("SELECT * FROM BOOKING WHERE client_id = :client");
        $stmt->execute([':client' => $client]);

        $bookings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
            $bookings[] = new Booking($row);
        }
        return $bookings; 
    }

    /**
     * Récupère toutes les réservations
     */
    public function getAllBookings(): array {
        $stmt = $this->db->query("SELECT * FROM BOOKING ORDER BY activity_id ASC");
        $bookings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $bookings[] = new Booking($row);
        }
        return $bookings;
    }
}
?>