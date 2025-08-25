<?php
require_once __DIR__ . '/../models/glacesModel.php';

class GlacesService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM glaces");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM glaces WHERE id_glaces = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(Glaces $glaces): bool {
        $stmt = $this->conn->prepare("INSERT INTO glaces (name, price) VALUES (?, ?)");
        return $stmt->execute([$glaces->name, $glaces->price]);
    }

    public function update(Glaces $glaces): bool {
        $stmt = $this->conn->prepare("UPDATE glaces SET name = ?, price = ? WHERE id_glaces = ?");
        return $stmt->execute([$glaces->name, $glaces->price, $glaces->id_glaces]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM glaces WHERE id_glaces = ?");
        return $stmt->execute([$id]);
    }
}

?>