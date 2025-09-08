<?php

class FullCake {
    public ?int $id; 
    public string $name;
    public float $price;
    public string $photo_filename;

    public function __construct(array $data) {
        
        $this->id = $data['id'] ?? null;
        $this->name = $data['name'] ?? ''; 
        $this->price = $data['price'] ?? 0.0; 
        $this->photo_filename = $data['photo_filename'] ?? '';
    }
}