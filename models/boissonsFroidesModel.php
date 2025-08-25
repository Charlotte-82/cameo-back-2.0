<?php

class BoissonsFroides {
    public int $id_boissonsfroides;
    public string $name;
    public float $price;

    public function __construct(array $data) {
        $this->id_boissonsfroides = $data['id_boissonsfroides'] ?? 0;

        if (!isset($data['name'])) {
            throw new InvalidArgumentException("Le nom de la boisson est requis.");
        }
        if (!isset($data['price'])) {
            throw new InvalidArgumentException("Le prix de la boisson est requis.");
        }

        $this->name = $data['name'];
        $this->price = $data['price'];

         if (!is_float($this->price)) {
          $this->price = (float) $this->price;
         }
    }
}

?>