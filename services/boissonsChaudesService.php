<?php
require_once __DIR__ . '/../models/boissonsChaudesModel.php';

class BoissonsChaudesService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM boissons_chaudes");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM boissons_chaudes WHERE id_boissonschaudes = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    } 

    public function create(BoissonsChaudes $boissonschaudes): bool {
        $stmt = $this->conn->prepare("INSERT INTO boissons_chaudes (name, price) VALUES (?, ?)");
        return $stmt->execute([$boissonschaudes->name, $boissonschaudes->price]);
    }

    public function update(BoissonsChaudes $boissonschaudes): bool {
        $stmt = $this->conn->prepare("UPDATE boissons_chaudes SET name = ?, price = ? WHERE id_boissonschaudes = ?");
        return $stmt->execute([$boissonschaudes->name, $boissonschaudes->price, $boissonschaudes->id_boissonschaudes]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM boissons_chaudes WHERE id_boissonschaudes = ?");
        return $stmt->execute([$id]);
    }
}

?>