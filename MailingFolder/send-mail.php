<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config-dev.php';
require_once __DIR__ . '/../config/config_mail.php';

header("Access-Control-Allow-Origin: " . CORS_ORIGIN);
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header("Content-Type: application/json");
    echo json_encode(["error" => "Seules les requêtes POST sont autorisées"]);
    exit();
}

header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);

if (!$input || !isset($input["email"])) {
    http_response_code(400);
    echo json_encode(["error" => "Données invalides"]);
    exit;
}

$nom = htmlspecialchars($input["nom"] ?? "");
$prenom = htmlspecialchars($input["prenom"] ?? "");
$email = filter_var($input["email"], FILTER_VALIDATE_EMAIL);
$message = htmlspecialchars($input["message"] ?? "");

if (!$email) {
    http_response_code(400);
    echo json_encode(["error" => "Adresse e-mail invalide"]);
    exit;
}

try {
    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host       = 'mail.lecameo17.fr'; 
    $mail->SMTPAuth   = true;
    $mail->Username   = 'no-reply@lecameo17.fr';
    $mail->Password   = MAIL_MDP;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port       = 465;

    $mail->isHTML(true);
    $mail->CharSet = 'UTF-8';
    $mail->setFrom('no-reply@lecameo17.fr', 'Le Caméo');
    $mail->addAddress('lecameo17@gmail.com');
    $mail->Subject = "Nouveau message depuis le formulaire Caméo";
    $mail->Body    = "<html>
                        <head>
                            <meta charset='UTF-8'>
                            <title>Nouveau message depuis le formulaire</title>
                        </head>
                        <body>
                            <p style='font-size: 14px; color: red;'>Un message a été envoyé depuis le formulaire du Caméo</p>
                            <p>Auteur: {$nom} {$prenom}</p>
                            <p>Adresse mail de contact: {$email}</p>
                            <p>Message: '{$message}'</p>
                        </body>
                    </html>";

    $mail->send();

    $confirm = new PHPMailer(true);
    $confirm->isSMTP();
    $confirm->Host       = 'mail.lecameo17.fr';
    $confirm->SMTPAuth   = true;
    $confirm->Username   = 'no-reply@lecameo17.fr';
    $confirm->Password   = MAIL_MDP;
    $confirm->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $confirm->Port       = 465;

    $confirm->isHTML(true);
    $confirm->CharSet = 'UTF-8';
    $confirm->setFrom('no-reply@lecameo17.fr', 'Le Caméo');
    $confirm->addAddress($email);
    $confirm->Subject = "Le Caméo a bien reçu votre message";
    $confirm->Body    = "
        <html>
            <head>
                <meta charset='UTF-8'>
                <title>Confirmation de réception de message</title>
            </head>
            <body style='background-color: #F5F5F5; padding: 20px;'>
                <table width='100%' cellspacing='0' cellpadding='0' align='center'>
                    <tr>
                        <td align='center'>
                            <table width='600' cellspacing='0' cellpadding='0' style='background-color: #ffdfb7; padding: 20px; font-family: Arial, sans-serif; color: #333; border: solid 2px #000000'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://www.lecameo17.fr/uploads/logo_banner_rouge.png' alt='Logo du Caméo' style='width:150px; margin-bottom:20px;' />
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <p>Bonjour <b>{$prenom}</b>,</p>
                                        <p>Le Caméo a bien reçu votre message !</p>
                                        <p>L'équipe du café s'emploie à répondre à votre demande le plus rapidement possible.</p>
                                        <br>
                                        <p>Votre message:</p>
                                        <p>{$message}</p>
                                        <hr>
                                        <p style='font-size: 12px; color: #888;'>Le Caméo est ouvert du mercredi au samedi de 10h à 18h30 et le dimanche de 10h à 18h.</p>
                                        <p style='font-size: 12px; color: #888;'>Pour toutes questions, n'hésitez à contacter le café par mail: lecameo17@gmail.com ou par messagerie sur Instagram ou Facebook @lecameo.17.</p>
                                        <p style='font-size: 12px; color: #888;'>À très vite autour d'une tasse de thé 🫖 au Caméo ! 🍪🥧🍰</p>
                                    </td>
                                    <tr>
                                        <td align='center'>
                                            <img src='https://www.lecameo17.fr/uploads/icone_rouge.png' alt='Logo du Caméo' style='width:60px; margin-top:10px;' />
                                        </td>
                                    </tr>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </body>
        </html>";

    $confirm->send();

    http_response_code(200);
    echo json_encode(["success" => true]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Erreur d'envoi : {$e->getMessage()}"]);
}