<?php
/**
 * Classe Activity.
 * Représente les activités organisées dans (ou en dehors du) le salon de thé.
 * Gère les données liées à ces activités.
 * Manipule les données provenant de la table ACTIVITY de la base de données.
 */

class Activity {
    private int $id;
    private string $title;
    private string $type;
    private DateTime $start;
    private DateTime $end;
    private ?int $places;
    private float $price;
    private string $description;
    private string $contributor;
    private bool $featured;
    private ?int $remainingPlaces = null;

/**
 * Constructeur du modèle Activity.
 */

    public function __construct(array $data) {
        $this->id = $data['id_activity'] ?? 0;
        $this->setTitle($data['activity_title'] ?? null);
        $this->setType($data['activity_type'] ?? null);
        $this->setStart($data['activity_start'] ?? null);
        $this->setEnd($data['activity_end'] ?? null);
        $this->places = $data['activity_places'] ?? null;
        $this->setPrice($data['activity_price'] ?? null);
        $this->setDescription($data['activity_description']) ?? null;
        $this->contributor = $data['activity_contributor'] ?? null;
        $this->featured = isset($data['activity_featured']) ? (bool)$data['activity_featured'] : false;
        $this->remainingPlaces = $data['remaining_places'] ?? 0;
    }

/**
 * Setters pour les arguments 'non null' + vérification des types d'activités'.
 * @throws InvalidArgumentException si vide ou invalide.
 */
    public function setTitle(?string $title): void {
        if (!$title) throw new InvalidArgumentException("Le titre de l'activité est requis.");
        $this->title = $title;
    }

    public function setType(?string $type): void {
        if (!$type) {
            throw new InvalidArgumentException("Le type de l'activité est requis.");
        }
        $allowedTypes = [
            'event',
            'workshop'
        ];
        if (!in_array($type, $allowedTypes, true)) {
            throw new InvalidArgumentException("Type d'activité invalide : '$type'.");
        }
        $this->type = $type;
    }

    public function setStart(?string $start): void {
        if ($start === null) {
            throw new InvalidArgumentException("La date de début est requise.");
        }

        try {
            $this->start = new DateTime($start);
        } catch (Exception $e) {
            throw new InvalidArgumentException("Format DATETIME invalide : " . $start);
        }
    }

    public function setEnd(?string $end): void {
        if ($end === null) {
            throw new InvalidArgumentException("La date de fin est requise.");
        }

        try {
            $this->end = new DateTime($end);
        } catch (Exception $e) {
            throw new InvalidArgumentException("Format DATETIME invalide : " . $end);
        }
    }

    public function setPrice(?string $price): void {
        if ($price === null || $price === '') {
            throw new InvalidArgumentException("Le prix est requis.");
        }

        if (!is_numeric($price)) {
            throw new InvalidArgumentException("Le prix doit être un nombre.");
        }

        $this->price = (float)$price;
    }

    public function setDescription(?string $description): void {
        if (!$description) throw new InvalidArgumentException("La description de l'activité est requise.");
        $this->description = $description;
    }

    public function setRemainingPlaces(int $remainingPlaces): void {
        $this->remainingPlaces = $remainingPlaces;
    }

/**
 * Getters que le service puisse faire des comparaisons.
 */

    public function getActivityId(): int {
      return $this->id;
    }

    public function getActivityTitle(): string {
      return $this->title;
    }

    public function getActivityType(): string {
      return $this->type;
    }

    public function getActivityStart(): DateTime {
      return $this->start;
    }

    public function getActivityEnd(): DateTime {
      return $this->end;
    }

    public function getActivityPlaces(): ?int {
      return $this->places;
    }

    public function getActivityPrice(): float {
      return $this->price;
    }

    public function getActivityDescription(): string {
      return $this->description;
    }

    public function getActivityContributor(): string {
        return $this->contributor;
    }

    public function getActivityFeatured() : bool {
        return $this->featured;
    }

    public function getRemainingPlaces(): ?int {
        return $this->remainingPlaces;
    }

}

?>