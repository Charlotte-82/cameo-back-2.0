<?php
require_once __DIR__ . '/../models/Wpastry.php';

class WpastryService {
    private $db;

    public function __construct($db) { 
        $this->db = $db; 
    }

    public function create(Wpastry $wpastry) {
        $stmt = $this->db->prepare("INSERT INTO wpastry (name, price, film_title, film_director, film_release_date) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$wpastry->name, $wpastry->price, $wpastry->film_title, $wpastry->film_director, $wpastry->film_release_date]);
        return ['id' => $this->db->lastInsertId()];
    }

    public function update(Wpastry $wpastry) {
        $stmt = $this->db->prepare("UPDATE wpastry SET name = ?, price = ?, film_title = ?, film_director = ?, film_release_date = ? WHERE id_pastry = ?");
        $stmt->execute([$wpastry->name, $wpastry->price, $wpastry->film_title, $wpastry->film_director, $wpastry->film_release_date, $wpastry->id_pastry]);
        return ['updated' => $stmt->rowCount()];
    }

    public function delete(int $id) {
        $stmt = $this->db->prepare("DELETE FROM wpastry WHERE id_pastry = ?");
        $stmt->execute([$id]);
        return ['deleted' => $stmt->rowCount()];
    }

    public function getById(int $id) {
        $stmt = $this->db->prepare("SELECT * FROM wpastry WHERE id_pastry = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM wpastry");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMostRecent() {
    $stmt = $this->db->query("SELECT * FROM wpastry ORDER BY created_at DESC LIMIT 1");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}
?>
