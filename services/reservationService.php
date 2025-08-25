<?php
require_once __DIR__ . '/../models/reservationModel.php';

class ReservationService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
    $sql = "
        SELECT 
        r.id_reservation, 
        r.places_count,
        r.created_at,
        r.guest_firstname,
        r.guest_lastname,
        e.title AS activity_title,
        e.start_date AS activity_date,
        'event' AS type,
        CASE
            WHEN r.user_id = 3 THEN r.guest_firstname
            ELSE u.firstname
        END AS user_firstname,
        CASE
            WHEN r.user_id = 3 THEN r.guest_lastname
            ELSE u.lastname
        END AS user_lastname
    FROM reservation r
    JOIN reservable res ON r.reservable_id = res.id_reservable
    LEFT JOIN user u ON r.user_id = u.id_user
    JOIN event e ON res.related_id = e.id_event
    WHERE res.type = 'event'

    UNION ALL

    SELECT 
        r.id_reservation, 
        r.places_count,
        r.created_at,
        r.guest_firstname,
        r.guest_lastname,
        w.title AS activity_title,
        w.date AS activity_date,
        'workshop' AS type,
        CASE
            WHEN r.user_id = 3 THEN r.guest_firstname
            ELSE u.firstname
        END AS user_firstname,
        CASE
            WHEN r.user_id = 3 THEN r.guest_lastname
            ELSE u.lastname
        END AS user_lastname
    FROM reservation r
    JOIN reservable res ON r.reservable_id = res.id_reservable
    LEFT JOIN user u ON r.user_id = u.id_user
    JOIN workshop w ON res.related_id = w.id_workshop
    WHERE res.type = 'workshop'
    ORDER BY created_at DESC;
    ";
    
    $stmt = $this->conn->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

private function getReservableId(string $type, int $relatedId): ?int {
        $stmt = $this->conn->prepare("SELECT id_reservable FROM reservable WHERE type = ? AND related_id = ?");
        $stmt->execute([$type, $relatedId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['id_reservable'] ?? null;
    }

    public function createReservation(array $data): bool {
        $this->conn->beginTransaction();

        try {
            $userId = $data['user_id'];
            $type = $data['type'];
            $relatedId = $data['related_id'];
            $placesCount = $data['places_count'];

            $guestFirstname = null;
            $guestLastname = null;
            if ($userId === 3) { 
                $guestFirstname = $data['guest_firstname'] ?? null;
                $guestLastname = $data['guest_lastname'] ?? null;
            }

            $reservableId = $this->getReservableId($type, $relatedId);
            if (!$reservableId) {
                $stmt = $this->conn->prepare("INSERT INTO reservable (type, related_id) VALUES (?, ?)");
                $stmt->execute([$type, $relatedId]);
                $reservableId = $this->conn->lastInsertId();
            }

            $table = ($type === 'event') ? 'event' : 'workshop';
            $idColumn = ($type === 'event') ? 'id_event' : 'id_workshop';
            $stmt = $this->conn->prepare("SELECT places FROM {$table} WHERE {$idColumn} = ?");
            $stmt->execute([$relatedId]);
            $activity = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$activity || $activity['places'] < $placesCount) {
                $this->conn->rollBack();
                return false; // Pas assez de places
            }

            // 4. Créer la réservation
            $stmt = $this->conn->prepare("INSERT INTO reservation (reservable_id, user_id, places_count, guest_firstname, guest_lastname) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$reservableId, $userId, $placesCount, $guestFirstname, $guestLastname]);

            // 5. Mettre à jour le nombre de places disponibles
            $stmt = $this->conn->prepare("UPDATE {$table} SET places = places - ? WHERE {$idColumn} = ?");
            $stmt->execute([$placesCount, $relatedId]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log($e->getMessage());
            return false;
        }
    }


    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM reservation WHERE id_reservation = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(Reservation $reservation): bool {
        $stmt = $this->conn->prepare("INSERT INTO reservation (reservable_id, user_id, created_at, places_count) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$reservation->reservable_id, $reservation->id_user, $reservation->created_at, $reservation->places_count]);
    }

    public function update(Reservation $reservation): bool {
        $stmt = $this->conn->prepare("UPDATE reservation SET reservable_id = ?, id_user = ?, created_at = ?, places_count = ? WHERE id_reservation = ?");
        return $stmt->execute([$reservation->reservable_id, $reservation->id_user, $reservation->created_at, $reservation->places_count, $reservation->id_reservation]);
    }

    public function delete(int $id): bool {
        $this->conn->beginTransaction();

        try {
            // 1. Récupérer l'ID de l'activité et le nombre de places de la réservation
            $stmt = $this->conn->prepare("
                SELECT r.places_count, res.type, res.related_id
                FROM reservation r
                JOIN reservable res ON r.reservable_id = res.id_reservable
                WHERE r.id_reservation = ?
            ");
            $stmt->execute([$id]);
            $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$reservation) {
                $this->conn->rollBack();
                return false; // Réservation non trouvée
            }

            // 2. Supprimer la réservation
            $stmt = $this->conn->prepare("DELETE FROM reservation WHERE id_reservation = ?");
            $stmt->execute([$id]);

            // 3. Incrémenter le nombre de places de l'activité
            $table = ($reservation['type'] === 'event') ? 'event' : 'workshop';
            $idColumn = ($reservation['type'] === 'event') ? 'id_event' : 'id_workshop';

            $stmt = $this->conn->prepare("UPDATE {$table} SET places = places + ? WHERE {$idColumn} = ?");
            $stmt->execute([$reservation['places_count'], $reservation['related_id']]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log($e->getMessage());
            return false;
        }
    }

     public function getReservationByUser(int $userId): array {
        $sql = "
            SELECT 
                r.id_reservation, 
                r.places_count,
                r.created_at,
                r.guest_firstname,
                r.guest_lastname,
                e.title AS activity_title,
                e.start_date AS activity_date,
                'event' AS type
            FROM reservation r
            JOIN reservable res ON r.reservable_id = res.id_reservable
            LEFT JOIN event e ON res.related_id = e.id_event
            WHERE res.type = 'event' AND r.user_id = ?

            UNION ALL

            SELECT 
                r.id_reservation, 
                r.places_count,
                r.created_at,
                r.guest_firstname,
                r.guest_lastname,
                w.title AS activity_title,
                w.date AS activity_date,
                'workshop' AS type
            FROM reservation r
            JOIN reservable res ON r.reservable_id = res.id_reservable
            LEFT JOIN workshop w ON res.related_id = w.id_workshop
            WHERE res.type = 'workshop' AND r.user_id = ?
            ORDER BY created_at DESC;
        ";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>