<?php
class User {
    public int $id_user;
    public string $lastname;
    public string $firstname;
    public string $email;
    public string $tel;
    public bool $newsletter;
    public ?int $cake_id;
    public string $cake_type;
    public string $password;
    public bool $is_admin;

    public function __construct(array $data) {
        $this->id_user = $data['id_user'] ?? 0;
        $this->lastname = $data['lastname'];
        $this->firstname = $data['firstname'];
        $this->email = $data['email'];
        $this->tel = $data['tel'];
        $this->newsletter = (bool)($data['newsletter'] ?? false);
        $this->cake_id = $data['cake_id'] ?? null;
        $this->cake_type = $data['cake_type'];
        $this->password = $data['password'];
        $this->is_admin = (bool)($data['is_admin'] ?? false);
    }
}
?>