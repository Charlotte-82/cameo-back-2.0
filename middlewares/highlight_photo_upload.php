<?php
// Configuration du dossier d'upload
$uploadDir = __DIR__ . '/../uploads/highlight/';

// Création du dossier si inexistant
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Vérifier si un fichier est envoyé
if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(["error" => "Aucun fichier reçu ou erreur upload"]);
    exit;
}

$fileTmp = $_FILES['photo']['tmp_name'];
$fileName = basename($_FILES['photo']['name']);

// Sécurisation du nom de fichier
$ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
$allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

if (!in_array($ext, $allowedExt)) {
    http_response_code(400);
    echo json_encode(["error" => "Format de fichier non autorisé"]);
    exit;
}

// Nom unique pour éviter les conflits
$newFileName = uniqid("highlight_", true) . "." . $ext;
$destPath = $uploadDir . $newFileName;

// Déplacement du fichier
if (!move_uploaded_file($fileTmp, $destPath)) {
    http_response_code(500);
    echo json_encode(["error" => "Impossible de sauvegarder le fichier"]);
    exit;
}

// URL publique (à adapter selon ton domaine)
$publicUrl = "/uploads/highlight/" . $newFileName;

header("Content-Type: application/json");
echo json_encode([
    "filename" => $newFileName,
    "url" => $publicUrl
]);
