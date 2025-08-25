<?php

class Glaces {
    public int $id_glaces;
    public string $name;
    public float $price;

    public function __construct(array $data) {
        $this->id_glaces = $data['id_glaces'] ?? 0;

        if (!isset($data['name'])) {
            throw new InvalidArgumentException("Le nom de la glace est requis.");
        }
        if (!isset($data['price'])) {
            throw new InvalidArgumentException("Le prix de la glace est requis.");
        }

        $this->name = $data['name'];
        $this->price = $data['price'];

         if (!is_float($this->price)) {
          $this->price = (float) $this->price;
         }
    }
}

?>