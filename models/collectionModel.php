<?php
class Collection {
    public int $id;
    public string $nom;
    

    public function __construct(array $data) {
        $this->id = $data['id'] ?? 0;
        $this->nom = $data['nom'];
    }
}
?>