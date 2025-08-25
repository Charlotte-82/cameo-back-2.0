<?php
class Workshop {
    public int $id_workshop;
    public string $title;
    public string $contributor;
    public string $date;
    public int $duration;
    public int $places;
    public string $description;
    public float $price;


    public function __construct(array $data) {
        $this->id_workshop = $data['id_workshop'] ?? 0;
        $this->title = $data['title'];
        $this->contributor = $data['contributor'];
        $this->date = $data['date'];
        $this->duration = $data['duration'];
        $this->places = $data['places'];
        $this->description = $data['description'];
        $this->price = $data['price'];
    }
}
?>