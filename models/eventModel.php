<?php
class Event {
    public int $id_event;
    public string $title;
    public string $contributor;
    public string $description;
    public string $start_date;
    public string $end_date;
    public int $places;
    public float $price;

    public function __construct(array $data) {
        $this->id_event = $data['id_event'] ?? 0;
        $this->title = $data['title'];
        $this->contributor = $data['contributor'];
        $this->description = $data['description'];
        $this->start_date = $data['start_date'];
        $this->end_date = $data['end_date'];
        $this->places = (int) $data['places'];
        $this->price = $data['price'];
    }
}
?>