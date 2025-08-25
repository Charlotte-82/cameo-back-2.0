<?php
require_once __DIR__ . '/../models/cakeModel.php';

class CakeService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM cake");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM cake WHERE id_cake = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(Cake $cake): bool {
        $stmt = $this->conn->prepare("INSERT INTO cake (name, price) VALUES (?, ?)");
        return $stmt->execute([$cake->name, $cake->price]);
    }

    public function update(Cake $cake): bool {
        $stmt = $this->conn->prepare("UPDATE cake SET name = ?, price = ? WHERE id_cake = ?");
        return $stmt->execute([$cake->name, $cake->price, $cake->id_cake]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM cake WHERE id_cake = ?");
        return $stmt->execute([$id]);
    }
}

?>