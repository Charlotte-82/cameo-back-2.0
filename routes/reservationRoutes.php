<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/reservationService.php';
require_once __DIR__ . '/../controllers/reservationController.php';

// Récupération de la méthode de la requête et des données POST
$method = $_SERVER['REQUEST_METHOD'];
$body = json_decode(file_get_contents("php://input"), true) ?? [];

// Récupération de l'URI et extraction des parties du chemin
$requestUri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));

// Trouver la position de 'reservations' dans l'URI
$reservationsIndex = array_search('reservations', $requestUri);

// Extraire les parties pertinentes de l'URL à partir de 'reservations'
$path = array_slice($requestUri, $reservationsIndex + 1);

// Initialisation des paramètres avec des valeurs par défaut
$params = ['id' => null, 'user_id' => null];

// Logique de routage pour déterminer les paramètres
if (isset($path[0])) {
    if ($path[0] === 'by-user' && isset($path[1])) {
        // Cas : /reservations/by-user/{id}
        $params['user_id'] = $path[1];
    } else {
        // Cas : /reservations/{id}
        $params['id'] = $path[0];
    }
}

// Initialisation de la base de données et du contrôleur
$db = (new Database())->getConnection();
$reservationService = new ReservationService($db);
$controller = new ReservationController($reservationService);

// Appel du contrôleur avec les paramètres corrects
// Note : Le contrôleur doit être mis à jour pour gérer le paramètre 'user_id'
$controller->handleRequest($method, $params, $body);

?>