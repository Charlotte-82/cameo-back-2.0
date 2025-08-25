<?php
require_once __DIR__ . '/../models/articleModel.php';

class ArticleService {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(): array {
        $stmt = $this->conn->query("SELECT * FROM article");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM article WHERE id_article = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(Article $article): bool {
        $stmt = $this->conn->prepare("INSERT INTO article (title, date, author, content) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$article->title, $article->date, $article->author, $article->content]);
    }

    public function update(Article $article): bool {
        $stmt = $this->conn->prepare("UPDATE article SET title = ?, date = ?, author = ?, content = ? WHERE id_article = ?");
        return $stmt->execute([$article->title, $article->date, $article->author, $article->content, $article->id_article]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM article WHERE id_article = ?");
        return $stmt->execute([$id]);
    }
}

?>