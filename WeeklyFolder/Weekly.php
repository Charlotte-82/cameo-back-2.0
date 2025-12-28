<?php
/**
 * Classe Weekly.
 * Représente les données de la pâtisserie de la semaine et du film qui l'a inspirée.
 * Gère les données liées à cette pâtisserie.
 * Manipule les données provenant de la table WEEKLY de la base de données.
 */

class Weekly {
    private int $id;
    private string $name;
    private float $price;
    private string $filmtitle;
    private string $filmreal;
    private string $filmdate;

/**
 * Constructeur du modèle Weekly.
 * @throws InvalidArgumentException si les champs obligatoires sont manquants.
 */

    public function __construct(array $data) {
        $this->id = $data['id_weekly'] ?? 0;
        $this->setName($data['weekly_name'] ?? null);
        $this->setPrice($data['weekly_price'] ?? null);
        $this->setFilmTitle($data['weekly_filmtitle'] ?? null);
        $this->setFilmReal($data['weekly_filmreal'] ?? null);
        $this->setFilmDate($data['weekly_filmdate'] ?? null);
    }

/**
 * Setters pour les arguments 'non null' + vérification des types de produits.
 * @throws InvalidArgumentException si vide ou invalide.
 */
    public function setName(?string $name): void {
        if (!$name) throw new InvalidArgumentException("Le nom de la pâtisserie de la semaine est requis.");
        $this->name = $name;
    }

    public function setPrice(?string $price): void { 
        if (!$price) {
            throw new InvalidArgumentException("Le prix de la pâtisserie de la semaine est requis.");
        }
        
        if (!is_numeric($price)) { 
            throw new InvalidArgumentException("Le prix doit être un nombre valide.");
        }
        $this->price = (float)$price;
    }

    public function setFilmTitle(?string $filmtitle): void {
        if (!$filmtitle) throw new InvalidArgumentException("Le titre du film est requis.");
        $this->filmtitle = $filmtitle;
    }

    public function setFilmReal(?string $filmreal): void {
        if (!$filmreal) throw new InvalidArgumentException("Le nom du réalisateur du film est requis.");
        $this->filmreal = $filmreal;
    }

    public function setFilmDate(?string $filmdate): void {
        if (!$filmdate) throw new InvalidArgumentException("Le date de sortie du film est requise.");
        $this->filmdate = $filmdate;
    }

/**
 * Getters que le service puisse faire des comparaisons.
 */

    public function getWeeklyId(): int {
        return $this->id;
    }

    public function getWeeklyName(): string {
        return $this->name;
    }

    public function getWeeklyPrice(): float {
        return $this->price;
    }

    public function getWeeklyFilmTitle(): string {
        return $this->filmtitle;
    }

    public function getWeeklyFilmReal() : string {
        return $this->filmreal;
    }

    public function getWeeklyFilmDate() : string {
        return $this->filmdate;
    }
}

?>