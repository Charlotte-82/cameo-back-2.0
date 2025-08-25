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

        // Créer une entrée dans 'reservable'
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
    // Démarre une transaction pour garantir l'intégrité des données
    $this->conn->beginTransaction();

    try {
        // Étape 1 : Supprimer les réservations liées
        // On récupère d'abord l'ID de la table 'reservable' pour cet événement
        $stmt_get_reservable = $this->conn->prepare("SELECT id_reservable FROM reservable WHERE type = 'workshop' AND related_id = ?");
        $stmt_get_reservable->execute([$id]);
        $reservable_id = $stmt_get_reservable->fetchColumn();

        // Si une entrée 'reservable' existe, on supprime les réservations
        if ($reservable_id) {
            $stmt_delete_reservations = $this->conn->prepare("DELETE FROM reservation WHERE reservable_id = ?");
            $stmt_delete_reservations->execute([$reservable_id]);
        }

        // Étape 2 : Supprimer l'entrée de la table 'reservable'
        $stmt_delete_reservable = $this->conn->prepare("DELETE FROM reservable WHERE type = 'workshop' AND related_id = ?");
        $stmt_delete_reservable->execute([$id]);
        $deletedReservableCount = $stmt_delete_reservable->rowCount();

        // Étape 3 : Supprimer l'événement lui-même
        $stmt_delete_workshop = $this->conn->prepare("DELETE FROM workshop WHERE id_workshop = ?");
        $stmt_delete_workshop->execute([$id]);
        $deletedWorkshopCount = $stmt_delete_workshop->rowCount();

        // Si tout s'est bien passé, on valide la transaction
        $this->conn->commit();

        return [
            'success' => true,
            'deleted_workshop_count' => $deletedWorkshopCount,
            'deleted_reservable_count' => $deletedReservableCount
        ];

    } catch (PDOException $e) {
        // En cas d'erreur, on annule la transaction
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