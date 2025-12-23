<?php
declare(strict_types=1);

/**
 * Routeur spécifique pour les réservations.
 * Ce fichier analyse la requête HTTP, extrait les paramètres et appelle les méthodes du contrôleur.
 */

require_once __DIR__ . '/BookingController.php';

/**
 * Vérification de la connexion à la base de données.
 */

if (!isset($db) && isset($conn)) {
    $db = $conn;
}
if (!isset($db) || !$db instanceof PDO) {
    http_response_code(500);
    echo json_encode(['error' => 'Pas de connexion à la base de données']);
    exit;
}

/**
 * Initialisation du contrôleur.
 */

$controller = new BookingController($db);

/**
 * Analyse de l'URL et extraction des identifiants (IDs).
 * L'URL est découpée en segments. 
 */

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = array_values(array_filter(explode('/', $uri)));

$client   = $segments[2] ?? null;
$activity = $segments[3] ?? null;

if ($client !== null && !is_numeric($client)) $client = null;
if ($activity !== null && !is_numeric($activity)) $activity = null;

if (is_numeric($client))   $client   = (int)$client;
if (is_numeric($activity)) $activity = (int)$activity;

/**
 * Récupération et décodage du corps de la requête (JSON).
 */

$input = null;
$raw = file_get_contents('php://input');
if ($raw !== false && strlen($raw) > 0) {
    $input = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode(['error' => 'Le contenu JSON est invalide']);
        exit;
    }
}

/**
 * Redirection selon la méthode HTTP utilisée.
 */

try {
    switch ($method) {

        /**
         * GET : Lecture des données.
         * - Si deux IDs sont présents : affiche une réservation spécifique.
         * - Si un paramètre 'client' ou 'activity' est présent : filtre par client ou par activité.
         * - Sinon : affiche la liste complète.
         */
    case 'GET':
        if ($client !== null && $activity !== null) {
            $controller->show($client, $activity);

        } else {
            $clientQ   = $_GET['client']   ?? null;
            $activityQ = $_GET['activity'] ?? null;

        if ($clientQ !== null) {
            $controller->listByClient((int)$clientQ);

        } elseif ($activityQ !== null) {
            $controller->listByActivity((int)$activityQ);

        } else {
            $controller->list();
        }
    }
    break;

    /**
     * POST : Création d'une nouvelle réservation.
     */
    case 'POST':
        $controller->create($input);
        break;

    /**
     * PUT / PATCH : Mise à jour d'une réservation existante.
     * Nécessite obligatoirement des IDs dans l'URL.
     */
    case 'PUT':
    case 'PATCH':
        if ($client === null || $activity === null) {
            http_response_code(400);
            echo json_encode(['error' => 'Mise à jour impossible, un des deux IDs est manquant']);
            exit;
        }
        $controller->update($client, $activity);
    break;

    /**
     * DELETE : Suppression d'une réservation.
     * Nécessite obligatoirement des IDs dans l'URL.
     */
    case 'DELETE':
        if ($client === null || $activity === null) {
            http_response_code(400);
            echo json_encode(['error' => 'Suppression impossible, un des deux IDs est manquant']);
            exit;
        }
        $controller->delete($client, $activity);
    break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Méthode non autorisée']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
