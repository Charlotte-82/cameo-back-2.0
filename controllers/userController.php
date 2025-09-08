<?php
require_once __DIR__ . '/../services/userService.php';
require_once __DIR__ . '/../services/MailService.php';

class UserController {
    private UserService $service;
    private MailService $mailService;
private PDO $conn;

    public function __construct(UserService $service, MailService $mailService, PDO $db) {
        $this->service = $service;
        $this->mailService = $mailService;
        $this->conn = $db;
    }

    public function handleRequest(string $method, array $params = [], array $body = []): void {
        header('Content-Type: application/json');

        switch ($method) {
            case 'GET':
                if (!empty($params['id'])) {
                   $user = $this->service->getById((int)$params['id']);
if ($user) {
    $user['cake_name'] = null; // valeur par défaut
    if (!empty($user['cake_id']) && !empty($user['cake_type'])) {
        if ($user['cake_type'] === 'full') {
            $stmt = $this->conn->prepare("SELECT name FROM full_cakes WHERE id = ?");
        } else {
            $stmt = $this->conn->prepare("SELECT name FROM cake WHERE id_cake = ?");
        }
        $stmt->execute([$user['cake_id']]);
        $cakeName = $stmt->fetchColumn();
        if ($cakeName) {
            $user['cake_name'] = $cakeName;
        }
    }
    echo json_encode($user);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Utilisateur non trouvé.']);
}
                } else {
                    echo json_encode($this->service->getAll());
                }
                break;

            case 'POST': {
    try {
        $result = $this->service->create($body);

        if ($result) {
            $subject = "Bienvenue au Caméo !";
            $logoUrl = "https://www.lecameo17.fr/uploads/icone_rouge.png";
            $logoUrl2 = "https://www.lecameo17.fr/uploads/logo_banner_rouge.png";

            $body_email = "
            <html>
                <head>
                    <meta charset='UTF-8'>
                    <title>Confirmation de création de compte</title>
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
                                            <p>Bonjour <b>{$body['firstname']}</b>,</p>
                                            <p>Félicitations ! 🎉 Votre compte a été créé avec succès</p>
                                            <p>Vous pouvez dès maintenant aller réserver l'activité de votre choix. Rendez-vous sur le site pour voir le <a href='https://www.lecameo17.fr/agenda' style='color: #dd7300;'>programme</a>.</p>
                                            <hr>
                                            <p style='font-size: 12px; color: #888;'>Le Caméo est ouvert du mercredi au samedi de 10h à 18h30 et le dimanche de 10h à 18h.</p>
                                            <p style='font-size: 12px; color: #888;'>Pour toutes questions, n'hésitez à contacter le café par mail: lecameo17@gmail.com ou par messagerie sur Instagram ou Facebook @lecameo.17.</p>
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
            </html>";

            $this->mailService->sendEmail($body['email'], $subject, $body_email);

            http_response_code(201); 
            echo json_encode($result);
        } else {
            http_response_code(400);
            echo json_encode(['error' => 'Échec de la création de l\'utilisateur.']);
        }

    } catch (PDOException $e) {
        if ($e->getCode() === '23000') { 
            http_response_code(409); 
            echo json_encode(['error' => 'Cet email est déjà utilisé.']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Erreur serveur : ' . $e->getMessage()]);
    }

    break;
}

           case 'PUT':
    if (empty($params['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'ID manquant pour la mise à jour.']);
        break;
    }

    $id = (int)$params['id'];
    $result = $this->service->update($id, $body);

    if ($result) {
        if (!empty($result['cake_id']) && !empty($result['cake_type'])) {
            if ($result['cake_type'] === 'full') {
                $stmt = $this->conn->prepare("SELECT name FROM full_cakes WHERE id_cake = ?");
            } else {
                $stmt = $this->conn->prepare("SELECT name FROM cake WHERE id_cake = ?");
            }
            $stmt->execute([$result['cake_id']]);
            $result['cake_name'] = $stmt->fetchColumn();
        } else {
            $result['cake_name'] = null;
        }

        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Échec de la mise à jour de l\'utilisateur ou utilisateur non trouvé.']);
    }
    break;


            case 'DELETE':
                if (empty($params['id'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'ID manquant pour la suppression.']);
                    break;
                }
                
                $id = (int)$params['id'];
                $result = $this->service->delete($id);

                if ($result) {
                    http_response_code(204); 
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Utilisateur non trouvé ou échec de la suppression.']);
                }
                break;

            default:
                http_response_code(405);
                echo json_encode(['error' => 'Method Not Allowed']);
                break;
        }
    }
}
?>