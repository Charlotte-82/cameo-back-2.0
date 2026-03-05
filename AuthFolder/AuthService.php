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

    public function activateAccount(string $token): ?array {
        $stmt = $this->db->prepare("SELECT * FROM CLIENT WHERE client_verification_token = ?");
        $stmt->execute([$token]);
        $client = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($client) {
            $update = $this->db->prepare("UPDATE CLIENT SET client_is_verified = 1, client_verification_token = NULL WHERE id_client = ?");
            $update->execute([$client['id_client']]);
            return $client;
        }

        return null;
    }

    public function generatePasswordResetToken(string $email): ?string {
        $client = $this->getByEmail($email);
        if (!$client) return null;

        $token = bin2hex(random_bytes(32));
        $stmt = $this->db->prepare("UPDATE CLIENT SET client_verification_token = ? WHERE client_mail = ?");
        $stmt->execute([$token, $email]);

        return $token;
    }

    public function resetPassword(string $token, string $newPassword): bool {
        $stmt = $this->db->prepare("SELECT id_client FROM CLIENT WHERE client_verification_token = ?");
        $stmt->execute([$token]);
        $id = $stmt->fetchColumn();

        if (!$id) return false;

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $update = $this->db->prepare("UPDATE CLIENT SET client_password = ?, client_is_verified = 1, client_verification_token = NULL WHERE id_client = ?");
        return $update->execute([$hashedPassword, $id]);
    }
}