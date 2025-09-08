<?php

class Thes {
    public int $id;
    public string $nom;
    public float $prix;
    public string $categorie;
    public string $ingredients;

    public function __construct(array $data) {
        $this->id = $data['id'] ?? 0;

        if (!isset($data['name'])) {
            throw new InvalidArgumentException("Le nom de la boisson est requis.");
        }
        if (!isset($data['price'])) {
            throw new InvalidArgumentException("Le prix de la boisson est requis.");
        }
        if (!isset($data['categorie'])) {
            throw new InvalidArgumentException("Le catégorie est requise.");
        }
        if (!isset($data['ingredients'])) {
            throw new InvalidArgumentException("Les ingrédients sont requis.");
        }

        $this->nom = $data['name'];
        $this->prix = $data['price'];
        $this->categorie = $data['categorie'];
        $this->ingredients = $data['ingredients'];

         if (!is_float($this->prix)) {
          $this->prix = (float) $this->prix;
         }
    }
}

?>