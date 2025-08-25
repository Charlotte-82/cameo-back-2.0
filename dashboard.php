<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once 'vendor/autoload.php';
use \Firebase\JWT\JWT;
use \Firebase\JWT\Key;

$secret_key = "TA_CLE_SECRETE_TRES_FORTE_A_CHANGER";

// Récupère le token depuis le header Authorization
$authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

if (!empty($authHeader) && preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {
    $jwt = $matches[1];
    
    try {
        $decoded = JWT::decode($jwt, new Key($secret_key, 'HS256'));
        
        // Le token est valide, l'utilisateur est authentifié
        http_response_code(200);
        echo json_encode([
            "message" => "Accès au tableau de bord autorisé.",
            "user_data" => $decoded->data
        ]);

    } catch (Exception $e) {
        // Le token est invalide (expiré, signature incorrecte, etc.)
        http_response_code(401);
        echo json_encode(["message" => "Accès refusé. Token invalide ou expiré."]);
    }
} else {
    // Aucun token fourni
    http_response_code(401);
    echo json_encode(["message" => "Accès refusé. Token manquant."]);
}
?>