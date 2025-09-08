<?php
require_once __DIR__ . '/../models/teaModel.php';

class ThesService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM thes_infusions");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM thes_infusions WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    } 

    public function create(Thes $thes): bool {
        $stmt = $this->conn->prepare("INSERT INTO thes_infusions (name, price, categorie, ingredients) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$thes->nom, $thes->prix, $thes->categorie, $thes->ingredients]);
    }

    public function update(Thes $thes): bool {
        $stmt = $this->conn->prepare("UPDATE thes_infusions SET name = ?, price = ?, categorie = ?, ingredients = ? WHERE id = ?");
        return $stmt->execute([$thes->nom, $thes->prix, $thes->categorie, $thes->ingredients, $thes->id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM thes_infusions WHERE id = ?");
        return $stmt->execute([$id]);
    }
}

?>