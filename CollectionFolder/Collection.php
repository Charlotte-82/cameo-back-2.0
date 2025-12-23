<?php
/**
 * Classe Collection.
 * Représente les catégories de classement des produits qui apparaissent sur les menus (peuvent différer des types de produits => nouveautés, produits de saison, etc).
 * Gère les données liées aux collections.
 * Manipule les données provenant de la table COLLECTION de la base de données.
 */

class Collection {
    private int $id;
    private string $name;

/**
 * Constructeur du modèle Collection.
 * @throws InvalidArgumentException si les champs obligatoires sont manquants.
 */

    public function __construct(array $data) {
        $this->id = $data['id_collection'] ?? 0;

        $this->setName($data['collection_name'] ?? null);
    }

/**
 * Setters pour les arguments 'non null'.
 * @throws InvalidArgumentException si vide ou invalide.
 */

    public function setName(?string $name): void {
        if (!$name) throw new InvalidArgumentException("Le nom de la collection est requis.");
        $this->name = $name;
    }

/**
 * Getters que le service puisse faire des comparaisons.
 */

    public function getCollectionId(): int {
        return $this->id;
    }

    public function getCollectionName(): string {
        return $this->name;
    }

}

?>