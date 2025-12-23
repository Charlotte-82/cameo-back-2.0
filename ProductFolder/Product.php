<?php
/**
 * Classe Product.
 * Représente les produits vendus dans le salon de thé.
 * Gère les données liées aux produits comestibles.
 * Manipule les données provenant de la table PRODUCT de la base de données.
 */

class Product {
    private int $id;
    private string $name;
    private float $price;
    private ?string $photo;
    private ?string $ingredients;
    private string $type;

/**
 * Constructeur du modèle Product.
 */

    public function __construct(array $data) {
        $this->id = $data['id_product'] ?? 0;
        $this->setName($data['product_name'] ?? null);
        $this->setPrice($data['product_price'] ?? null);
        $this->photo = $data['product_photo_filename'] ?? null;
        $this->ingredients = $data['product_ingredients'] ?? null;
        $this->setType($data['product_type'] ?? null);
    }

/**
 * Setters pour les arguments 'non null' + vérification des types de produits.
 * @throws InvalidArgumentException si vide ou invalide.
 */
    public function setName(?string $name): void {
        if (!$name) throw new InvalidArgumentException("Le nom du produit est requis.");
        $this->name = $name;
    }

    public function setPrice(?string $price): void { 
        if (!$price) {
            throw new InvalidArgumentException("Le prix du produit est requis.");
        }
        
        if (!is_numeric($price)) { 
            throw new InvalidArgumentException("Le prix doit être un nombre valide.");
        }
        $this->price = (float)$price;
    }

    public function setType(?string $type): void {
        if (!$type) {
            throw new InvalidArgumentException("Le type du produit est requis.");
        }
        $allowedTypes = [
            'gateau-entier',
            'gateau-part',
            'boissons-chaudes',
            'boissons-froides',
            'thes-verts',
            'thes-noirs',
            'infusions',
            'rooibos',
            'goodies',
            'glaces'
        ];
        if (!in_array($type, $allowedTypes, true)) {
            throw new InvalidArgumentException("Type de produit invalide : '$type'.");
        }
        $this->type = $type;
    }

/**
 * Getters que le service puisse faire des comparaisons.
 */
    
   public function getProductId(): int {
        return $this->id;
    }

    public function getProductName(): string {
        return $this->name;
    }

    public function getProductPrice(): float {
        return $this->price;
    }

    public function getProductPhoto(): ?string {
        return $this->photo;
    }

    public function getProductIngredients(): ?string {
        return $this->ingredients;
    }

    public function getProductType(): string {
        return $this->type;
    }

}

?>
