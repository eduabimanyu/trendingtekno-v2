<?php

class Post extends Model
{
    /**
     * Get posts with filters & pagination
     */
    public function getAll(array $filters = [], int $limit = 20, int $offset = 0): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['status'])) {
            $where[] = "p.status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['category_id'])) {
            $where[] = "p.category_id = ?";
            $params[] = (int) $filters['category_id'];
        }

        if (!empty($filters['search'])) {
            $where[] = "(p.title LIKE ? OR p.excerpt LIKE ?)";
            $params[] = "%" . $filters['search'] . "%";
            $params[] = "%" . $filters['search'] . "%";
        }

        if (isset($filters['is_featured'])) {
            $where[] = "p.is_featured = ?";
            $params[] = (int) $filters['is_featured'];
        }

        if (isset($filters['is_trending'])) {
            $where[] = "p.is_trending = ?";
            $params[] = (int) $filters['is_trending'];
        }

        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

        $sql = "SELECT p.*, 
                       c.name AS category_name, 
                       c.slug AS category_slug, 
                       c.color AS category_color
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                $whereClause
                ORDER BY p.created_at DESC
                LIMIT $limit OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($posts as &$post) {
            $post['author_name'] = $this->resolveAuthorName($post['author_id'], $post['author_type']);
        }

        return $posts;
    }

    /**
     * Count posts matching filters
     */
    public function count(array $filters = []): int
    {
        $where = [];
        $params = [];

        if (!empty($filters['status'])) {
            $where[] = "status = ?";
            $params[] = $filters['status'];
        }

        if (!empty($filters['category_id'])) {
            $where[] = "category_id = ?";
            $params[] = (int) $filters['category_id'];
        }

        if (!empty($filters['search'])) {
            $where[] = "(title LIKE ? OR excerpt LIKE ?)";
            $params[] = "%" . $filters['search'] . "%";
            $params[] = "%" . $filters['search'] . "%";
        }

        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM posts $whereClause");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Find post by ID with category and tags
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT p.*, 
                                           c.name AS category_name, 
                                           c.slug AS category_slug, 
                                           c.color AS category_color
                                    FROM posts p
                                    LEFT JOIN categories c ON p.category_id = c.id
                                    WHERE p.id = ? LIMIT 1");
        $stmt->execute([$id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$post) {
            return false;
        }

        $post['author_name'] = $this->resolveAuthorName($post['author_id'], $post['author_type']);

        // Load tags
        require_once __DIR__ . '/Tag.php';
        $post['tags'] = (new Tag())->getByPostId($id);

        return $post;
    }

    /**
     * Find published post by Slug for public frontend
     */
    public function findBySlug(string $slug): array|false
    {
        $stmt = $this->db->prepare("SELECT p.*, 
                                           c.name AS category_name, 
                                           c.slug AS category_slug, 
                                           c.color AS category_color
                                    FROM posts p
                                    LEFT JOIN categories c ON p.category_id = c.id
                                    WHERE p.slug = ? AND p.status = 'published' LIMIT 1");
        $stmt->execute([$slug]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$post) {
            return false;
        }

        $post['author_name'] = $this->resolveAuthorName($post['author_id'], $post['author_type']);

        // Load tags
        require_once __DIR__ . '/Tag.php';
        $post['tags'] = (new Tag())->getByPostId((int) $post['id']);

        return $post;
    }

    /**
     * Create new post
     */
    public function create(array $data): int|false
    {
        if ($this->slugExists($data['slug'])) {
            return false;
        }

        $publishedAt = ($data['status'] === 'published') ? date('Y-m-d H:i:s') : null;

        $stmt = $this->db->prepare("INSERT INTO posts 
            (title, slug, excerpt, content, thumbnail, category_id, author_id, author_type, 
             status, is_featured, is_trending, reading_time, meta_title, meta_description, meta_keywords, published_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['excerpt'] ?? null,
            $data['content'],
            $data['thumbnail'] ?? null,
            !empty($data['category_id']) ? (int) $data['category_id'] : null,
            (int) $data['author_id'],
            $data['author_type'] ?? 'admin',
            $data['status'] ?? 'draft',
            !empty($data['is_featured']) ? 1 : 0,
            !empty($data['is_trending']) ? 1 : 0,
            (int) ($data['reading_time'] ?? 3),
            $data['meta_title'] ?? null,
            $data['meta_description'] ?? null,
            $data['meta_keywords'] ?? null,
            $publishedAt
        ]);

        $postId = (int) $this->db->lastInsertId();

        if ($postId && !empty($data['tag_ids'])) {
            require_once __DIR__ . '/Tag.php';
            (new Tag())->syncForPost($postId, $data['tag_ids']);
        }

        return $postId;
    }

    /**
     * Update existing post
     */
    public function update(int $id, array $data): bool
    {
        if ($this->slugExists($data['slug'], $id)) {
            return false;
        }

        // Get current post to check status change
        $current = $this->findById($id);
        $publishedAt = $current['published_at'];
        if ($data['status'] === 'published' && empty($publishedAt)) {
            $publishedAt = date('Y-m-d H:i:s');
        }

        $stmt = $this->db->prepare("UPDATE posts SET 
            title = ?, 
            slug = ?, 
            excerpt = ?, 
            content = ?, 
            thumbnail = COALESCE(?, thumbnail), 
            category_id = ?, 
            status = ?, 
            is_featured = ?, 
            is_trending = ?, 
            reading_time = ?, 
            meta_title = ?, 
            meta_description = ?, 
            meta_keywords = ?, 
            published_at = ?
            WHERE id = ?");

        $result = $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['excerpt'] ?? null,
            $data['content'],
            $data['thumbnail'] ?? null,
            !empty($data['category_id']) ? (int) $data['category_id'] : null,
            $data['status'] ?? 'draft',
            !empty($data['is_featured']) ? 1 : 0,
            !empty($data['is_trending']) ? 1 : 0,
            (int) ($data['reading_time'] ?? 3),
            $data['meta_title'] ?? null,
            $data['meta_description'] ?? null,
            $data['meta_keywords'] ?? null,
            $publishedAt,
            $id
        ]);

        if (isset($data['tag_ids'])) {
            require_once __DIR__ . '/Tag.php';
            (new Tag())->syncForPost($id, (array) $data['tag_ids']);
        }

        return $result;
    }

    /**
     * Delete post
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Increment view counter
     */
    public function incrementViews(int $id): void
    {
        $stmt = $this->db->prepare("UPDATE posts SET views = views + 1 WHERE id = ?");
        $stmt->execute([$id]);
    }

    /**
     * Get featured posts for hero section
     */
    public function getFeatured(int $limit = 4): array
    {
        $stmt = $this->db->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.color AS category_color
                                    FROM posts p
                                    LEFT JOIN categories c ON p.category_id = c.id
                                    WHERE p.status = 'published' AND p.is_featured = 1
                                    ORDER BY p.published_at DESC LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($posts as &$post) {
            $post['author_name'] = $this->resolveAuthorName($post['author_id'], $post['author_type']);
        }

        return $posts;
    }

    /**
     * Get trending posts based on views or flag
     */
    public function getTrending(int $limit = 5): array
    {
        $stmt = $this->db->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.color AS category_color
                                    FROM posts p
                                    LEFT JOIN categories c ON p.category_id = c.id
                                    WHERE p.status = 'published'
                                    ORDER BY p.is_trending DESC, p.views DESC, p.published_at DESC 
                                    LIMIT ?");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($posts as &$post) {
            $post['author_name'] = $this->resolveAuthorName($post['author_id'], $post['author_type']);
        }

        return $posts;
    }

    /**
     * Get latest published posts
     */
    public function getLatest(int $limit = 10, ?int $categoryId = null): array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.color AS category_color
                FROM posts p
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'published'";
        
        $params = [];
        if ($categoryId) {
            $sql .= " AND p.category_id = ?";
            $params[] = $categoryId;
        }

        $sql .= " ORDER BY p.published_at DESC LIMIT " . (int) $limit;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($posts as &$post) {
            $post['author_name'] = $this->resolveAuthorName($post['author_id'], $post['author_type']);
        }

        return $posts;
    }

    /**
     * Get related posts in the same category
     */
    public function getRelated(int $currentPostId, ?int $categoryId, int $limit = 4): array
    {
        if (!$categoryId) {
            return [];
        }

        $stmt = $this->db->prepare("SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.color AS category_color
                                    FROM posts p
                                    LEFT JOIN categories c ON p.category_id = c.id
                                    WHERE p.status = 'published' AND p.category_id = ? AND p.id != ?
                                    ORDER BY p.published_at DESC LIMIT ?");
        $stmt->bindValue(1, $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(2, $currentPostId, PDO::PARAM_INT);
        $stmt->bindValue(3, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Get posts by Tag Slug
     */
    public function getByTagSlug(string $tagSlug, int $limit = 20, int $offset = 0): array
    {
        $sql = "SELECT p.*, c.name AS category_name, c.slug AS category_slug, c.color AS category_color
                FROM posts p
                INNER JOIN post_tags pt ON p.id = pt.post_id
                INNER JOIN tags t ON pt.tag_id = t.id
                LEFT JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'published' AND t.slug = ?
                ORDER BY p.published_at DESC LIMIT $limit OFFSET $offset";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tagSlug]);
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($posts as &$post) {
            $post['author_name'] = $this->resolveAuthorName($post['author_id'], $post['author_type']);
        }
        return $posts;
    }

    /**
     * Count posts by Tag Slug
     */
    public function countByTagSlug(string $tagSlug): int
    {
        $sql = "SELECT COUNT(p.id) 
                FROM posts p
                INNER JOIN post_tags pt ON p.id = pt.post_id
                INNER JOIN tags t ON pt.tag_id = t.id
                WHERE p.status = 'published' AND t.slug = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tagSlug]);
        return (int) $stmt->fetchColumn();
    }

    /**
     * Check if slug already exists
     */
    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        if ($ignoreId) {
            $stmt = $this->db->prepare("SELECT id FROM posts WHERE slug = ? AND id != ? LIMIT 1");
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM posts WHERE slug = ? LIMIT 1");
            $stmt->execute([$slug]);
        }
        return (bool) $stmt->fetch();
    }

    /**
     * Resolve author name based on role/type
     */
    private function resolveAuthorName(int $authorId, string $authorType): string
    {
        if ($authorType === 'superadmin') {
            $stmt = $this->db->prepare("SELECT name FROM super_admins WHERE id = ? LIMIT 1");
        } elseif ($authorType === 'admin') {
            $stmt = $this->db->prepare("SELECT name FROM admins WHERE id = ? LIMIT 1");
        } else {
            $stmt = $this->db->prepare("SELECT name FROM users WHERE id = ? LIMIT 1");
        }
        $stmt->execute([$authorId]);
        return $stmt->fetchColumn() ?: 'Redaksi TrendingTekno';
    }
}
