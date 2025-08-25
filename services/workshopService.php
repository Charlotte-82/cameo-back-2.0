<?php
require_once __DIR__ . '/../models/workshopModel.php';

class WorkshopService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM workshop");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM workshop WHERE id_workshop = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(Workshop $workshop): bool {
        $stmt = $this->conn->prepare("INSERT INTO workshop (title, contributor, date, duration, places, description, price) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $success = $stmt->execute([
            $workshop->title,
            $workshop->contributor,
            $workshop->date,
            $workshop->duration,
            $workshop->places,
            $workshop->description,
            $workshop->price,
        ]);

        if ($success) {
            $idWorkshop = $this->conn->lastInsertId();

        $stmt2 = $this->conn->prepare("
            INSERT INTO reservable (type, related_id) VALUES (?, ?)");
        $stmt2->execute(['workshop', $idWorkshop]);
        }

        return $success;
    }


    public function update(Workshop $workshop): bool {
        $stmt = $this->conn->prepare("UPDATE workshop SET title = ?, contributor = ?, date = ?, duration = ?, places = ?, description = ?, price = ? WHERE id_workshop = ?");
        return $stmt->execute([$workshop->title, $workshop->contributor, $workshop->date, $workshop->duration, $workshop->places, $workshop->description, $workshop->price, $workshop->id_workshop]);
    }

    public function delete(int $id): array {
    $this->conn->beginTransaction();

    try {
        $stmt_get_reservable = $this->conn->prepare("SELECT id_reservable FROM reservable WHERE type = 'workshop' AND related_id = ?");
        $stmt_get_reservable->execute([$id]);
        $reservable_id = $stmt_get_reservable->fetchColumn();

        if ($reservable_id) {
            $stmt_delete_reservations = $this->conn->prepare("DELETE FROM reservation WHERE reservable_id = ?");
            $stmt_delete_reservations->execute([$reservable_id]);
        }

        $stmt_delete_reservable = $this->conn->prepare("DELETE FROM reservable WHERE type = 'workshop' AND related_id = ?");
        $stmt_delete_reservable->execute([$id]);
        $deletedReservableCount = $stmt_delete_reservable->rowCount();

        $stmt_delete_workshop = $this->conn->prepare("DELETE FROM workshop WHERE id_workshop = ?");
        $stmt_delete_workshop->execute([$id]);
        $deletedWorkshopCount = $stmt_delete_workshop->rowCount();

        $this->conn->commit();

        return [
            'success' => true,
            'deleted_workshop_count' => $deletedWorkshopCount,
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