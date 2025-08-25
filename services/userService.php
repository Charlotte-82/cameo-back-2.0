<?php
require_once __DIR__ . '/../models/userModel.php';

class UserService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
    $stmt = $this->conn->query("
        SELECT u.*, c.name AS cake_name
        FROM user u
        LEFT JOIN cake c ON u.id_cake = c.id_cake
    ");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM user WHERE id_user = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(array $data): bool {
        try {
            // Le mot de passe doit être haché AVANT l'insertion
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);

            $stmt = $this->conn->prepare("INSERT INTO user (lastname, firstname, email, tel, newsletter, is_admin, id_cake, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['lastname'],
                $data['firstname'],
                $data['email'],
                $data['tel'],
                $data['newsletter'],
                $data['is_admin'],
                $data['id_cake'],
                $hashedPassword // Utilisation du mot de passe haché
            ]);
            return true;
        } catch (PDOException $e) {
            error_log("Erreur lors de la création de l'utilisateur: " . $e->getMessage());
            return false;
        }
    }

    public function update(int $id, array $data): bool {
        try {
            $sql = "UPDATE user SET lastname=?, firstname=?, email=?, tel=?, newsletter=?, is_admin=?, id_cake=? ";
            $params = [
                $data['lastname'],
                $data['firstname'],
                $data['email'],
                $data['tel'],
                $data['newsletter'],
                $data['is_admin'],
                $data['id_cake']
            ];

            if (!empty($data['password'])) {
                $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
                $sql .= ", password=? ";
                $params[] = $hashedPassword;
            }

            $sql .= " WHERE id_user=?";
            $params[] = $id;

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);

            return true;
        } catch (PDOException $e) {
            error_log("Erreur lors de la mise à jour de l'utilisateur: " . $e->getMessage());
            return false;
        }
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM user WHERE id_user = ?");
        return $stmt->execute([$id]);
    }

    public function getByEmail(string $email): ?array {
    $stmt = $this->conn->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

}

?>