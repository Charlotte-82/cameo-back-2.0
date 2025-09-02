<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once 'config-dev.php';
require_once 'vendor/autoload.php';
use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

$secret_key = JWT_SECRET_KEY;

$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

if (!empty($authHeader) && preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
    $jwt = $matches[1];
    
    try {
        $decoded = JWT::decode($jwt, new Key($secret_key, 'HS256'));
        
        http_response_code(200);
        echo json_encode([
            "message" => "Accès au tableau de bord autorisé.",
            "user_data" => $decoded->data
        ]);

    } catch (Exception $e) {
        http_response_code(401);
        echo json_encode(["message" => "Accès refusé. Token invalide ou expiré."]);
    }
} else {
    http_response_code(401);
    echo json_encode(["message" => "Accès refusé. Token manquant."]);
}
?>