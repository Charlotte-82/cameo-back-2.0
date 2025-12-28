<?php

declare(strict_types=1);

require_once __DIR__ . '/Media.php';
require_once __DIR__ . '/MediaService.php';
require_once __DIR__ . '/../ParentFiles/ControllerParent.php';

class MediaController extends ParentController {

    private MediaService $service;

    public function __construct(PDO $db) {
        $this->service = new MediaService($db);
    }

    /**
     * GET /media
     */
    public function list(): void {
        $images = $this->service->getAllImages();
        $this->json($this->serializeArray($images));
    }

    /**
     * GET /media?name=xxx
     */
    public function listByName(string $name): void {
        $image = $this->service->getMediaByName($name);
        if (!$image) {
            $this->error("Image introuvable.", 404);
            return;
        }
        $this->json($this->serialize($image));
    }
    
    /**
     * GET /media/{id}
     */
    public function show(int $id): void {
        $image = $this->service->getMediaById($id);

        if (!$image) {
            $this->error("Image introuvable.", 404);
            return;
        }

        $this->json($this->serialize($image));
    }

    /**
 * GET /media/featured
 */
public function showFeatured(): void {
    $image = $this->service->getImageByFeatured();

    if (!$image) {
        $this->error("Aucune image mise en avant.", 404);
        return;
    }

    $this->json($this->serialize($image));
}

/**
 * GET /media/weekly
 */
public function showWeekly(): void {
    $image = $this->service->getImageByWeekly();

    if (!$image) {
        $this->error("Aucune pâtisserie de la semaine sélectionnée.", 404);
        return;
    }

    $this->json($this->serialize($image));
}

/**
 * GET /media?video=weekly
 */
public function showWeeklyVideo(): void
{
    $video = $this->service->getVideoByWeekly();

    if (!$video) {
        $this->error("Aucune vidéo de la semaine.", 404);
        return;
    }

    $this->json($this->serialize($video));
}


/**
 * PATCH /media/{id}
 */
    public function makeStatus(int $id): void {
        $raw = file_get_contents("php://input");
        $data = json_decode($raw, true);

        if (!$data) {
            $this->error("Données manquantes", 400);
            return;
        }

        if (isset($data['featured'])) {
            $column = 'image_featured';
        } elseif (isset($data['iweekly'])) {
            $column = 'image_weekly';
        } else {
            $this->error("Paramètre invalide", 400);
            return;
        }

        $success = $this->service->updateStatus($id, $column);

        if ($success) {
            $this->json(['message' => 'Statut mis à jour']);
        } else {
            $this->error("Erreur SQL", 500);
        }
    }


    /**
     * POST /media
     * Création d’une image
     */
    public function create(): void {
        $name = $_POST['name'] ?? null;
        $file = $_FILES['image'] ?? null;

        if (!$name || !$file) {
            $this->error("Nom ou fichier manquant.", 400);
            return;
        }

        try {
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

            if (!in_array($extension, $allowedExtensions)) {
                $this->error("Format de fichier non autorisé.", 400);
                return;
            }

            $newFileName = "img_" . uniqid() . "." . $extension;

            $uploadDir = __DIR__ . '/../uploads/highlight/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $destination = $uploadDir . $newFileName;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $image = new Media([
                    'media_name' => $name,
                    'image_url'  => $newFileName,
                ]);

                $id = $this->service->create($image);
                $this->json(['message' => "Image sécurisée et ajoutée.", 'id' => $id], 201);
            } else {
                throw new Exception("Erreur lors du déplacement du fichier.");
            }
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * POST /media/video
     * Gère le lien YouTube (écrase l'existant)
     */
    public function uploadVideo(): void {
        $name = $_POST['name'] ?? 'Vidéo hebdomadaire';
        $youtubeUrl = $_POST['youtube_url'] ?? null;

        if (!$youtubeUrl) {
            $this->error("URL YouTube manquante.", 400);
            return;
        }

        try {
            $media = new Media([
                'media_name'   => $name,
                'youtube_url'  => $youtubeUrl,
                'video_weekly' => true
            ]);

            $id = $this->service->saveUniqueVideo($media);
            $this->json(['message' => "Vidéo mise à jour.", 'id' => $id], 200);

        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }



    /**
     * DELETE /media/{id}
     */
    public function delete(int $id): void {
        $existing = $this->service->getMediaById($id);

        if (!$existing) {
            $this->error("Image introuvable.", 404);
            return;
        }

        $this->service->delete($id);
        http_response_code(204);
    }

    /**
     * SERIALIZATION
     */
    private function serialize(Media $i): array {
        return [
            ':id'       => $i->getMediaId(),
            ':name'     => $i->getMediaName(),
            ':url'      => $i->getImageUrl(),
            ':featured' => $i->getImageFeatured(),
            ':iweekly'  => $i->getImageWeekly(),
            ':vweekly'  => $i->getVideoWeekly(),
            ':youtube'  => $i->getYoutubeUrl(),
        ];
    }

    private function serializeArray(array $images): array {
        return array_map(fn(Media $i) => $this->serialize($i), $images);
    }
}
