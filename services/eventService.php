<?php
require_once __DIR__ . '/../models/eventModel.php';

class EventService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM event");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM event WHERE id_event = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(Event $event): bool {
        $stmt = $this->conn->prepare("INSERT INTO event (title, contributor, description, start_date, end_date, places, price) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $success = $stmt->execute([
            $event->title,
            $event->contributor,
            $event->description,
            $event->start_date,
            $event->end_date,
            $event->places,
            $event->price,
        ]);

        if ($success) {
            $idEvent = $this->conn->lastInsertId();

        $stmt2 = $this->conn->prepare("
            INSERT INTO reservable (type, related_id) VALUES (?, ?)");
        $stmt2->execute(['event', $idEvent]);
        }

        return $success;
    }

    public function update(Event $event): bool {
        $stmt = $this->conn->prepare("UPDATE event SET title = ?, contributor = ?, description = ?, start_date = ?, end_date = ?, places = ?, price = ? WHERE id_event = ?");
        return $stmt->execute([$event->title, $event->contributor, $event->description, $event->start_date, $event->end_date, $event->places, $event->price, $event->id_event]);
    }

   public function delete(int $id): array {
    $this->conn->beginTransaction();

    try {
        $stmt_get_reservable = $this->conn->prepare("SELECT id_reservable FROM reservable WHERE type = 'event' AND related_id = ?");
        $stmt_get_reservable->execute([$id]);
        $reservable_id = $stmt_get_reservable->fetchColumn();

        if ($reservable_id) {
            $stmt_delete_reservations = $this->conn->prepare("DELETE FROM reservation WHERE reservable_id = ?");
            $stmt_delete_reservations->execute([$reservable_id]);
        }

        $stmt_delete_reservable = $this->conn->prepare("DELETE FROM reservable WHERE type = 'event' AND related_id = ?");
        $stmt_delete_reservable->execute([$id]);
        $deletedReservableCount = $stmt_delete_reservable->rowCount();

        $stmt_delete_event = $this->conn->prepare("DELETE FROM event WHERE id_event = ?");
        $stmt_delete_event->execute([$id]);
        $deletedEventCount = $stmt_delete_event->rowCount();

        $this->conn->commit();

        return [
            'success' => true,
            'deleted_event_count' => $deletedEventCount,
            'deleted_reservable_count' => $deletedReservableCount
        ];

    } catch (PDOException $e) {
        $this->conn->rollBack();
        error_log("Erreur de suppression transactionnelle : " . $e->getMessage());
        return [
            'success' => false,
            'error' => "Erreur de suppression : " . $e->getMessage()
        ];
    }
}

}

?>