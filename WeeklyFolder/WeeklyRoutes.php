<?php
declare(strict_types=1);

/**
 * WeeklyRoutes.php
 * * Ce fichier sert de routeur spécifique pour l'entité Weekly.
 * Il intercepte les requêtes HTTP, vérifie la validité de la connexion DB,
 * et redirige vers la méthode appropriée du WeeklyController.
 */

require_once __DIR__ . '/WeeklyController.php';

$id = isset($segments[2]) ? (int)$segments[2] : null;

$method = $_SERVER['REQUEST_METHOD'];

/**
 * Vérification de la connexion à la base de données.
 * Assure que l'objet $db (PDO) est disponible pour le contrôleur.
 */
if (!isset($db) && isset($conn)) {
    $db = $conn;
}

if (!isset($db) || !$db instanceof PDO) {
    http_response_code(500);
    echo json_encode(['error' => 'Pas de connexion à la base de données']);
    exit;
}

$controller = new WeeklyController($db);

/**
 * Requêtes selon la méthode HTTP
 */
switch ($method) {
    
    case 'GET':
        $controller->show();
        break;
    case 'POST':
        $controller->update();
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => "Méthode non autorisée"]);
        break;
}