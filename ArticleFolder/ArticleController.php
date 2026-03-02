<?php
declare(strict_types=1);

require_once __DIR__ . '/Article.php';
require_once __DIR__ . '/ArticleService.php';
require_once __DIR__ . '/../ParentFiles/ControllerParent.php';

class ArticleController extends ParentController {

    private ArticleService $service;

    public function __construct(PDO $db) {
        $this->service = new ArticleService($db);
    }

    /**
     * GET /article
     */
    public function list(): void {
        $articles = $this->service->getAllArticles();
        $this->json($this->serializeArray($articles));
    }

    /**
     * GET /article?author=xxx
     */
    public function listByAuthor(string $author): void {
        try {
            $articles = $this->service->getArticleByAuthor($author);
            $this->json($this->serializeArray($articles));
        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        }
    }

    /**
     * GET /article/{id}
     */
    public function show(int $id): void {
        $article = $this->service->getArticleById($id);

        if (!$article) {
            $this->error("Article introuvable.", 404);
            return;
        }

        $this->json($this->serialize($article));
    }

    /**
     * POST /article
     * Création d’un article
     */
    public function create(): void {

        $data = $this->getJsonBody();
        if (!$data) {
            return;
        }

        try {
            $article = new Article([
                'id_article'        => 0,
                'article_title'     => $data['title'] ?? null,
                'article_content'   => $data['content'] ?? null,
                'article_author'    => $data['author'] ?? null,
                'article_date'      => $data['date'] ?? null,
                'article_image'     => $data['cover_image'] ?? null,
                'article_tags'      => $data['tags'] ?? null,
            ]);

            $id = $this->service->create($article);

            http_response_code(201);
            $this->json(['message' => "Article créé.", 'id' => $id]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * PUT /article/{id}
     */
    public function update(int $id): void {
        $data = $this->getJsonBody();
        if (!$data) {
            return;
        }

        $existing = $this->service->getArticleById($id);
        if (!$existing) {
            $this->error("Article introuvable.", 404);
            return;
        }

        try {
            $article = new Article([
                'id_article'          => $id,
                'article_title'       => $data['title'] ?? $existing->getArticleTitle(),
                'article_content'     => $data['content'] ?? $existing->getArticleContent(),
                'article_author'      => $data['author'] ?? $existing->getArticleAuthor(),
                'article_date'        => $data['date'] ?? $existing->getArticleDate()->format('Y-m-d H:i:s'),
                'article_image'       => $data['cover_image'] ?? $existing->getArticleImage(),
                'article_tags'       => $data['tags'] ?? $existing->getArticleTags(),
            ]);

            $this->service->update($article);
            $this->json(['message' => "Article mis à jour.", 'id' => $id]);

        } catch (InvalidArgumentException $e) {
            $this->error($e->getMessage(), 400);
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }

    /**
     * DELETE /article/{id}
     */
    public function delete(int $id): void {
        $existing = $this->service->getArticleById($id);

        if (!$existing) {
            $this->error("Article introuvable.", 404);
            return;
        }

        $this->service->delete($id);
        http_response_code(204);
    }

    /**
     * SERIALIZATION
     */
    private function serialize(Article $ar): array {
        return [
            'id'           => $ar->getArticleId(),
            'title'        => $ar->getArticleTitle(),
            'content'      => $ar->getArticleContent(),
            'author'       => $ar->getArticleAuthor(),
            'date'         => $ar->getArticleDate()->format('Y-m-d H:i:s'),
            'cover_image'  => $ar->getArticleImage(),
            'tags'         => $ar->getArticleTags(),
        ];
    }

    private function serializeArray(array $articles): array {
        return array_map(fn(Article $ar) => $this->serialize($ar), $articles);
    }
}
