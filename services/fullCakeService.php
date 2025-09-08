<?php
require_once __DIR__ . '/../models/fullCakeModel.php';

class FullCakeService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM full_cakes");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM full_cakes WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(FullCake $fullcake): bool {
        $stmt = $this->conn->prepare("INSERT INTO full_cakes (name, price, photo_filename) VALUES (?, ?, ?)");
        return $stmt->execute([$fullcake->name, $fullcake->price, $fullcake->photo_filename]);
    }

    public function update(FullCake $fullcake): bool {
        $stmt = $this->conn->prepare("UPDATE full_cakes SET name = ?, price = ?, photo_filename = ? WHERE id = ?");
        return $stmt->execute([$fullcake->name, $fullcake->price, $fullcake->photo_filename, $fullcake->id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM full_cakes WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

?>