<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php'; // adapte le chemin si besoin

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

    // ⚙️ Configuration SMTP
    $mail->isSMTP();
    $mail->Host       = 'mail.lecameo17.fr'; 
    $mail->SMTPAuth   = true;
    $mail->Username   = 'no-reply@lecameo17.fr';
    $mail->Password   = MAIL_MDP; // ⚠️ utilise un mot de passe d'application si Gmail
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 465;

    // 1️⃣ Mail au Caméo
    $mail->setFrom($email, "$prenom $nom");
    $mail->addAddress('lecameo17@gmail.com');
    $mail->Subject = "Nouveau message depuis le formulaire Caméo";
    $mail->Body    = "Nom: $nom\nPrénom: $prenom\nEmail: $email\n\nMessage:\n$message";

    $mail->send();

    // 2️⃣ Mail de confirmation à l’utilisateur
    $confirm = new PHPMailer(true);
    $confirm->isSMTP();
    $confirm->Host       = 'mail.lecameo17.fr';
    $confirm->SMTPAuth   = true;
    $confirm->Username   = 'no-reply@lecameo17.fr';
    $confirm->Password   = MAIL_MDP;
    $confirm->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $confirm->Port       = 465;

    $confirm->setFrom('no-reply@lecameo17.fr', 'Le Caméo');
    $confirm->addAddress($email);
    $confirm->Subject = "Nous avons bien reçu votre message";
    $confirm->Body    = "Bonjour $prenom $nom,\n\nNous avons bien reçu votre demande et nous nous employons à y apporter une réponse dès que possible.\n\nL'équipe du Caméo";

    $confirm->send();

    http_response_code(200);
    echo json_encode(["success" => true]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Erreur d'envoi : {$e->getMessage()}"]);
}
