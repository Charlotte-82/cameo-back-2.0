<?php

/**
 * Classe Article.
 * Représente les articles écrits dans le blog du site.
 * Gère les données liées à ces artciles.
 * Manipule les données provenant de la table ARTICLE de la base de données.
 */

class Article {
    private int $id;
    private string $title;
    private string $content;
    private string $author;
    private DateTime $date;
    private string $image;
    private ?string $tags;

/**
 * Constructeur du modèle Article.
 */

    public function __construct(array $data) {
        $this->id = $data['id_article'] ?? 0;
        $this->setTitle($data['article_title'] ?? null);
        $this->setContent($data['article_content'] ?? null);
        $this->setAuthor($data['article_author'] ?? null);
        $this->setDate($data['article_date'] ?? null);
        $this->setImage($data['article_image'] ?? null);
        $this->setTags($data['article_tags'] ?? null);
    }

/**
 * Setters pour les arguments 'non null'.
 * @throws InvalidArgumentException si vide ou invalide.
 */
    public function setTitle(?string $title): void {
        if (!$title) throw new InvalidArgumentException("Le titre de l'article est requis.");
        $this->title = $title;
    }

    public function setContent(?string $content): void {
        if (!$content) throw new InvalidArgumentException("Le contenu de l'article ne peut pas être vide.");
        $this->content = $content;
    }

    public function setAuthor(?string $author): void {
        if (!$author) throw new InvalidArgumentException("L'auteur de l'article est requis.");
        $this->author = $author;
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

    public function setImage(?string $image): void {
        if (!$image) throw new InvalidArgumentException("L'image de couverture de l'article est requise.");
        $this->image = $image;
    }

    public function setTags(?string $tags): void {
        $this->tags = $tags;
    }

/**
 * Getters que le service puisse faire des comparaisons.
 */

    public function getArticleId(): int {
        return $this->id;
    }

    public function getArticleTitle(): string {
         return $this->title;
    }

    public function getArticleContent(): string {
         return $this->content;
    }

    public function getArticleAuthor(): string {
         return $this->author;
    }

    public function getArticleDate(): DateTime {
        return $this->date;
    }

    public function getArticleImage(): string {
         return $this->image;
    }

    public function getArticleTags(): string {
         return $this->tags;
    }
}

?>