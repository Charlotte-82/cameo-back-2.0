<?php
require_once __DIR__ . '/../config/database.php';

class AuthService {
    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

   public function getByEmail(string $email): ?array {
    $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        return null;
    }

    $user['cake_name'] = null;

    if (!empty($user['cake_id']) && !empty($user['cake_type'])) {
        if ($user['cake_type'] === 'full') {
           
            $stmtCake = $this->db->prepare("SELECT name FROM full_cakes WHERE id = ?"); 
        } else {
            $stmtCake = $this->db->prepare("SELECT name FROM cake WHERE id_cake = ?");
        }

        $stmtCake->execute([$user['cake_id']]);
        $user['cake_name'] = $stmtCake->fetchColumn() ?: null;
    }

    return $user;
}

}
