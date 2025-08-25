<?php
require_once __DIR__ . '/../models/boissonsFroidesModel.php';

class BoissonsFroidesService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM boissons_froides");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM boissons_froides WHERE id_boissonsfroides = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(BoissonsFroides $boissonsfroides): bool {
        $stmt = $this->conn->prepare("INSERT INTO boissons_froides (name, price) VALUES (?, ?)");
        return $stmt->execute([$boissonsfroides->name, $boissonsfroides->price]);
    }

    public function update(BoissonsFroides $boissonsfroides): bool {
        $stmt = $this->conn->prepare("UPDATE boissons_froides SET name = ?, price = ? WHERE id_boissonsfroides = ?");
        return $stmt->execute([$boissonsfroides->name, $boissonsfroides->price, $boissonsfroides->id_boissonsfroides]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM boissons_froides WHERE id_boissonsfroides = ?");
        return $stmt->execute([$id]);
    }
}

?>