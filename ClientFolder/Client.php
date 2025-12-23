<?php
/**
 * Classe Client.
 * Représente un client du salon de thé.
 * Gère les données liées à l'inscription et au profil client.
 * Manipule les données provenant de la table CLIENT de la base de données.
 */

class Client {
    private int $id;
    private string $firstname;
    private string $lastname;
    private string $mail;
    private ?string $tel;
    /** @var bool Indique si le client accepte la newsletter */
    private bool $newsletter;
    /** @var int|null Identifiant d'un produit associé (= gâteau préféré) au client (clé étrangère) */
    private ?int $product_id;
    private string $password;

/**
 * Constructeur du modèle Client.
 * @throws InvalidArgumentException si les champs obligatoires sont manquants.
 */

    public function __construct(array $data) {
        $this->id = $data['id_client'] ?? 0;

        $this->setFirstname($data['client_firstname'] ?? null);
        $this->setLastname($data['client_lastname'] ?? null);
        $this->setMail($data['client_mail'] ?? null);
        $this->tel = $data['client_telephone'] ?? null;
        $this->newsletter = (bool)($data['client_newsletter_agreement'] ?? false);
        $this->product_id = $data['product_id'] ?? null;
        $this->setPassword($data['client_password'] ?? null);
    }

/**
 * Setters pour les arguments 'non null'.
 * @throws InvalidArgumentException si vide ou invalide.
 */

    public function setFirstname(?string $firstname): void {
        if (!$firstname) throw new InvalidArgumentException("Le prénom est requis.");
        $this->firstname = $firstname;
    }

    public function setLastname(?string $lastname): void {
        if (!$lastname) throw new InvalidArgumentException("Le nom est requis.");
        $this->lastname = $lastname;
    }

    public function setMail(?string $mail): void {
        if (!$mail || !filter_var($mail, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Email invalide.");
        }
        $this->mail = $mail;
    }

    public function setPassword(?string $password): void {
        if (!$password) throw new InvalidArgumentException("Le mot de passe est requis.");
        $this->password = $password;
    }

/**
 * Getters que le service puisse faire des comparaisons.
 */

    public function getClientId(): int {
        return $this->id;
    }

    public function getFirstname(): string {
        return $this->firstname;
    }

    public function getLastname(): string {
        return $this->lastname;
    }

    public function getMail(): string {
        return $this->mail;
    }

    public function getTel(): ?string {
        return $this->tel;
    }

    public function getNewsletter(): bool {
        return $this->newsletter;
    }

    public function getFavoriteProductId(): ?int {
        return $this->product_id;
    }

    public function getPassword(): string {
        return $this->password;
    }

}

?>