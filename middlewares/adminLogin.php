<?php

Header("Access-Control-Allow-Origin: http://localhost:5173");
Header("Access-Control-Allow-Credentials: true");
Header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
Header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();}

require_once __DIR__ . '/../config-dev.php';
require_once __DIR__ . '/../config/database.php';

$db = new Database();
$pdo = $db->getConnection();

use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

$secret_key = JWT_SECRET_KEY;
$issuer_claim = JWT_ISSUER;
$audience_claim = JWT_AUDIENCE;

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->lastname) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(["message" => "Données manquantes."]);
    exit();
}

$lastname = $data->lastname;
$password = $data->password;

$stmt = $pdo->prepare("SELECT * FROM users WHERE lastname = :lastname");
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
    $issuer_claim = JWT_ISSUER;
    $audience_claim = JWT_AUDIENCE; 
    $issuedat_claim = time(); 
    $notbefore_claim = $issuedat_claim; 
    $expire_claim = $issuedat_claim + 7200; 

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
    http_response_code(401);
    echo json_encode(["message" => "Identifiants invalides."]);
}
?>