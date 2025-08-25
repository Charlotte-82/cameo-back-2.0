<?php

header("Access-Control-Allow-Origin: http://localhost:5173");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();}

require_once __DIR__ . '/../config/database.php';

$db = new Database();
$pdo = $db->getConnection();

use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

$secret_key = $_ENV['JWT_SECRET_KEY'];
$issuer_claim = $_ENV['JWT_ISSUER'];
$audience_claim = $_ENV['JWT_AUDIENCE'];

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->lastname) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(["message" => "Données manquantes."]);
    exit();
}

$lastname = $data->lastname;
$password = $data->password;

$stmt = $pdo->prepare("SELECT * FROM user WHERE lastname = :lastname");
$stmt->bindParam(':lastname', $lastname);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    http_response_code(401);
    echo json_encode(["message" => "Identifiants invalides."]);
    exit();
}

if (!$user['is_admin']) {
    http_response_code(403);
    echo json_encode(["message" => "Accès refusé."]);
    exit();
}

if ($user && password_verify($password, $user['password'])) {
    // Mot de passe correct, génère le token
    $issuer_claim = $_ENV['JWT_ISSUER']; // émetteur
    $audience_claim = $_ENV['JWT_AUDIENCE']; // destinataire
    $issuedat_claim = time(); // heure de création
    $notbefore_claim = $issuedat_claim; // ne peut être utilisé avant maintenant
    $expire_claim = $issuedat_claim + 7200; // 1 heure d'expiration

    $token = [
        "iss" => $issuer_claim,
        "aud" => $audience_claim,
        "iat" => $issuedat_claim,
        "nbf" => $notbefore_claim,
        "exp" => $expire_claim,
        "data" => [
            "id" => $user['id_user'],
            "lastname" => $user['lastname']
        ]
    ];

    http_response_code(200);
    $jwt = JWT::encode($token, $secret_key, 'HS256');
    echo json_encode([
        "message" => "Connexion réussie.",
        "jwt" => $jwt
    ]);
} else {
    http_response_code(401); // Non autorisé
    echo json_encode(["message" => "Identifiants invalides."]);
}
?>