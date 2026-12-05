<?php

class Tag extends Model
{
    /**
     * Get all tags with post count
     */
    public function getAll(): array
    {
        $sql = "SELECT t.*, COUNT(pt.post_id) as total_posts 
                FROM tags t 
                LEFT JOIN post_tags pt ON t.id = pt.tag_id
                GROUP BY t.id 
                ORDER BY t.name ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find tag by ID
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM tags WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Find tag by Slug
     */
    public function findBySlug(string $slug): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM tags WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Create tag
     */
    public function create(string $name, string $slug): int|false
    {
        if ($this->slugExists($slug)) {
            return false;
        }

        $stmt = $this->db->prepare("INSERT INTO tags (name, slug) VALUES (?, ?)");
        $stmt->execute([$name, $slug]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update tag
     */
    public function update(int $id, string $name, string $slug): bool
    {
        if ($this->slugExists($slug, $id)) {
            return false;
        }

        $stmt = $this->db->prepare("UPDATE tags SET name = ?, slug = ? WHERE id = ?");
        return $stmt->execute([$name, $slug, $id]);
    }

    /**
     * Delete tag
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM tags WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Check if slug already exists
     */
    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        if ($ignoreId) {
            $stmt = $this->db->prepare("SELECT id FROM tags WHERE slug = ? AND id != ? LIMIT 1");
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM tags WHERE slug = ? LIMIT 1");
            $stmt->execute([$slug]);
        }
        return (bool) $stmt->fetch();
    }

    /**
     * Get tags assigned to a specific post
     */
    public function getByPostId(int $postId): array
    {
        $stmt = $this->db->prepare("SELECT t.* 
                                    FROM tags t 
                                    INNER JOIN post_tags pt ON t.id = pt.tag_id 
                                    WHERE pt.post_id = ? 
                                    ORDER BY t.name ASC");
        $stmt->execute([$postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Sync tags for a post (replaces all tags)
     */
    public function syncForPost(int $postId, array $tagIds): void
    {
        $this->db->prepare("DELETE FROM post_tags WHERE post_id = ?")->execute([$postId]);

        if (!empty($tagIds)) {
            $stmt = $this->db->prepare("INSERT IGNORE INTO post_tags (post_id, tag_id) VALUES (?, ?)");
            foreach ($tagIds as $tagId) {
                $tagId = (int) $tagId;
                if ($tagId > 0) {
                    $stmt->execute([$postId, $tagId]);
                }
            }
        }
    }

    /**
     * Find or create tag by name
     */
    public function findOrCreate(string $name): int
    {
        $name = trim($name);
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));

        $stmt = $this->db->prepare("SELECT id FROM tags WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        $existing = $stmt->fetchColumn();

        if ($existing) {
            return (int) $existing;
        }

        $stmt = $this->db->prepare("INSERT INTO tags (name, slug) VALUES (?, ?)");
        $stmt->execute([$name, $slug]);
        return (int) $this->db->lastInsertId();
    }
}
