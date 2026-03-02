<?php
/**
 * ArticleService
 *
 * Gère toutes les opérations liées aux articles écrits dans l'espace blog du site du salon de thé.
 * Fournit des méthodes CRUD et utilise des transactions pour la création et la mise à jour.
 */
class ArticleService {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Crée un article en base avec transaction.
     * @param Article $article
     * @return int ID de l'article créé
     * @throws Exception si une erreur survient
     */
    public function create(Article $article): int {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO ARTICLE
                (article_title, article_content, article_author, article_date, article_image, article_tags)
                VALUES (:title, :content, :author, :date, :image, :tags)
            ");

            $stmt->execute([
                ':title'  => $article->getArticleTitle(),
                ':content'   => $article->getArticleContent(),
                ':author'       => $article->getArticleAuthor(),
                ':date'        => $article->getArticleDate()->format('Y-m-d H:i:s'),
                ':image'       => $article->getArticleImage(),
                ':tags'       => $article->getArticleTags()
            ]);

            $articleId = (int)$this->db->lastInsertId();
            $this->db->commit();

            return $articleId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Met à jour un article avec transaction.
     * @param Article $article
     * @return bool succès
     * @throws Exception
     */
    public function update(Article $article): bool {
        if ($article->getArticleId() === 0) {
            throw new InvalidArgumentException("Impossible de mettre à jour un article sans ID.");
        }

        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                UPDATE ARTICLE SET
                    article_title = :title,
                    article_content  = :content,
                    article_author = :author,
                    article_date = :date,
                    article_image = :image,
                    article_tags = :tags
                WHERE id_article= :id
            ");

            $success = $stmt->execute([
                ':title'    => $article->getArticleTitle(),
                ':content'  => $article->getArticleContent(),
                ':author'   => $article->getArticleAuthor(),
                ':date'     => $article->getArticleDate()->format('Y-m-d H:i:s'),
                ':image'    => $article->getArticleImage(),
                ':tags'     => $article->getArticleTags(),
                ':id'       => $article->getArticleId(),
            ]);

            $this->db->commit();
            return $success;

        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Supprime un article
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM ARTICLE WHERE id_article = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Récupère un article par ID
     */
    public function getArticleById(int $id): ?Article {
        $stmt = $this->db->prepare("SELECT * FROM ARTICLE WHERE id_article = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Article($data) : null;
    }

    /**
     * Récupère un ou plusieurs articles par auteur
     * @return Articles[]|array
     */
    public function getArticleByAuthor(string $author): array { 
        $stmt = $this->db->prepare("SELECT * FROM ARTICLE WHERE article_author = :author");
        $stmt->execute([':author' => $author]);

        $articles = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
            $articles[] = new Article($row);
        }
        return $articles; 
    }

    /**
     * Récupère tous les articles
     */
    public function getAllArticles(): array {
        $stmt = $this->db->query("SELECT * FROM ARTICLE ORDER BY article_date DESC");
        $articles = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $articles[] = new Article($row);
        }
        return $articles;
    }
}
?>