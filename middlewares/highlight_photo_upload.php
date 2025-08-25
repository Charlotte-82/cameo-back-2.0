<?php
$uploadDir = __DIR__ . '/../uploads/highlight/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(["error" => "Aucun fichier reçu ou erreur upload"]);
    exit;
}

$fileTmp = $_FILES['photo']['tmp_name'];
$fileName = basename($_FILES['photo']['name']);

$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
$allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

if (!in_array($ext, $allowedExt)) {
    http_response_code(400);
    echo json_encode(["error" => "Format de fichier non autorisé"]);
    exit;
}

$newFileName = uniqid("highlight_", true) . "." . $ext;
$destPath = $uploadDir . $newFileName;

if (!move_uploaded_file($fileTmp, $destPath)) {
    http_response_code(500);
    echo json_encode(["error" => "Impossible de sauvegarder le fichier"]);
    exit;
}

$publicUrl = "/uploads/highlight/" . $newFileName;

header("Content-Type: application/json");
echo json_encode([
    "filename" => $newFileName,
    "url" => $publicUrl
]);
