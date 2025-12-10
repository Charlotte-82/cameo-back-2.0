<?php
declare(strict_types=1);

require_once __DIR__ . '/Comment.php';
require_once __DIR__ . '/CommentService.php';
require_once __DIR__ . '/../ParentFiles/ParentController.php';

class CommentController extends ParentController {

    private CommentService $service;

    public function __construct(PDO $db) {
        $this->service = new CommentService($db);
    }

    /**
     * GET /comment
     */
    public function list(): void {
        $comments = $this->service->getAllComments();
        $this->json($this->serializeArray($comments));
    }

    /**
     * GET /comment?author=xxx
     */
    public function listByAuthor(int $client): void {
        try {
            $comments = $this->service->getCommentByAuthor($client);
            $this->json($this->serializeArray($comments));
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    /**
     * GET /comment/{id}
     */
    public function show(int $id): void {
        $comment = $this->service->getCommentById($id);

        if (!$comment) {
            $this->error("Commenaire introuvable.", 404);
            return;
        }

        $this->json($this->serialize($comment));
    }

    /**
     * POST /comment
     * Création d’un commentaire
     */
    public function create(): void {

        $data = $this->getJsonBody();
        if (!$data) {
            return;
        }

        try {
            $comment = new Comment([
                'id_comment'          => 0,
                'comment_content'       => $data['content'] ?? null,
                'comment_date'       => $data['date'] ?? null,
                'client_id'       => $data['client'] ?? null,
                'article_id'       => $data['article'] ?? null,
            ]);

            $id = $this->service->create($comment);

            http_response_code(201);
            $this->json(['message' => "Commentaire créé.", 'id' => $id]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * PUT /comment/{id}
     */
    public function update(int $id): void {
        $data = $this->getJsonBody();
        if (!$data) {
            return;
        }

        $existing = $this->service->getCommentById($id);
        if (!$existing) {
            $this->error("Commentaire introuvable.", 404);
            return;
        }

        try {
            $comment = new Comment([
                'id_comment'        => $id,
                'comment_content'   => $data['content'] ?? $existing->getCommentContent(),
                'comment_date'      => $data['date'] ?? $existing->getCommentDate(),
                'client_id'         => $data['client'] ?? $existing->getCommentAuthor(),
                'article_id'        => $data['article'] ?? $existing->getCommentArticle(),
            ]);

            $this->service->update($comment);
            $this->json(['message' => "Commentaire mis à jour.", 'id' => $id]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * DELETE /comment/{id}
     */
    public function delete(int $id): void {
        $existing = $this->service->getCommentById($id);

        if (!$existing) {
            $this->error("Commentaire introuvable.", 404);
            return;
        }

        $this->service->delete($id);
        http_response_code(204);
    }

    /**
     * SERIALIZATION
     */
    private function serialize(Comment $com): array {
        return [
            ':id'          => $com->getCommentId(),
            ':content'     => $com->getCommentContent(),
            'date'         => $com->getCommentDate(),
            'client'       => $com->getCommentAuthor(),
            'article'      => $com->getCommentArticle(), 
        ];
    }

    private function serializeArray(array $comments): array {
        return array_map(fn(Comment $com) => $this->serialize($com), $comments);
    }
}
