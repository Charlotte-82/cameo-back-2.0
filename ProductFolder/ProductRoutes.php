<?php
declare(strict_types=1);

/**
 * Routeur spécifique pour les produits.
 * Ce fichier analyse la requête HTTP, extrait les paramètres et appelle les méthodes du contrôleur.
 */

require_once __DIR__ . '/ProductController.php';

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

$controller = new ProductController($db);

/**
 * Analyse de l'URL et extraction de l'identifiant (ID).
 * L'URL est découpée en segments. 
 */

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = array_values(array_filter(explode('/', $uri)));

$id = null;
if (isset($segments[2]) && is_numeric($segments[2])) {
    $id = (int)$segments[2];
} elseif (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
}

/**
 * Récupération et décodage du corps de la requête (JSON).
 * Si c'est du FormData (POST), on utilise $_POST.
 * Sinon (JSON classique), on garde php://input.
 */

$input = [];
// $raw = file_get_contents('php://input');
// if ($raw !== false && strlen($raw) > 0) {
//     $input = json_decode($raw, true);
//     if (json_last_error() !== JSON_ERROR_NONE) {
//         http_response_code(400);
//         echo json_encode(['error' => 'Le contenu JSON est invalide']);
//         exit;
//     }
// }

if (!empty($_POST)) {
    $input = $_POST;
} else {
    // 2. Sinon, on regarde si on a reçu du JSON
    $raw = file_get_contents('php://input');
    if ($raw !== false && strlen($raw) > 0) {
        $input = json_decode($raw, true) ?? [];
    }
}

// Détection de la méthode simulée (PUT via POST)
if ($method === 'POST' && isset($input['_method']) && $input['_method'] === 'PUT') {
    $method = 'PUT';
}

if ($method !== 'GET' && $input === null && empty($_FILES)) {
    http_response_code(400);
    echo json_encode(['error' => 'Requête vide ou format non supporté']);
    exit;
}

/**
 * Redirection selon la méthode HTTP utilisée.
 */

try {
    switch ($method) {

        /**
         * GET : Lecture des données.
         * - Si un ID est présent : affiche un produit spécifique.
         * - Si un paramètre 'type' est présent : filtre par catégorie.
         * - Sinon : affiche la liste complète.
         */
        case 'GET':
            if ($id !== null) {
                $controller->show((int)$id);
            } else {
                $type = $_GET['type'] ?? null;
                if ($type !== null) {
                    $controller->listByType((string)$type);
                } else {
                    $controller->list();
                }
            }
            break;

        /**
         * POST : Création d'un nouveau produit.
         */
        case 'POST':
            $controller->create($input);
            break;

        /**
         * PUT / PATCH : Mise à jour d'un produit existant.
         * Nécessite obligatoirement un ID dans l'URL.
         */
        case 'PUT':
        case 'PATCH':
            if ($id === null) {
                http_response_code(400);
                echo json_encode(['error' => 'Mise à jour impossible, ID manquant']);
                exit;
            }
            $controller->update((int)$id, $input);
            break;

        /**
         * DELETE : Suppression d'un produit.
         * Nécessite obligatoirement un ID dans l'URL.
         */
        case 'DELETE':
            if ($id === null) {
                http_response_code(400);
                echo json_encode(['error' => 'Suppression impossible, ID manquant']);
                exit;
            }
            $controller->delete((int)$id);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}