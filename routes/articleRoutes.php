<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/articleController.php';

$db = (new Database())->getConnection();
$controller = new ArticleController(new ArticleService($db));

$method = $_SERVER['REQUEST_METHOD'];
$body = json_decode(file_get_contents("php://input"), true) ?? [];
$params = $_GET;

$controller->handleRequest($method, $params, $body);
?>