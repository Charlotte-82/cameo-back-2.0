<?php
class Reservation {
    public int $id_reservation;
    public int $reservable_id;
    public int $id_user;
    public string $created_at;
    public int $places_count;
    public string $guest_firstname;
    public string $guest_lastname;

    public function __construct(array $data) {
        $this->id_reservation = $data['id_reservation'] ?? 0;
        $this->reservable_id = $data['reservable_id'];
        $this->id_user = $data['user_id'];
        $this->created_at = $data['created_at'] ?? date('Y-m-d H:i:s');
        $this->places_count = $data['places_count'] ?? 1;
        $this->guest_firstname = $data ['guest_firstname'] ?? NULL;
        $this->guest_lastname = $data ['guest_lastname'] ?? NULL;
    }
}
?>
