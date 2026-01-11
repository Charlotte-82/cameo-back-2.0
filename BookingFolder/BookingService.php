<?php
/**
 * BookingService
 *
 * Gère toutes les opérations liées aux réservations faites sur le site.
 * Fournit des méthodes CRUD et utilise des transactions pour la création et la mise à jour.
 */

require_once __DIR__ . '/../MailingFolder/MailService.php';

class BookingService {

    private PDO $db;
    private MailService $mailService;

    public function __construct(PDO $db, MailService $mailService) {
        $this->db = $db;
        $this->mailService = $mailService;
    }

    /**
     * Crée une réservation en base avec transaction avec gestion du nombre de places.
     * @param Booking $booking
     * @return getBookingId ID composite de la réservation créée
     * @throws Exception si une erreur survient
     */
   public function create(Booking $booking): array
{
    try {
        $this->db->beginTransaction();

        $stmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM BOOKING 
            WHERE client_id = :client AND activity_id = :activity
        ");
        $stmt->execute([
            ':client' => $booking->getBookingClient(),
            ':activity' => $booking->getBookingActivity()
        ]);
        
        if ($stmt->fetchColumn() > 0) {
            throw new Exception("Vous avez déjà réservé cette activité.");
        }

        $stmt = $this->db->prepare("
            SELECT activity_places
            FROM ACTIVITY
            WHERE id_activity = :activity
        ");
        $stmt->execute([':activity' => $booking->getBookingActivity()]);
        $capacity = $stmt->fetchColumn();

        if ($capacity === false) {
            throw new Exception("Activité introuvable.");
        }

        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(places_reserved), 0)
            FROM BOOKING
            WHERE activity_id = :activity
        ");
        $stmt->execute([':activity' => $booking->getBookingActivity()]);
        $reserved = (int) $stmt->fetchColumn();

        $remaining = max(0, $capacity - $reserved);

        if ($booking->getPlaces() > $remaining) {
            throw new Exception("Plus assez de places disponibles.");
        }

        $stmt = $this->db->prepare("
            INSERT INTO BOOKING
            (client_id, activity_id, places_reserved, created_at)
            VALUES (:client, :activity, :places, :created)
        ");

        $stmt->execute([
            ':client'   => $booking->getBookingClient(),
            ':activity' => $booking->getBookingActivity(),
            ':places'   => $booking->getPlaces(),
            ':created'  => $booking->getCreatedAt()->format('Y-m-d H:i:s'),
        ]);

        $this->db->commit();
        return $booking->getBookingId();

    } catch (Exception $e) {
        $this->db->rollBack();
        throw $e;
    }
}

    /**
     * Met à jour une réservation avec transaction avec gestion du nombre de places.
     * @param Booking $booking
     * @return bool succès
     * @throws Exception
     */
    public function update(Booking $booking): bool {

    try {
        $this->db->beginTransaction();

        $stmt = $this->db->prepare("
            SELECT places_reserved 
            FROM BOOKING
            WHERE client_id = :client AND activity_id = :activity
            FOR UPDATE
        ");
        $stmt->execute([
            ':client'   => $booking->getBookingClient(),
            ':activity' => $booking->getBookingActivity()
        ]);

        $old = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$old) {
            throw new Exception("Réservation introuvable.");
        }

        $newPlaces = $booking->getPlaces();

        $stmt = $this->db->prepare("
            SELECT activity_places
            FROM ACTIVITY
            WHERE id_activity = :activity
            FOR UPDATE
        ");
        $stmt->execute([':activity' => $booking->getBookingActivity()]);
        $activity = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$activity) {
            throw new Exception("Activité introuvable.");
        }

        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(places_reserved), 0)
            FROM BOOKING
            WHERE activity_id = :activity
            AND NOT (client_id = :client)
        ");
        $stmt->execute([
            ':activity' => $booking->getBookingActivity(),
            ':client'   => $booking->getBookingClient()
        ]);

        $reserved = (int) $stmt->fetchColumn();

        $remaining = $activity['activity_places'] - $reserved;

        if ($newPlaces > $remaining) {
            throw new Exception("Nombre de places insuffisant.");
        }


        $stmt = $this->db->prepare("
            UPDATE BOOKING SET
                places_reserved = :places,
                updated_at = :updated
            WHERE client_id = :client AND activity_id = :activity
        ");

        $success = $stmt->execute([
            ':places'   => $newPlaces,
            ':updated'  => $booking->getUpdatedAt()->format('Y-m-d H:i:s'),
            ':client'   => $booking->getBookingClient(),
            ':activity' => $booking->getBookingActivity()
        ]);

        $this->db->commit();
        return $success;

    } catch (Exception $e) {
        $this->db->rollBack();
        throw $e;
    }
}


    /**
     * Supprime une réservation à partir de la clé composite avec gestion du nombre de places.
     */
    public function delete(int $client, int $activity): bool {

    try {
        $this->db->beginTransaction();
        $stmt = $this->db->prepare("
            SELECT places_reserved 
            FROM BOOKING 
            WHERE client_id = :client AND activity_id = :activity
        ");
        $stmt->execute([':client' => $client, ':activity' => $activity]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            throw new Exception("Réservation introuvable.");
        }

        $stmt = $this->db->prepare("
            DELETE FROM BOOKING 
            WHERE client_id = :client AND activity_id = :activity
        ");
        $success = $stmt->execute([
            ':client'   => $client,
            ':activity' => $activity
        ]);

        $this->db->commit();
        return $success;

    } catch (Exception $e) {
        $this->db->rollBack();
        throw $e;
    }
}


    /**
    * Récupère une réservation par ID composite
    */
    public function getBookingByIds(int $client, int $activity): ?Booking {
        $stmt = $this->db->prepare("
            SELECT *
            FROM BOOKING
            WHERE client_id = :client
            AND activity_id = :activity
        ");

        $stmt->execute([
            ':client'   => $client,
            ':activity' => $activity
        ]);

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        return $data ? new Booking($data) : null;
    }


    /**
     * Récupère les réservations d'une activité
     * @return Bookings[]|array
     */
    public function getBookingByActivity(int $activity): array { 
        $stmt = $this->db->prepare("SELECT * FROM BOOKING WHERE activity_id = :activity");
        $stmt->execute([':activity' => $activity]);

        $bookings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
            $bookings[] = new Booking($row);
        }
        return $bookings; 
    }

    /**
     * Récupère les réservations d'un client
     * @return Bookings[]|array
     */
    public function getBookingByClient(int $client): array { 
        $stmt = $this->db->prepare("SELECT * FROM BOOKING WHERE client_id = :client");
        $stmt->execute([':client' => $client]);

        $bookings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { 
            $bookings[] = new Booking($row);
        }
        return $bookings; 
    }

    /**
     * Récupère toutes les réservations
     */
    public function getAllBookings(): array {
        $stmt = $this->db->query("SELECT * FROM BOOKING ORDER BY activity_id ASC");
        $bookings = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $bookings[] = new Booking($row);
        }
        return $bookings;
    }

    /**
     * Envoi de mails de confirmation aux clients et à l'administrateur
     */
    public function handleBookingEmails(int $clientId, array $data): void {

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

        $this->sendClientConfirmationEmail($client, $data);
        $this->sendAdminNotificationEmail($client, $data);
    }

    public function handleDeleteBookingEmails(int $clientId, array $data): void {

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

        $this->sendClientDeleteConfirmationEmail($client);
        $this->sendAdminDeleteNotificationEmail($client, $data);
    }

    /**
     * Méthodes d'envoi des mails de confirmation
     *
     * @param array $client
     * @return void
     */

    private function getActivityDetails(int $activityId): ?array {
        $stmt = $this->db->prepare("
            SELECT 
                activity_title,
                activity_start,
                activity_contributor
            FROM ACTIVITY
            WHERE id_activity = :id
        ");
        $stmt->execute(['id' => $activityId]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    private function sendClientConfirmationEmail(array $client, array $data): void {        
        $activity = $this->getActivityDetails((int)$data['activity_id']);
        $title = $activity['activity_title'] ?? 'Inconnu';
        $contributor = $activity['activity_contributor'] ?? 'Inconnu';
        $date = isset($activity['activity_start'])
        ? (new DateTime($activity['activity_start']))->format('d/m/Y H:i')
        : 'Inconnue';
        $subject = "Confirmation de votre réservation au Caméo !";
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
                                            <p>Votre réservation a été enregistrée avec succès ! 🎉</p>
                                            <p>On vous attend pour l'activité <b>{$title}</b></p>
                                            <p><b>{$contributor}</b> vous accueillera au Caméo le <b>{$date}</b></p>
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

    private function sendClientDeleteConfirmationEmail(array $client): void {
        $subject = "Confirmation de l'annulation de votre réservation au Caméo !";
        $logoUrl = "https://www.lecameo17.fr/uploads/icone_rouge.png";
        $logoUrl2 = "https://www.lecameo17.fr/uploads/logo_banner_rouge.png";

        $body = "
            <html>
                <head>
                    <meta charset='UTF-8'>
                    <title>Confirmation d'annulation de réservation</title>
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
                                            <p>Votre réservation a été annulée avec succès ! 🎉</p>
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

    private function sendAdminNotificationEmail(array $client, array $data): void {
        $activity = $this->getActivityDetails((int)$data['activity_id']);
        $title = $activity['activity_title'] ?? 'Inconnu';
        $contributor = $activity['activity_contributor'] ?? 'Inconnu';
        $date = isset($activity['activity_start'])
        ? (new DateTime($activity['activity_start']))->format('d/m/Y H:i')
        : 'Inconnue';
        $subject = "Nouvelle réservation sur le site Le Caméo";
        $body = "
        <html>
            <head>
                <meta charset='UTF-8'>
                <title>Nouvelle réservation</title>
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
                                        <h3 style='color:#dd7300;'>Nouvelle réservation en ligne 📩</h3>
                                        <p>Une nouvelle réservation vient d’être enregistrée sur le site.</p>
                                        <p><b>Nom :</b> {$client['client_firstname']} {$client['client_lastname']}</p>
                                        <p><b>Activité :</b> {$title}</p>
                                        <p><b>Intervenant :</b> {$contributor}</p>
                                        <p><b>Date :</b> {$date}</p>
                                        <p><b>Nombre de places :</b> {$data['places_reserved']}</p>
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

    private function sendAdminDeleteNotificationEmail(array $client, array $data): void {
        $activity = $this->getActivityDetails((int)$data['activity_id']);
        $title = $activity['activity_title'] ?? 'Inconnu';
        $contributor = $activity['activity_contributor'] ?? 'Inconnu';
        $date = isset($activity['activity_start'])
        ? (new DateTime($activity['activity_start']))->format('d/m/Y H:i')
        : 'Inconnue';
        $subject = "Annulation d'une réservation sur le site Le Caméo";
        $body = "
        <html>
            <head>
                <meta charset='UTF-8'>
                <title>Annulation de réservation</title>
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
                                        <h3 style='color:#dd7300;'>Annulation de réservation en ligne 🚫</h3>
                                        <p>Une annulation de réservation vient d’être enregistrée sur le site.</p>
                                        <p><b>Nom :</b> {$client['client_firstname']} {$client['client_lastname']}</p>
                                        <p><b>Activité :</b> {$title}</p>
                                        <p><b>Intervenant :</b> {$contributor}</p>
                                        <p><b>Date :</b> {$date}</p>
                                        <p><b>Nombre de places libérées:</b> {$data['places_reserved']}</p>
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

}
?>