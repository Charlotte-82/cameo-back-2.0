<?php
/**
 * Classe Comment.
 * Représente les commentaires que peuvent laisser les clients (= ont un compte utilisateurs sur le site) sous les articles du blog.
 * Gère les données liées aux commentaires.
 * Manipule les données provenant de la table COMMENT de la base de données.
 */

class Comment {
    private int $id;
    private string $content;
    private DateTime $date;
    /** @var int Identifiant du client qui écrit le commentaire (clé étrangère) */
    private int $client_id;
    /** @var int Identifiant de l'article commenté par le client (clé étrangère) */
    private int $article_id;

/**
 * Constructeur du modèle Comment.
 * @throws InvalidArgumentException si les champs obligatoires sont manquants.
 */

    public function __construct(array $data) {
        $this->id = $data['id_comment'] ?? 0;

        $this->setContent($data['comment_content'] ?? null);
        $this->setDate($data['comment_date'] ?? null);
        $this->setAuthor($data['client_id'] ?? null);
        $this->setArticle($data['article_id'] ?? null);
    }

/**
 * Setters pour les arguments 'non null'.
 * @throws InvalidArgumentException si vide ou invalide.
 */

    public function setContent(?string $content): void {
        if (!$content) throw new InvalidArgumentException("Le commentaire ne peut pas être vide.");
        $this->content = $content;
    }

    public function setDate(?string $date): void {
        if ($date === null) {
            throw new InvalidArgumentException("La date d'écriture est requise.");
        }

        try {
            $this->date = new DateTime($date);
        } catch (Exception $e) {
            throw new InvalidArgumentException("Format DATETIME invalide : " . $date);
        }
    }

    public function setAuthor(?int $client_id): void {
        if (!$client_id) throw new InvalidArgumentException("L'auteur du commentaire doit être indiqué.");
        $this->client_id = $client_id;
    }

    public function setArticle(?int $article_id): void {
        if (!$article_id) throw new InvalidArgumentException("L'identifiant de l'article est requis.");
        $this->article_id = $article_id;
    }

/**
 * Getters que le service puisse faire des comparaisons.
 */

    public function getCommentId(): int {
        return $this->id;
    }

    public function getCommentContent(): string {
        return $this->content;
    }

    public function getCommentDate(): DateTime {
        return $this->date;
    }

    public function getCommentAuthor(): int {
        return $this->client_id;
    }

    public function getCommentArticle(): ?int {
        return $this->article_id;
    }

}

?>