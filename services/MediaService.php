<?php
require_once __DIR__ . '/../models/Media.php';

class MediaService {
    private $db;
    private $uploadDir;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->uploadDir = __DIR__ . '/../uploads/';
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0755, true);
        }
    }

    private function saveFile(array $file): ?string {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    
    $uniqueFilename = uniqid('media_', true);
    
    if (!empty($extension)) {
        $uniqueFilename .= '.' . strtolower($extension);
    }
    
    $destination = $this->uploadDir . $uniqueFilename;
    
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        return $uniqueFilename;
    }
    
    return null;
}
    public function create(Media $media, array $files = []): array {
        if (empty($files['photo'])) {
            return ['error' => 'Photo obligatoire'];
        }
        $photoFilename = $this->saveFile($files['photo']);
        if (!$photoFilename) {
            return ['error' => 'Échec upload photo'];
        }

        $videoFilename = null;
        if (!empty($files['video'])) {
            $videoFilename = $this->saveFile($files['video']);
            if (!$videoFilename) {
                return ['error' => 'Échec upload vidéo'];
            }
        }

        $stmt = $this->db->prepare("
            INSERT INTO media (photo_filename, video_filename, youtube_url, type)
            VALUES (:photo, :video, :youtube, :type)
        ");
        $stmt->execute([
            ':photo' => $photoFilename,
            ':video' => $videoFilename,
            ':youtube' => $media->youtube_url,
            ':type' => $media->type,
        ]);

        return ['id' => (int)$this->db->lastInsertId()];
    }

    public function getAll(): array {
        $stmt = $this->db->query("SELECT * FROM media ORDER BY uploaded_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM media WHERE id_media = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    public function delete(int $id): array {
        // Optionnel: supprimer fichiers uploadés du serveur
        $media = $this->getById($id);
        if ($media) {
            if ($media['photo_filename']) {
                @unlink($this->uploadDir . $media['photo_filename']);
            }
            if ($media['video_filename']) {
                @unlink($this->uploadDir . $media['video_filename']);
            }
        }

        $stmt = $this->db->prepare("DELETE FROM media WHERE id_media = ?");
        $stmt->execute([$id]);
        return ['deleted' => $stmt->rowCount()];
    }

    public function getMostRecent(): ?array {
    $stmt = $this->db->query("SELECT * FROM media ORDER BY id_media DESC LIMIT 1");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ?: null;
}

}
?>