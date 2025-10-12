<?php
require_once __DIR__ . '/../services/reservationService.php';
require_once __DIR__ . '/../services/userService.php';
require_once __DIR__ . '/../services/MailService.php';

class ReservationController {
    private ReservationService $service;
    private UserService $userService;
    private MailService $mailService;

    public function __construct(ReservationService $service, UserService $userService, MailService $mailService) {
        $this->service = $service;
        $this->userService = $userService;
        $this->mailService = $mailService;
    }

    public function handleRequest(string $method, array $params = [], array $body = []): void {
        header('Content-Type: application/json');

        switch ($method) {
            case 'GET':
                if (!empty($params['user_id'])) {
                    $userId = (int)$params['user_id'];
                    $data = $this->service->getReservationByUser($userId);
                    
                    if (empty($data)) {
                        http_response_code(200);
                        echo json_encode([]); 
                    } else {
                        http_response_code(200);
                        echo json_encode($data);
                    }
                } 
                else if (!empty($params['id'])) {
                    $data = $this->service->getById((int)$params['id']);
                    echo json_encode($data ? $data : (object)[]);
                } else {
                    $data = $this->service->getAll();
                    echo json_encode($data ? $data : []);
                }
                break;

           case 'POST':
                error_log("Données reçues: " . json_encode($body));
                $response = ['success' => false];
                $userId = null;
                if (isset($body['user_id']) && !empty($body['user_id'])) {
                    $userId = (int)$body['user_id'];
                } else {
                    $userId = 3; 
                }

                list($type, $relatedId) = explode('-', $body['activity_id']);
                $placesCount = (int)$body['places_count'];

                $reservationData = [
                    'user_id' => $userId,
                    'type' => $type,
                    'related_id' => $relatedId,
                    'places_count' => $placesCount,
                    'guest_firstname' => $body['guest_firstname'] ?? null, 
                    'guest_lastname' => $body['guest_lastname'] ?? null
                ];

                if ($this->service->createReservation($reservationData)) {
                    $response['success'] = true;
                    $response['message'] = "Réservation créée avec succès.";

                    if ($userId !== 3) {
                        $user = $this->userService->getById($userId);
                        if ($user) {
                            try {
                               $subject = "Confirmation de votre réservation au Caméo !";
                               $logoUrl = "https://www.lecameo17.fr/uploads/icone_rouge.png";
                               $logoUrl2 = "https://www.lecameo17.fr/uploads/logo_banner_rouge.png";

                               $body_email = "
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
                                                                <p>Bonjour <b>{$user['firstname']}</b>,</p>
                                                                <p>Votre réservation a été enregistrée avec succès ! 🎉</p>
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
                                </html>
";
                                $this->mailService->sendEmail($user['email'], $subject, $body_email);
                                } catch (Exception $e) {
                                error_log("Échec de l'envoi de l'email de confirmation pour l'utilisateur: {$user['email']} - " . $e->getMessage());
                                }
                                try {
    
                                    $adminEmail = "lecameo17@gmail.com";
                                    $subjectAdmin = "Nouvelle réservation sur le site Le Caméo";

                                    $body_admin = "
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
                                                                        <p><b>Nom :</b> " . 
                                                                        (!empty($user['firstname']) ? "{$user['firstname']} {$user['lastname']}" : 
                                                                        ($reservationData['guest_firstname'] ?? 'Invité') . " " . ($reservationData['guest_lastname'] ?? '')) . "</p>
                                                                        <p><b>Type d’activité :</b> {$reservationData['type']}</p>
                                                                        <p><b>ID lié :</b> {$reservationData['related_id']}</p>
                                                                        <p><b>Nombre de places :</b> {$reservationData['places_count']}</p>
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

                                    $this->mailService->sendEmail($adminEmail, $subjectAdmin, $body_admin);

                                } catch (Exception $e) {
                                    error_log("Échec de l'envoi du mail d'information au gestionnaire: " . $e->getMessage());
                                }

                            }
                        }

                } else {
                    $response['error'] = "Impossible de créer la réservation. Places insuffisantes ou erreur interne.";
                }
                echo json_encode($response);
                break;

            case 'PUT':
                $reservation = new Reservation($body);
                echo json_encode($this->service->update($reservation));
                break;
           

    case 'DELETE':

    if (!empty($params['id'])) {
        $id = (int) $params['id'];

        // Récupérer la réservation avant suppression pour avoir l'user_id
        $reservation = $this->service->getById($id);

        $success = $this->service->delete($id);

        if ($success) {
            http_response_code(200);
            echo json_encode(['message' => "Réservation {$id} supprimée avec succès."]);

           if ($reservation && !empty($reservation['user_id']) && $reservation['user_id'] !== 3) {
    $user = $this->userService->getById($reservation['user_id']);
    if ($user) {
        try {
          
            $createdAt = date('d/m/Y à H:i', strtotime($reservation['created_at']));
                        $subject = "Votre réservation au Caméo a été annulée";
                        $logoUrl = "https://www.lecameo17.fr/uploads/icone_rouge.png";
                        $logoUrl2 = "https://www.lecameo17.fr/uploads/logo_banner_rouge.png";

                        $body_email = "
                        <html>
                        <head>
                            <meta charset='UTF-8'>
                            <title>Annulation de réservation</title>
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
                                                     <p>Bonjour <b>{$user['firstname']}</b>,</p>
                                        <p>Votre réservation créée le <b>{$createdAt}</b> a été annulée avec succès.</p>
                                        <p>Pour toute nouvelle réservation, rendez-vous sur votre page de profil :</p>
                                        <p><a href='https://www.lecameo17.fr/profile' style='color: #dd7300;'>Voir ma page de profil</a></p>
                                        <hr>
                                        <p style='font-size: 12px; color: #888;'>Si vous n'êtes pas à l'origine de cette annulation, contactez le café par mail: lecameo17@gmail.com ou sur Instagram / Facebook @lecameo.17.</p>
                                        <p style='font-size: 12px; color: #888;'>À très vite autour d'une tasse de thé 🫖 au Caméo ! 🍪🥧🍰</p>
                                   </td>
                                            </tr>
                                            <tr>
                                                <td align='center'>
                                                    <img src='{$logoUrl}' alt='Logo du Caméo' style='width:60px; margin-top:10px;' />
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </body>
                        </html>
                        ";

                        $this->mailService->sendEmail($user['email'], $subject, $body_email);

                    } catch (Exception $e) {
                        error_log("Échec de l'envoi de l'email d'annulation pour l'utilisateur: {$user['email']} - " . $e->getMessage());
                    }
                }
            }

        } else {
            http_response_code(400);
            echo json_encode(['error' => "Impossible de supprimer la réservation {$id}."]);
        }
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'ID manquant pour la suppression.']);
    }
    break;



            default:
                http_response_code(405);
                echo json_encode(['error' => 'Method Not Allowed']);
        }
    }
}

?>