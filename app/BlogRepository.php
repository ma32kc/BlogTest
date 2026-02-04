<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * Data access layer for blog entities.
 */
final class BlogRepository
{
    /**
     * @param PDO $pdo
     */
    public function __construct(private PDO $pdo)
    {
    }

    /**
     * @return array<int, array{
     *   id:int,
     *   name:string,
     *   description:string,
     *   slug:string,
     *   post_count:int
     * }>
     */
    public function getCategoriesWithPosts(): array
    {
        $stmt = $this->pdo->query(
            "SELECT c.id, c.name, c.description, c.slug,
                    (SELECT COUNT(*) FROM post_categories pc WHERE pc.category_id = c.id) AS post_count
             FROM categories c
             HAVING post_count > 0
             ORDER BY c.name"
        );

        return $stmt->fetchAll();
    }

    /**
     * @param int $categoryId
     * @param int $limit
     * @return array<int, array{
     *   id:int,
     *   title:string,
     *   description:string,
     *   image:string,
     *   views:int,
     *   published_at:string
     * }>
     */
    public function getLatestPostsForCategory(int $categoryId, int $limit = 3): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.id, p.title, p.description, p.image, p.views, p.published_at
             FROM posts p
             INNER JOIN post_categories pc ON pc.post_id = p.id
             WHERE pc.category_id = :categoryId
             ORDER BY p.published_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * @param string $slug
     * @return array{
     *   id:int,
     *   name:string,
     *   slug:string,
     *   description:string,
     *   created_at:string
     * }|null
     */
    public function getCategoryBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM categories WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $category = $stmt->fetch();

        return $category ?: null;
    }

    /**
     * @param int $id
     * @return array{
     *   id:int,
     *   name:string,
     *   slug:string,
     *   description:string,
     *   created_at:string
     * }|null
     */
    public function getCategoryById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM categories WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $category = $stmt->fetch();

        return $category ?: null;
    }

    /**
     * @param int $categoryId
     * @param string $sort
     * @param int $limit
     * @param int $offset
     * @return array<int, array{
     *   id:int,
     *   title:string,
     *   description:string,
     *   image:string,
     *   views:int,
     *   published_at:string
     * }>
     */
    public function getPostsByCategory(
        int $categoryId,
        string $sort,
        int $limit,
        int $offset
    ): array {
        $orderBy = $sort === 'views' ? 'p.views DESC' : 'p.published_at DESC';

        $stmt = $this->pdo->prepare(
            "SELECT p.id, p.title, p.description, p.image, p.views, p.published_at
             FROM posts p
             INNER JOIN post_categories pc ON pc.post_id = p.id
             WHERE pc.category_id = :categoryId
             ORDER BY {$orderBy}
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * @param int $categoryId
     * @return int
     */
    public function countPostsByCategory(int $categoryId): int
    {
        $stmt = $this->pdo->prepare(
            'SELECT COUNT(*) FROM post_categories WHERE category_id = :categoryId'
        );
        $stmt->execute(['categoryId' => $categoryId]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * @param int $id
     * @return array{
     *   id:int,
     *   title:string,
     *   description:string,
     *   body:string,
     *   image:string,
     *   views:int,
     *   published_at:string,
     *   created_at:string
     * }|null
     */
    public function getPostById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM posts WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $post = $stmt->fetch();

        return $post ?: null;
    }

    /**
     * @param int $postId
     * @return array<int, array{
     *   id:int,
     *   name:string,
     *   slug:string
     * }>
     */
    public function getPostCategories(int $postId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT c.id, c.name, c.slug
             FROM categories c
             INNER JOIN post_categories pc ON pc.category_id = c.id
             WHERE pc.post_id = :postId
             ORDER BY c.name"
        );
        $stmt->execute(['postId' => $postId]);

        return $stmt->fetchAll();
    }

    /**
     * @param int $postId
     * @return void
     */
    public function incrementViews(int $postId): void
    {
        $stmt = $this->pdo->prepare('UPDATE posts SET views = views + 1 WHERE id = :id');
        $stmt->execute(['id' => $postId]);
    }

    /**
     * @param int $postId
     * @param array<int, int> $categoryIds
     * @param int $limit
     * @return array<int, array{
     *   id:int,
     *   title:string,
     *   description:string,
     *   image:string,
     *   views:int,
     *   published_at:string
     * }>
     */
    public function getSimilarPosts(int $postId, array $categoryIds, int $limit = 3): array
    {
        if ($categoryIds === []) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($categoryIds), '?'));
        $sql =
            "SELECT DISTINCT p.id, p.title, p.description, p.image, p.views, p.published_at
             FROM posts p
             INNER JOIN post_categories pc ON pc.post_id = p.id
             WHERE pc.category_id IN ({$placeholders})
               AND p.id != ?
             ORDER BY p.published_at DESC
             LIMIT {$limit}";

        $stmt = $this->pdo->prepare($sql);
        $params = array_merge($categoryIds, [$postId]);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
