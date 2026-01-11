<?php
/**
 * Classe Booking.
 * Représente les réservations faites par les clients sur les différentes activités proposées par le salon de thé.
 * Gère les données liées à ces réservations.
 * Manipule les données provenant de la table BOOKING de la base de données.
 */

class Booking {
    private int $client;
    private int $activity;
    private int $places;
    private DateTime $created;
    private ?DateTime $updated;

/**
 * Constructeur du modèle Booking.
 */

    public function __construct(array $data) {
        $this->setBookingClient($data['client_id'] ?? 0);
        $this->setBookingActivity($data['activity_id'] ?? 0);
        $this->setPlaces($data['places_reserved'] ?? 1);
        $this->setCreatedAt($data['created_at'] ?? null);
        $this->setUpdatedAt($data['updated_at'] ?? null);
    }

/**
 * Setters pour les arguments 'non null'.
 * @throws InvalidArgumentException si vide ou invalide.
 */
    public function setBookingClient(int $client): void {
        if (!$client) throw new InvalidArgumentException("L'ID du client est requis.");
        $this->client = $client;
    }

    public function setBookingActivity(int $activity): void {
        if (!$activity) throw new InvalidArgumentException("L'ID de l'activité est requis.");
        $this->activity = $activity;
    }

    public function setPlaces(int $places): void {
        if ($places < 1) throw new InvalidArgumentException("Nombre de places invalide.");
        $this->places = $places;
    }

    public function setCreatedAt(?string $created): void {
        if ($created === null) {
            throw new InvalidArgumentException("La date de création de la réservation est requise.");
        }

        try {
            $this->created = new DateTime($created);
        } catch (Exception $e) {
            throw new InvalidArgumentException("Format DATETIME invalide : " . $created);
        }
    }

    public function setUpdatedAt(?string $updated): void {
        if ($updated === null) {
            $this->updated = null;
            return;
        }

        try {
            $this->updated = new DateTime($updated);
        } catch (Exception $e) {
            throw new InvalidArgumentException("Format DATETIME invalide : " . $updated);
        }
    }


/**
 * Getters que le service puisse faire des comparaisons + un getter pour l'ID composite
 */

    public function getBookingId(): array {
        return [
            'client_id' => $this->client,
            'activity_id' => $this->activity
        ];
    }

    public function getBookingClient(): int {
      return $this->client;
    }

    public function getBookingActivity(): int {
      return $this->activity;
    }

    public function getPlaces(): int {
        return $this->places;
    }

    public function getCreatedAt(): DateTime {
      return $this->created;
    }

    public function getUpdatedAt(): ?DateTime {
      return $this->updated;
    }

}

?>