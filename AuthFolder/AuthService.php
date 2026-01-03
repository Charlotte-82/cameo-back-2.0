<?php
require_once __DIR__ . '/../config/database.php';

class AuthService {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    public function getByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM CLIENT WHERE client_mail = ?");
        $stmt->execute([$email]);
        $client = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$client) {
            return null;
        }

        $client['product_name'] = null;

        if (!empty($client['product_id'])) {
            $stmtProduct = $this->db->prepare("SELECT product_name FROM PRODUCT WHERE id_product = ?");
            $stmtProduct->execute([$client['product_id']]);
            $client['product_name'] = $stmtProduct->fetchColumn() ?: null;
        }

        return $client;
    }
}