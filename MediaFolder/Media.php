<?php
/**
 * Classe Media.
 * Représente les images ou les vidéos utilisées pour illustrer la page d'accueil.
 * Gère les données liées aux médias.
 * Manipule les données provenant de la table MEDIA de la base de données (pas les images de gâteaux entiers gérés par la table PRODUCT).
 */

class Media {
    private int $id;
    private ?string $name;
    private ?string $url;
    private bool $featured;
    private bool $iweekly;
    private bool $vweekly;
    private ?string $youtube;

/**
 * Constructeur du modèle Media.
 * @throws InvalidArgumentException si les champs obligatoires sont manquants.
 */

    public function __construct(array $data) {
        $this->id = $data['id_media'] ?? 0;
        $this->name = $data['media_name'] ?? null;
        $this->url = $data['image_url'] ?? null;
        $this->featured = isset($data['image_featured']) ? (bool)$data['image_featured'] : false;
        $this->iweekly = isset($data['image_weekly']) ? (bool)$data['image_weekly'] : false;
        $this->vweekly = isset($data['video_weekly']) ? (bool)$data['video_weekly'] : false;
        $this->youtube = $data['youtube_url'] ?? null;
    }

/**
 * Getters que le service puisse faire des comparaisons.
 */

    public function getMediaId(): int {
        return $this->id;
    }

    public function getMediaName(): ?string {
        return $this->name;
    }

    public function getImageUrl(): ?string {
        return $this->url;
    }

    public function getImageFeatured() : bool {
        return $this->featured;
    }

    public function getImageWeekly() : bool {
        return $this->iweekly;
    }

    public function getVideoWeekly() : bool {
        return $this->vweekly;
    }

    public function getYoutubeUrl() : ?string {
        return $this->youtube;
    }
}

?>