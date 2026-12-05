<?php

class Category extends Model
{
    /**
     * Get all categories with post count
     */
    public function getAll(): array
    {
        $sql = "SELECT c.*, COUNT(p.id) as total_posts 
                FROM categories c 
                LEFT JOIN posts p ON c.id = p.category_id AND p.status = 'published'
                GROUP BY c.id 
                ORDER BY c.name ASC";
        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Find category by ID
     */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Find category by Slug
     */
    public function findBySlug(string $slug): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Create category
     */
    public function create(string $name, string $slug, ?string $description = null, string $color = '#0284c7'): int|false
    {
        if ($this->slugExists($slug)) {
            return false;
        }

        $stmt = $this->db->prepare("INSERT INTO categories (name, slug, description, color) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $slug, $description, $color]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Update category
     */
    public function update(int $id, string $name, string $slug, ?string $description = null, string $color = '#0284c7'): bool
    {
        if ($this->slugExists($slug, $id)) {
            return false;
        }

        $stmt = $this->db->prepare("UPDATE categories SET name = ?, slug = ?, description = ?, color = ? WHERE id = ?");
        return $stmt->execute([$name, $slug, $description, $color, $id]);
    }

    /**
     * Delete category
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /**
     * Check if slug already exists
     */
    public function slugExists(string $slug, ?int $ignoreId = null): bool
    {
        if ($ignoreId) {
            $stmt = $this->db->prepare("SELECT id FROM categories WHERE slug = ? AND id != ? LIMIT 1");
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM categories WHERE slug = ? LIMIT 1");
            $stmt->execute([$slug]);
        }
        return (bool) $stmt->fetch();
    }
}
