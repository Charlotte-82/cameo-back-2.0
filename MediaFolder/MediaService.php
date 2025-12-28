<?php
/**
 * MediaService
 *
 * Gère toutes les opérations liées aux images et aux vidéos de la page d'accueil.
 * Fournit des méthodes CRUD et utilise des transactions pour la création.
 */
class MediaService {

    private PDO $db;

    public function __construct(PDO $db) {
        $this->db = $db;
    }

    /**
     * Crée un média en base avec transaction.
     * @param Media $media
     * @return int ID du média créé
     * @throws Exception si une erreur survient
     */
    public function create(Media $media): int {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO MEDIA
                (media_name, image_url, image_featured, image_weekly, youtube_url, video_weekly)
                VALUES (:name, :url, :featured, :iweekly, :youtube, :vweekly)
            ");

            $stmt->execute([
                ':name'     => $media->getMediaName(),
                ':url'      => $media->getImageUrl(),
                ':featured' => $media->getImageFeatured(),
                ':iweekly'  => $media->getImageWeekly(),
                ':youtube'  => $media->getYoutubeUrl(),
                ':vweekly'  => $media->getVideoWeekly(),
            ]);

            $mediaId = (int)$this->db->lastInsertId();
            $this->db->commit();

            return $mediaId;
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    /**
     * Enregistre la vidéo unique (écrase l'existant pour qu'il n'y en ait qu'une)
     */
    public function saveUniqueVideo(Media $media): int {
    try {
        $this->db->beginTransaction();

        $stmtSearch = $this->db->prepare(
            "SELECT id_media FROM MEDIA WHERE youtube_url IS NOT NULL LIMIT 1"
        );
        $stmtSearch->execute();
        $existing = $stmtSearch->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            $stmtUpdate = $this->db->prepare("
                UPDATE MEDIA 
                SET media_name = :name,
                    youtube_url = :youtube,
                    video_weekly = 1
                WHERE id_media = :id
            ");
            $stmtUpdate->execute([
                ':name'    => $media->getMediaName(),
                ':youtube' => $media->getYoutubeUrl(),
                ':id'      => $existing['id_media']
            ]);

            $id = (int)$existing['id_media'];
        } else {
            $stmtInsert = $this->db->prepare("
                INSERT INTO MEDIA (media_name, youtube_url, video_weekly)
                VALUES (:name, :youtube, 1)
            ");
            $stmtInsert->execute([
                ':name'    => $media->getMediaName(),
                ':youtube' => $media->getYoutubeUrl()
            ]);

            $id = (int)$this->db->lastInsertId();
        }

        $this->db->commit();
        return $id;

    } catch (Exception $e) {
        if ($this->db->inTransaction()) {
            $this->db->rollBack();
        }
        throw $e;
    }
}

    /**
     * Modifie le statut featured ou weekly
     * @param integer $id
     * @param string $column
     * @return boolean
     */
   public function updateStatus(int $id, string $column): bool
{
    try {
        $this->db->beginTransaction();

        // On réinitialise uniquement la colonne concernée
        $this->db->exec("UPDATE MEDIA SET $column = 0");

        $stmt = $this->db->prepare(
            "UPDATE MEDIA SET $column = 1 WHERE id_media = :id"
        );
        $stmt->execute([':id' => $id]);

        $this->db->commit();
        return true;
    } catch (Exception $e) {
        $this->db->rollBack();
        return false;
    }
}


    /**
     * Supprime un média
     */
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM MEDIA WHERE id_media = :id");
        return $stmt->execute([
            ':id' => $id,
        ]);

    }

    /**
     * Récupère un media par ID
     */
    public function getMediaById(int $id): ?Media {
        $stmt = $this->db->prepare("SELECT * FROM MEDIA WHERE id_media = :id");
        $stmt->execute([
            ':id' => $id,
        ]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Media($data) : null;
    }

    /**
     * Récupère une média par nom
     */
    public function getMediaByName(string $name): ?Media { 
        $stmt = $this->db->prepare("SELECT * FROM MEDIA WHERE media_name = :name");
        $stmt->execute([':name' => $name]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Media($data) : null;
    }

     /**
     * Récupère une vidéo youtube
     */
    public function getYoutubeByUrl(string $youtube): ?Media { 
        $stmt = $this->db->prepare("SELECT * FROM MEDIA WHERE youtube_url IS NOT NULL");
        $stmt->execute([':youtube' => $youtube]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Media($data) : null;
    }

    /**
     * Récupère l'image qui illustre l'activité de la page d'accueil
     */
    public function getImageByFeatured(): ?Media { 
        $stmt = $this->db->prepare("SELECT * FROM MEDIA WHERE image_featured = 1 LIMIT 1");
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Media($data) : null;
    }

    /**
     * Récupère l'image qui illustre la pâtisserie de la semaine
     */
    public function getImageByWeekly(): ?Media { 
        $stmt = $this->db->prepare("SELECT * FROM MEDIA WHERE image_weekly = 1 LIMIT 1");
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Media($data) : null;
    }

     /**
     * Récupère la vidéo qui illustre la pâtisserie de la semaine
     */
    public function getVideoByWeekly(): ?Media { 
        $stmt = $this->db->prepare("SELECT * FROM MEDIA WHERE video_weekly = 1 LIMIT 1");
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? new Media($data) : null;
    }

    /**
     * Récupère toutes les images
     */
    public function getAllImages(): array {
        $stmt = $this->db->query("SELECT * FROM MEDIA WHERE image_url IS NOT NULL ORDER BY media_name ASC");
        $images = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $images[] = new Media($row);
        }
        return $images;
    }

}
?>