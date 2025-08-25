<?php
class Article {
    public int $id_article;
    public string $title;
    public string $date;
    public string $author;
    public string $content;

    public function __construct(array $data) {
        $this->id_article = $data['id_article'] ?? 0;
        $this->title = $data['title'];
        $this->date = $data['date'];
        $this->author = $data['author'];
        $this->content = $data['content'];
    }
}
?>