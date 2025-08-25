<?php
require_once __DIR__ . '/../models/commentModel.php';

class CommentService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM comment");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM comment WHERE id_comment = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(Comment $comment): bool {
        $stmt = $this->conn->prepare("INSERT INTO comment (content, id_article, id-user) VALUES (?, ?, ?)");
        return $stmt->execute([$comment->content, $comment->id_article, $comment->id_user, ]);
    }

    public function update(Comment $comment): bool {
        $stmt = $this->conn->prepare("UPDATE comment SET content = ?, id_article = ?, id_user = ? WHERE id_comment = ?");
        return $stmt->execute([$comment->content, $comment->id_article, $comment->id_user, $comment->id_comment]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM comment WHERE id_comment = ?");
        return $stmt->execute([$id]);
    }
}

?>