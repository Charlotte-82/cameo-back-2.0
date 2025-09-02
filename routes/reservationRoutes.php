<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../services/reservationService.php';
require_once __DIR__ . '/../controllers/reservationController.php';

$method = $_SERVER['REQUEST_METHOD'];
$body = json_decode(file_get_contents("php://input"), true) ?? [];

$requestUri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));

$reservationsIndex = array_search('reservations', $requestUri);

$path = array_slice($requestUri, $reservationsIndex + 1);

$params = ['id' => null, 'user_id' => null];

if (isset($path[0])) {
    if ($path[0] === 'by-user' && isset($path[1])) {
        $params['user_id'] = $path[1];
    } else {
        $params['id'] = $path[0];
    }
}

$db = (new Database())->getConnection();
$reservationService = new ReservationService($db);
$userService = new UserService($db);
$mailService = new Mailservice();
$controller = new ReservationController($reservationService, $userService, $mailService);

$controller->handleRequest($method, $params, $body);

?>