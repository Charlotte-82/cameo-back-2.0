<?php
declare(strict_types=1);

class ParentController {

    /**
     * Envoie une réponse JSON + header HTTP correct
     */
    protected function json(array $data, int $status = 200): void {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }

    /**
     * Envoie une erreur JSON
     */
    protected function error(string $message, int $status): void {
        $this->json(['error' => $message], $status);
    }

    /**
     * Récupère le body JSON
     */
    protected function getJsonBody(): ?array {
        $raw = file_get_contents('php://input');

        if (!$raw) {
            $this->error("Requête JSON vide.", 400);
            return null;
        }

        $data = json_decode($raw, true);

        if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
            $this->error("JSON invalide : " . json_last_error_msg(), 400);
            return null;
        }

        return $data;
    }
}
