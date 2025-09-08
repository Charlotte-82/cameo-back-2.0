<?php
require_once __DIR__ . '/../vendor/autoload.php';
// require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../config-dev.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class MailService {

    public function sendEmail(string $to, string $subject, string $body): bool {
        $mail = new PHPMailer(true);

        try {
           
            $mail->isSMTP();
            $mail->CharSet = 'UTF-8';
            $mail->Host = 'mail.lecameo17.fr'; 
            $mail->SMTPAuth = true;
            $mail->Username = 'no-reply@lecameo17.fr'; 
            $mail->Password = MAIL_MDP; 
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            $mail->setFrom('no-reply@lecameo17.fr', 'Le Caméo');
            $mail->addAddress($to); 
            
            $mail->isHTML(true); 
            $mail->Subject = $subject;
            $mail->Body = $body;

            $mail->send();
            return true;
        } catch (Exception $e) {
            error_log("L'envoi de mail a échoué. Erreur: {$mail->ErrorInfo}");
            return false;
        }
    }
}
