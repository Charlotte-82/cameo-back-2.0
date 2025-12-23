<?php
declare(strict_types=1);

/**
 * Routeur spécifique pour le contenu des collections.
 * Ce fichier analyse la requête HTTP, extrait les paramètres et appelle les méthodes du contrôleur.
 */

require_once __DIR__ . '/ContainController.php';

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

$controller = new ContainController($db);

/**
 * Analyse de l'URL et extraction des identifiants (IDs).
 * L'URL est découpée en segments. 
 */

$method   = $_SERVER['REQUEST_METHOD'];
$uri      = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$segments = array_values(array_filter(explode('/', $uri)));

$product    = $segments[2] ?? null;
$collection = $segments[3] ?? null;

if ($product !== null && is_numeric($product)) $product = (int)$product;
else $product = null;

if ($collection !== null && is_numeric($collection)) $collection = (int)$collection;
else $collection = null;

/**
 * Récupération et décodage du corps de la requête (JSON).
 */

$raw = file_get_contents('php://input');
$input = null;
if ($raw !== false && strlen($raw) > 0) {
    $input = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode(['error' => 'JSON invalide']);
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
         * - Si deux IDs sont présents : affiche le contenu d'une collection spécifique.
         * - Si un paramètre 'product' ou 'collection' est présent : filtre par produit ou collection.
         * - Sinon : affiche la liste complète.
         */
        case 'GET':
            if ($product !== null && $collection !== null) {
                $controller->show($product, $collection);

            } else {
                $productQ    = $_GET['product']    ?? null;
                $collectionQ = $_GET['collection'] ?? null;

                if ($productQ !== null) {
                    $controller->listByProduct((int)$productQ);

                } elseif ($collectionQ !== null) {
                    $controller->listByCollection((int)$collectionQ);

                } else {
                    $controller->list();
                }
            }
            break;

        /**
         * POST : Création d'un nouveau contenu de collection.
         */
        case 'POST':
            $controller->create();
            break;

         /**
         * DELETE : Suppression du contenu d'une collection.
         */
        case 'DELETE':
            if ($product === null || $collection === null) {
                http_response_code(400);
                echo json_encode(['error' => 'product et collection sont requis']);
                exit;
            }
            $controller->delete($product, $collection);
            break;

        default:
            http_response_code(405);
            echo json_encode(['error' => 'Méthode non autorisée']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
