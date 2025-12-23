<?php
/**
 * CommentService
 *
 * Gère toutes les opérations liées aux commentaires faits sur les articles du blog.
 * Fournit des méthodes CRUD et utilise des transactions pour la création et la mise à jour.
 */
class CommentService {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Crée un commentaire en base avec transaction.
     * @param Comment $comment
     * @return int ID du commentaire créé
     * @throws Exception si une erreur survient
     */
    public function create(Comment $comment): int {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO COMMENT
                (comment_content, comment_date, client_id, article_id)
                VALUES (:content, :date, :client, :article)
            ");

            $stmt->execute([
                ':content'  => $comment->getCommentContent(),
                ':date'     => $comment->getCommentDate(),
                ':client'   => $comment->getCommentAuthor(),
                ':article'  => $comment->getCommentArticle(),
            ]);

            $commentId = (int)$this->db->lastInsertId();
            $this->db->commit();

            return $commentId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Met à jour un commentaire avec transaction.
     * @param Comment $comment
     * @return bool succès
     * @throws Exception
     */
    public function update(Comment $comment): bool {
        if ($comment->getCommentId() === 0) {
            throw new InvalidArgumentException("Impossible de mettre à jour un commentaire sans ID.");
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                UPDATE COMMENT SET
                    comment_content = :content,
                    comment_date  = :date,
                    client_id = :client,
                    article_id = :article
                WHERE id_comment = :id
            ");

            $success = $stmt->execute([
                ':content' => $comment->getCommentContent(),
                ':date'    => $comment->getCommentDate(),
                ':client'  => $comment->getCommentAuthor(),
                ':article'     => $comment->getCommentArticle(),
                ':id'      => $comment->getcommentId(),
            ]);

            $this->db->commit();
            return $success;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Supprime un commentaire
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM COMMENT WHERE id_comment = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Récupère un commentaire par ID
     */
    public function getCommentById(int $id): ?Comment {
        $stmt = $this->db->prepare("SELECT * FROM COMMENT WHERE id_comment = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Comment($data) : null;
    }

    /**
     * Récupère un ou plusieurs commentaires par auteur
     * @return Comments[]|array
     */
    public function getCommentByAuthor(int $author): array { 
        $stmt = $this->db->prepare("SELECT * FROM COMMENT WHERE client_id = :client");
        $stmt->execute([':client' => $author]);

        $comments = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
            $comments[] = new Comment($row);
        }
        return $comments; 
    }

    /**
     * Récupère un ou plusieurs commentaires par article
     * @return Comments[]|array
     */
    public function getCommentByArticle(int $article): array { 
        $stmt = $this->db->prepare("SELECT * FROM COMMENT WHERE article_id = :article");
        $stmt->execute([':client' => $article]);

        $comments = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
            $comments[] = new Comment($row);
        }
        return $comments; 
    }

    /**
     * Récupère tous les commentaires
     */
    public function getAllComments(): array {
        $stmt = $this->db->query("SELECT * FROM COMMENT ORDER BY comment_date DESC");
        $comments = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $comments[] = new Comment($row);
        }
        return $comments;
    }
}
?>