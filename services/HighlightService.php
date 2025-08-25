<?php
class HighlightService {
    private PDO $db;
    private string $uploadDir;

    public function __construct(PDO $db) {
        $this->db = $db;
        $this->uploadDir = __DIR__ . '/../uploads/highlight/';
        if (!is_dir($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }

    public function saveFile(array $file): ?string {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        if (!in_array($ext, $allowedExt)) {
            return null;
        }

        $uniqueFilename = uniqid('highlight_', true) . '.' . $ext;
        $destination = $this->uploadDir . $uniqueFilename;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $uniqueFilename;
        }
        return null;
    }

    public function getUpcomingItems(): array {
        $stmtEvents = $this->db->query("
            SELECT id_event AS id_event, title, contributor, description, start_date, end_date, places, price
            FROM event 
            WHERE start_date > NOW()
            ORDER BY start_date ASC
        ");
        $events = $stmtEvents->fetchAll(PDO::FETCH_ASSOC);
        foreach ($events as &$e) {
            $e['type'] = 'event';
        }

        $stmtWorkshops = $this->db->query("
            SELECT id_workshop AS id_workshop, title, contributor, date, places, description, duration, price
            FROM workshop 
            WHERE date > NOW()
            ORDER BY date ASC
        ");
        $workshops = $stmtWorkshops->fetchAll(PDO::FETCH_ASSOC);
        foreach ($workshops as &$w) {
            $w['type'] = 'workshop';
        }

        return array_merge($events, $workshops);
    }

    public function getFeaturedItem(): ?array {
    $stmt = $this->db->query("SELECT * FROM homepage_highlight LIMIT 1");
    $highlight = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$highlight) {
        return null;
    }

    $type = $highlight['type'];
    $relatedId = $highlight['related_id'];
    $content = null;
    if ($type === 'event') {
        $stmtContent = $this->db->prepare("SELECT * FROM event WHERE id_event = ?");
        $stmtContent->execute([$relatedId]);
        $content = $stmtContent->fetch(PDO::FETCH_ASSOC);
    } elseif ($type === 'workshop') {
        $stmtContent = $this->db->prepare("SELECT * FROM workshop WHERE id_workshop = ?");
        $stmtContent->execute([$relatedId]);
        $content = $stmtContent->fetch(PDO::FETCH_ASSOC);
    }

    if ($content) {
        return array_merge($highlight, $content);
    }

    return $highlight;
}
    
    
    // : ?array {
    //     $stmt = $this->db->query("SELECT type, related_id, photo_filename FROM homepage_highlight LIMIT 1");
    //     $result = $stmt->fetch(PDO::FETCH_ASSOC);
    //     return $result ?: null;
    // }

    public function updateFeaturedItem(string $type, int $relatedId, ?string $photoFilename): void {
        $stmt = $this->db->prepare("
            REPLACE INTO homepage_highlight (id, type, related_id, photo_filename) 
            VALUES (1, :type, :related_id, :photo_filename)
        ");
        if ($relatedId <= 0) {
            throw new InvalidArgumentException("relatedId invalide : $relatedId");
        }
        $stmt->execute([
            ':type' => $type,
            ':related_id' => $relatedId,
            ':photo_filename' => $photoFilename,
        ]);
    }

    public function create(array $data, array $files = []): array {
        if (empty($files['photo'])) {
            return ['error' => 'Photo obligatoire'];
        }

        $photoFilename = $this->saveFile($files['photo']);
        if (!$photoFilename) {
            return ['error' => 'Échec upload photo'];
        }

        $stmt = $this->db->prepare("
            INSERT INTO highlight (photo_filename, title, description)
            VALUES (:photo, :title, :description)
        ");
        $stmt->execute([
            ':photo' => $photoFilename,
            ':title' => $data['title'] ?? '',
            ':description' => $data['description'] ?? ''
        ]);

        return ['id' => (int)$this->db->lastInsertId()];
    }
}
