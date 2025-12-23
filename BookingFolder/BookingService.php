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
     * Crée une réservation en base avec transaction.
     * @param Booking $booking
     * @return getBookingId ID composite de la réservation créée
     * @throws Exception si une erreur survient
     */
    public function create(Booking $booking): array {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO BOOKING
                (client_id, activity_id, created_at, updated_at)
                VALUES (:client, :activity, :created, :updated)
            ");

            $stmt->execute([
                ':client'    => $booking->getBookingClient(),
                ':activity'  => $booking->getBookingActivity(),
                ':created'   => $booking->getCreatedAt()->format('Y-m-d H:i:s'),
                ':updated'   => $booking->getUpdatedAt()->format('Y-m-d H:i:s'),
            ]);

            $this->db->commit();

            return $booking->getBookingId();

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Met à jour une réservation avec transaction.
     * @param Booking $booking
     * @return bool succès
     * @throws Exception
     */
    public function update(Booking $booking): bool {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                UPDATE BOOKING SET
                    created_at = :created,
                    updated_at = :updated
                WHERE client_id = :client AND activity_id = :activity
            ");

            $success = $stmt->execute([
                ':created'   => $booking->getCreatedAt()->format('Y-m-d H:i:s'),
                ':updated'   => $booking->getUpdatedAt()->format('Y-m-d H:i:s'),
                ':client'    => $booking->getBookingClient(),
                ':activity'  => $booking->getBookingActivity(),
            ]);

            $this->db->commit();
            return $success;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Supprime une réservation à partir de la clé composite
     */
    public function delete(int $client, int $activity): bool {
        $stmt = $this->db->prepare("
            DELETE FROM BOOKING
            WHERE client_id = :client AND activity_id = :activity
        ");

        return $stmt->execute([
        ':client'   => $client,
        ':activity' => $activity,
        ]);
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