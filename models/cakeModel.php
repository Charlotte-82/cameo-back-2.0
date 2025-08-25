<?php
class Cake {
    public int $id_cake;
    public string $name;
    public float $price;

    public function __construct(array $data) {
        $this->id_cake = $data['id_cake'] ?? 0;

        if (!isset($data['name'])) {
            throw new InvalidArgumentException("Le nom du gâteau est requis.");
        }
        if (!isset($data['price'])) {
            throw new InvalidArgumentException("Le prix du gâteau est requis.");
        }

        $this->name = $data['name'];
        $this->price = $data['price'];

         if (!is_float($this->price)) {
          $this->price = (float) $this->price;
         }
    }
}
?>