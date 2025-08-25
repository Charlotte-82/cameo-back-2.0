<?php
class Media {
    public ?int $id_media;
    public string $photo_filename;
    public ?string $video_filename;
    public ?string $youtube_url;
    public string $type;
    public ?string $uploaded_at;

    public function __construct(array $data = []) {
        $this->id_media = $data['id_media'] ?? null;
        $this->photo_filename = $data['photo_filename'] ?? '';
        $this->video_filename = $data['video_filename'] ?? null;
        $this->youtube_url = $data['youtube_url'] ?? null;
        $this->type = $data['type'] ?? 'image';
        $this->uploaded_at = $data['uploaded_at'] ?? null;
    }
}
?>
