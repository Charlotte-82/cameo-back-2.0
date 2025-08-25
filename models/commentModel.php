<?php
class Comment {
    public int $id_comment;
    public string $content;
    public int $id_article;
    public int $id_user;

    public function __construct(array $data) {
        $this->id_comment = $data['id_comment'] ?? 0;
        $this->content = $data['content'];
        $this->id_article = $data['id_article'];
        $this->id_user = $data['id_user'];
    }
}

?>