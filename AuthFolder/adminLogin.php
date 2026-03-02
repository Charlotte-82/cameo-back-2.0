<?php

Header("Access-Control-Allow-Origin: http://localhost:5173/");
Header("Access-Control-Allow-Credentials: true");
Header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
Header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();}

require_once __DIR__ . '/../dev config/config-dev.php';
require_once __DIR__ . '/../config/database.php';

$db = new Database();
$pdo = $db->getConnection();

use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

$secret_key = JWT_SECRET_KEY;
$issuer_claim = JWT_ISSUER;
$audience_claim = JWT_AUDIENCE;

$data = json_decode(file_get_contents("php://input"));

if (!isset($data->name) || !isset($data->password)) {
    http_response_code(400);
    echo json_encode(["message" => "Données manquantes."]);
    exit();
}

$name = $data->name;
$password = $data->password;

$stmt = $pdo->prepare("SELECT * FROM admin WHERE name = :name LIMIT 1");
$stmt->bindParam(':name', $name);
$stmt->execute();
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    http_response_code(401);
    echo json_encode(["message" => "Identifiants invalides (nom inconnu)."]);
    exit();
}

if (password_verify($password, $admin['password'])) {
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
            "id" => $admin['id'],
            "name" => $admin['name']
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
    echo json_encode(["message" => "Identifiants invalides (mauvais mot de passe)."]);
}
?>