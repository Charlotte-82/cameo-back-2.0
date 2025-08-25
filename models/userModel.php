<?php
class User {
    public int $id_user;
    public string $lastname;
    public string $firstname;
    public string $email;
    public string $tel;
    public bool $newsletter;
    public ?int $id_cake;
    public string $password;
    public bool $is_admin;

    public function __construct(array $data) {
        $this->id_user = $data['id_user'] ?? 0;
        $this->lastname = $data['lastname'];
        $this->firstname = $data['firstname'];
        $this->email = $data['email'];
        $this->tel = $data['tel'];
        $this->newsletter = (bool)($data['newsletter'] ?? false);
        $this->id_cake = $data['id_cake'] ?? null;
        $this->password = $data['password'];
        $this->is_admin = (bool)($data['is_admin'] ?? false);
    }
}
?>