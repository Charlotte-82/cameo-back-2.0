<?php
/**
 * ClientService
 *
 * Gère toutes les opérations liées aux clients du salon de thé.
 * Fournit des méthodes CRUD et utilise des transactions pour la création et la mise à jour.
 */

require_once __DIR__ . '/../MailingFolder/MailService.php';

class ClientService {

    private PDO $db;
    private MailService $mailService;

    public function __construct(PDO $db, MailService $mailService) {
        $this->db = $db;
        $this->mailService = $mailService;
    }

    /**
     * Crée un client en base avec transaction.
     * @param Client $client
     * @return int ID du client créé
     * @throws Exception si une erreur survient
     */
    public function create(Client $client): int {
        try {
            $this->db->beginTransaction();

            if ($this->getClientByMail($client->getMail())) {
                throw new InvalidArgumentException("Un client avec cet email existe déjà.");
            }

           // 1. Générer le token de vérification
        $token = bin2hex(random_bytes(32));

        // 2. Préparer la requête avec les nouvelles colonnes
        $stmt = $this->db->prepare("
            INSERT INTO CLIENT
            (client_firstname, client_lastname, client_mail, client_telephone, 
             client_newsletter_agreement, product_id, client_password, 
             client_is_verified, client_verification_token)
            VALUES (:firstname, :lastname, :mail, :tel, :newsletter, :product_id, :password, 0, :token)
        ");

        $stmt->execute([
            ':firstname'  => $client->getFirstname(),
            ':lastname'   => $client->getLastname(),
            ':mail'       => $client->getMail(),
            ':tel'        => $client->getTel(),
            ':newsletter' => $client->getNewsletter(),
            ':product_id' => $client->getFavoriteProductId(),
            ':password'   => password_hash($client->getPassword(), PASSWORD_DEFAULT),
            ':token'      => $token
        ]);

            $clientId = (int)$this->db->lastInsertId();
            $this->db->commit();

            $this->sendVerificationEmail($client->getMail(), $token, $client->getFirstname());

            return $clientId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Met à jour un client avec transaction.
     * @param Client $client
     * @return bool succès
     * @throws Exception
     */

public function update(int $id, array $data): bool {
    $fields = [];
    $values = [];
    
    foreach ($data as $key => $value) {
        $fields[] = "$key = ?";
        $values[] = $value;
    }
    
    $values[] = $id;
    
    $sql = "UPDATE CLIENT SET " . implode(', ', $fields) . " WHERE id_client = ?";
    $stmt = $this->db->prepare($sql);
    
    return $stmt->execute($values);
}

public function getById(int $id): ?array {
    $stmt = $this->db->prepare("SELECT * FROM CLIENT WHERE id_client = ?");
    $stmt->execute([$id]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$client) {
        return null;
    }
    
    // Récupérer le nom du produit si existe
    $client['product_name'] = null;
    if (!empty($client['product_id'])) {
        $stmtProduct = $this->db->prepare("SELECT product_name FROM PRODUCT WHERE id_product = ?");
        $stmtProduct->execute([$client['product_id']]);
        $client['product_name'] = $stmtProduct->fetchColumn() ?: null;
    }
    
    return $client;
}

    /**
     * Supprime un client
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM CLIENT WHERE id_client = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Récupère un client par ID
     */
    public function getClientById(int $id): ?Client {
        $stmt = $this->db->prepare("SELECT * FROM CLIENT WHERE id_client = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Client($data) : null;
    }

    /**
     * Récupère un client par email
     */
    public function getClientByMail(string $mail): ?Client {
        $stmt = $this->db->prepare("SELECT * FROM CLIENT WHERE client_mail = :mail");
        $stmt->execute([':mail' => $mail]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Client($data) : null;
    }

    /**
     * Récupère tous les clients
     */
    public function getAllClients(): array {
        $stmt = $this->db->query("SELECT * FROM CLIENT ORDER BY client_lastname ASC");
        $clients = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // $clients[] = new Client($row);
            try {
                $clients[] = new Client($row);
            } catch (InvalidArgumentException $e) {
                // On ignore ce client s'il est mal formé au lieu de tout couper
                error_log("Client ID " . $row['id_client'] . " invalide : " . $e->getMessage());
                continue; 
            }
        }
        return $clients;
    }

    /**
     * Envoi de mails de confirmation aux clients et à l'administrateur
     */
    public function handleCreationClientEmails(int $clientId, array $data): void {

        $stmt = $this->db->prepare(
            "SELECT id_client, client_firstname, client_lastname, client_mail 
            FROM CLIENT 
            WHERE id_client = :id"
        );
        $stmt->execute(['id' => $clientId]);
        $client = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$client) {
            error_log("Client introuvable pour mailing: $clientId");
            return;
        }

        $this->sendCreationClientConfirmationEmail($client);
        $this->sendAdminCreationNotificationEmail($client, $data);
    }

    /**
     * Méthodes d'envoi des mails de confirmation
     *
     * @param array $client
     * @return void
     */

    private function sendCreationClientConfirmationEmail(array $client): void {
        $subject = "Confirmation de la création de votre compte sur le site du Caméo !";
        $logoUrl = "https://www.lecameo17.fr/uploads/icone_rouge.png";
        $logoUrl2 = "https://www.lecameo17.fr/uploads/logo_banner_rouge.png";

        $body = "
            <html>
                <head>
                    <meta charset='UTF-8'>
                    <title>Confirmation de réservation</title>
                </head>
                <body style='background-color: #F5F5F5; padding: 20px;'>
                    <table width='100%' cellspacing='0' cellpadding='0' align='center'>
                        <tr>
                            <td align='center'>
                                <table width='600' cellspacing='0' cellpadding='0' style='background-color: #ffdfb7; padding: 20px; font-family: Arial, sans-serif; color: #333; border: solid 2px #000000'>
                                    <tr>
                                        <td align='center'>
                                            <img src='{$logoUrl2}' alt='Logo du Caméo' style='width:150px; margin-bottom:20px;' />
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p>Bonjour <b>{$client['client_firstname']}</b>,</p>
                                            <p>Félicitations ! 🎉 Votre compte a été créé avec succès</p>
                                            <p>Vous pouvez dès maintenant aller réserver l'activité de votre choix. Rendez-vous sur le site pour voir le <a href='https://www.lecameo17.fr/agenda' style='color: #dd7300;'>programme</a>.</p>
                                            <p>Pour accéder à toutes les informations concernant vos réservations ou pour les annuler, rendez-vous sur votre page de profil :</p>
                                            <p><a href='https://www.lecameo17.fr/profile' style='color: #dd7300;'>Voir ma page de profil</a></p>
                                            <hr>
                                            <p style='font-size: 12px; color: #888;'>Le Caméo est ouvert du mercredi au samedi de 10h à 18h30 et le dimanche de 10h à 18h.</p>
                                            <p style='font-size: 12px; color: #888;'>Pour toutes questions, n'hésitez à contacter le café par mail: lecameo17@gmail.com ou par messagerie sur Instagram ou Facebook @lecameo.17.</p>
                                            <p style='font-size: 12px; color: #888;'>À très vite autour d'une tasse de thé 🫖 au Caméo ! 🍪🥧🍰</p>
                                        </td>
                                        <tr>
                                            <td align='center'>
                                                <img src='{$logoUrl}' alt='Logo du Caméo' style='width:60px; margin-top:10px;' />
                                            </td>
                                        </tr>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </body>
            </html>";
        $this->mailService->sendEmail($client['client_mail'], $subject, $body);
    }

    private function sendAdminCreationNotificationEmail(array $client): void {
        $firstname = $client['client_firstname'] ?? 'Inconnu';
        $lastname = $client['client_lastname'] ?? 'Inconnu';
        $subject = "Nouveau compte client sur le site Le Caméo";
        $body = "
        <html>
            <head>
                <meta charset='UTF-8'>
                <title>Nouveau compte client</title>
            </head>
            <body style='background-color: #F5F5F5; padding: 20px; font-family: Arial, sans-serif;'>
                <table width='100%' cellspacing='0' cellpadding='0' align='center'>
                    <tr>
                        <td align='center'>
                            <table width='600' cellspacing='0' cellpadding='0' style='background-color: #ffffff; padding: 20px; border: solid 2px #000000;'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://www.lecameo17.fr/uploads/logo_banner_rouge.png' alt='Logo du Caméo' style='width:150px; margin-bottom:20px;' />
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <h3 style='color:#dd7300;'>Nouvelle création de compte en ligne 📩</h3>
                                        <p>Un nouveau compte vient d’être enregistré sur le site.</p>
                                        <p><b>Nouveau client :</b> {$firstname} {$lastname}</p>
                                        <hr>
                                        <p style='font-size: 12px; color: #888;'>Ce message est généré automatiquement par le site www.lecameo17.fr</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </body>
        </html>
    ";
        $this->mailService->sendEmail("lecameo17@gmail.com", $subject, $body);
    }

    private function sendVerificationEmail(string $mail, string $token, string $firstname): void {
        $subject = "Activez votre compte - Le Caméo";
        // URL de ton API qui va traiter le clic
        $activationUrl = BASE_URL . "/auth/verify-email?token=" . $token;

        $body = "
            <html>
                <body style='font-family: Arial, sans-serif; color: #333;'>
                    <div style='background-color: #ffdfb7; padding: 20px; border: 2px solid #000;'>
                        <h2>Bienvenue au Caméo, {$firstname} !</h2>
                        <p>Pour des raisons de sécurité, merci de confirmer votre adresse email en cliquant sur le bouton ci-dessous :</p>
                        <p align='center'>
                            <a href='{$activationUrl}' 
                            style='background-color: #b21a00; color: white; padding: 15px 25px; text-decoration: none; border-radius: 5px; display: inline-block;'>
                            ACTIVER MON COMPTE
                            </a>
                        </p>
                        <p style='font-size: 11px;'>Si vous n'êtes pas à l'origine de cette inscription, vous pouvez ignorer ce mail.</p>
                    </div>
                </body>
            </html>";

        $this->mailService->sendEmail($mail, $subject, $body);
    }

    public function sendResetPasswordEmail(string $mail, string $token): void {
        $subject = "Réinitialisation de votre mot de passe - Le Caméo";
        $resetUrl = CORS_ORIGIN . "/reset-password?token=" . $token;

        $body = "
            <html>
                <body style='background-color: #F5F5F5; padding: 1.5em; font-family: Arial, sans-serif;'>
                    <table width='100%' cellspacing='0' cellpadding='0' align='center'>
                        <tr>
                            <td align='center'>
                                <table width='600' cellspacing='0' cellpadding='0' style='background-color: #ffdfb7; padding: 2em; border: 0.2em solid #000;'>
                                    <tr>
                                        <td align='center'>
                                            <h2 style='color: #b21a00;'>Demande de nouveau mot de passe</h2>
                                            <p>Bonjour,</p>
                                            <p>Vous avez demandé la réinitialisation de votre mot de passe pour votre compte <b>Le Caméo</b>.</p>
                                            <p>Cliquez sur le bouton ci-dessous pour choisir un nouveau mot de passe sécurisé :</p>
                                            <p align='center' style='margin: 2.5em 0;'>
                                                <a href='{$resetUrl}' 
                                                style='background-color: #b21a00; color: white; padding: 1em 2em; text-decoration: none; border-radius: 0.5em; font-weight: bold;'>
                                                RÉINITIALISER MON MOT DE PASSE
                                                </a>
                                            </p>
                                            <p style='font-size: 12px; color: #666;'>Ce lien est valable pour une durée limitée. Si vous n'êtes pas à l'origine de cette demande, vous pouvez ignorer cet email en toute sécurité.</p>
                                            <hr style='border: 0; border-top: 1px solid #000; margin: 1.5em 0;'>
                                            <p style='font-size: 11px;'>À très vite pour une pâtisserie ! 🍰</p>
                                        </td>
                                    </tr>
                                </table>
                            </td>
                        </tr>
                    </table>
                </body>
            </html>";

        $this->mailService->sendEmail($mail, $subject, $body);
    }

    public function verifyCaptcha($token) {
        $secret = CAPTCHA; 
        $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$secret&response=$token");
        $result = json_decode($response);
        return $result->success;
    }
}
?>
