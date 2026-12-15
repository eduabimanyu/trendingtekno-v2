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
            (title, slug, excerpt, content, thumbnail, thumbnail_alt, thumbnail_caption, category_id, author_id, author_type, 
             status, is_featured, is_trending, reading_time, meta_title, meta_description, meta_keywords, published_at)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['excerpt'] ?? null,
            $data['content'],
            $data['thumbnail'] ?? null,
            $data['thumbnail_alt'] ?? null,
            $data['thumbnail_caption'] ?? null,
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
            thumbnail_alt = COALESCE(?, thumbnail_alt),
            thumbnail_caption = COALESCE(?, thumbnail_caption), 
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
            $data['thumbnail_alt'] ?? null,
            $data['thumbnail_caption'] ?? null,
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
     * Slug + lastmod semua artikel tayang (untuk sitemap.xml)
     */
    public function getPublishedForSitemap(): array
    {
        return $this->db->query(
            "SELECT slug, updated_at, published_at
             FROM posts
             WHERE status = 'published'
             ORDER BY published_at DESC"
        )->fetchAll();
    }

    // ── Dashboard metrics ───────────────────────────────────────

    /**
     * Ringkasan metrik konten untuk dashboard admin portal berita
     */
    public function getDashboardStats(): array
    {
        $sql = "SELECT COUNT(*) AS total,
                       COALESCE(SUM(status = 'published'), 0) AS published,
                       COALESCE(SUM(status = 'draft'), 0)     AS draft,
                       COALESCE(SUM(status = 'archived'), 0)  AS archived,
                       COALESCE(SUM(views), 0)                AS total_views,
                       COALESCE(SUM(created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')), 0) AS new_this_month,
                       COALESCE(ROUND(AVG(views)), 0)         AS avg_views
                FROM posts";

        $stats = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);
        return array_map('intval', $stats ?: []);
    }

    /**
     * Jumlah artikel per kategori (termasuk kategori kosong)
     */
    public function countByCategory(): array
    {
        return $this->db->query(
            "SELECT c.id, c.name, c.slug, c.color, COUNT(p.id) AS total
             FROM categories c
             LEFT JOIN posts p ON p.category_id = c.id
             GROUP BY c.id, c.name, c.slug, c.color
             ORDER BY total DESC, c.name ASC"
        )->fetchAll();
    }

    /**
     * Artikel dengan views tertinggi
     */
    public function getTopByViews(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            "SELECT p.id, p.title, p.slug, p.views, p.status, p.published_at, p.created_at,
                    c.name AS category_name, c.color AS category_color
             FROM posts p
             LEFT JOIN categories c ON p.category_id = c.id
             ORDER BY p.views DESC, p.published_at DESC, p.id DESC
             LIMIT ?"
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Dataset tren publikasi artikel untuk chart dashboard.
     * Mengembalikan semua periode sekaligus agar filter Today/Week/Month/Year
     * bisa berpindah di sisi klien tanpa request tambahan.
     *
     * @return array{datasets: array<string, array{labels: string[], data: int[]}>, active: string, from: ?string, to: ?string}
     */
    public function getPublishTrend(?string $from = null, ?string $to = null): array
    {
        $datasets = [
            'today' => $this->trendToday(),
            'week'  => $this->trendWeek(),
            'month' => $this->trendMonth(),
            'year'  => $this->trendYear(),
        ];

        $active = 'year';
        $start = null;
        $end   = null;

        $isDate = fn($v) => is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v);

        if ($isDate($from) || $isDate($to)) {
            $start = $isDate($from) ? $from : date('Y-m-d', strtotime('-6 days'));
            $end   = $isDate($to)   ? $to   : date('Y-m-d');
            if ($start > $end) {
                [$start, $end] = [$end, $start];
            }
            $datasets['custom'] = $this->trendRange($start, $end);
            $active = 'custom';
        } else {
            $datasets['custom'] = $this->trendRange(date('Y-m-d', strtotime('-6 days')), date('Y-m-d'));
        }

        return ['datasets' => $datasets, 'active' => $active, 'from' => $start, 'to' => $end];
    }

    /**
     * Sparkline data nyata untuk kartu statistik dashboard
     */
    public function getSparklineData(): array
    {
        // Artikel per bulan (12 bulan terakhir)
        $monthKeys = [];
        $base = strtotime(date('Y-m-01'));
        for ($i = 11; $i >= 0; $i--) {
            $monthKeys[] = date('Y-m', strtotime("-$i month", $base));
        }
        $postsMonthly = array_fill_keys($monthKeys, 0);
        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS m, COUNT(*) AS c
             FROM posts WHERE created_at >= ? GROUP BY m"
        );
        $stmt->execute([date('Y-m-01', strtotime('-11 month'))]);
        foreach ($stmt->fetchAll() as $row) {
            if (isset($postsMonthly[$row['m']])) {
                $postsMonthly[$row['m']] = (int) $row['c'];
            }
        }

        // Artikel per pekan (8 pekan terakhir, dimulai Senin)
        $weekKeys = [];
        $weekStart = strtotime(date('Y-m-d', strtotime('monday this week')));
        for ($i = 7; $i >= 0; $i--) {
            $weekKeys[] = date('Y-m-d', strtotime("-$i week", $weekStart));
        }
        $postsWeekly = array_fill_keys($weekKeys, 0);
        $stmt = $this->db->prepare(
            "SELECT DATE(DATE_SUB(created_at, INTERVAL WEEKDAY(created_at) DAY)) AS wk, COUNT(*) AS c
             FROM posts WHERE created_at >= ? GROUP BY wk"
        );
        $stmt->execute([date('Y-m-d', $weekStart)]);
        foreach ($stmt->fetchAll() as $row) {
            $key = date('Y-m-d', strtotime($row['wk']));
            if (isset($postsWeekly[$key])) {
                $postsWeekly[$key] = (int) $row['c'];
            }
        }

        // Views 12 artikel terbaru (urut kronologis)
        $stmt = $this->db->query(
            "SELECT views FROM posts ORDER BY created_at DESC, id DESC LIMIT 12"
        );
        $viewsRecent = array_reverse(array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN)));

        return [
            'postsMonthly' => array_values($postsMonthly),
            'postsWeekly'  => array_values($postsWeekly),
            'viewsRecent'  => $viewsRecent,
        ];
    }

    private function trendToday(): array
    {
        $labels = ['12am','3am','6am','9am','12pm','3pm','6pm','9pm'];
        $data   = array_fill(0, 8, 0);

        $stmt = $this->db->prepare(
            "SELECT FLOOR(HOUR(created_at) / 3) AS bucket, COUNT(*) AS c
             FROM posts WHERE DATE(created_at) = CURDATE() GROUP BY bucket"
        );
        $stmt->execute();
        foreach ($stmt->fetchAll() as $row) {
            $data[(int) $row['bucket']] = (int) $row['c'];
        }

        return ['labels' => $labels, 'data' => $data];
    }

    private function trendWeek(): array
    {
        $labels = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
        $data   = array_fill(0, 7, 0);

        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $stmt = $this->db->prepare(
            "SELECT DATE(created_at) AS d, COUNT(*) AS c
             FROM posts WHERE created_at >= ? AND created_at < DATE_ADD(?, INTERVAL 7 DAY)
             GROUP BY d"
        );
        $stmt->execute([$weekStart . ' 00:00:00', $weekStart . ' 00:00:00']);
        foreach ($stmt->fetchAll() as $row) {
            $idx = (int) date('N', strtotime($row['d'])) - 1; // Senin = 0
            $data[$idx] = (int) $row['c'];
        }

        return ['labels' => $labels, 'data' => $data];
    }

    private function trendMonth(): array
    {
        $labels = ['W1','W2','W3','W4','W5'];
        $data   = array_fill(0, 5, 0);

        $stmt = $this->db->prepare(
            "SELECT FLOOR((DAY(created_at) - 1) / 7) + 1 AS week_no, COUNT(*) AS c
             FROM posts
             WHERE created_at >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
               AND created_at < DATE_ADD(DATE_FORMAT(CURDATE(), '%Y-%m-01'), INTERVAL 1 MONTH)
             GROUP BY week_no"
        );
        $stmt->execute();
        foreach ($stmt->fetchAll() as $row) {
            $idx = (int) $row['week_no'] - 1;
            if (isset($data[$idx])) {
                $data[$idx] = (int) $row['c'];
            }
        }

        return ['labels' => $labels, 'data' => $data];
    }

    private function trendYear(): array
    {
        $labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
        $data   = array_fill(0, 12, 0);

        $stmt = $this->db->prepare(
            "SELECT MONTH(created_at) AS m, COUNT(*) AS c
             FROM posts WHERE YEAR(created_at) = YEAR(CURDATE()) GROUP BY m"
        );
        $stmt->execute();
        foreach ($stmt->fetchAll() as $row) {
            $data[(int) $row['m'] - 1] = (int) $row['c'];
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /**
     * Tren untuk rentang tanggal kustom (> 92 hari dikelompokkan per bulan)
     */
    private function trendRange(string $start, string $end): array
    {
        $labels = [];
        $data   = [];

        $spanDays = (int) ((strtotime($end) - strtotime($start)) / 86400) + 1;

        if ($spanDays > 92) {
            $stmt = $this->db->prepare(
                "SELECT DATE_FORMAT(created_at, '%Y-%m') AS bucket, COUNT(*) AS c
                 FROM posts WHERE created_at >= ? AND created_at < DATE_ADD(?, INTERVAL 1 DAY)
                 GROUP BY bucket"
            );
            $stmt->execute([$start . ' 00:00:00', $end]);
            $counts = [];
            foreach ($stmt->fetchAll() as $row) {
                $counts[$row['bucket']] = (int) $row['c'];
            }

            $cursor = strtotime(date('Y-m-01', strtotime($start)));
            $last   = strtotime(date('Y-m-01', strtotime($end)));
            while ($cursor <= $last) {
                $key = date('Y-m', $cursor);
                $labels[] = date('M y', $cursor);
                $data[]   = $counts[$key] ?? 0;
                $cursor = strtotime('+1 month', $cursor);
            }
        } else {
            $stmt = $this->db->prepare(
                "SELECT DATE(created_at) AS d, COUNT(*) AS c
                 FROM posts WHERE created_at >= ? AND created_at < DATE_ADD(?, INTERVAL 1 DAY)
                 GROUP BY d"
            );
            $stmt->execute([$start . ' 00:00:00', $end]);
            $counts = [];
            foreach ($stmt->fetchAll() as $row) {
                $counts[$row['d']] = (int) $row['c'];
            }

            for ($t = strtotime($start); $t <= strtotime($end); $t = strtotime('+1 day', $t)) {
                $day = date('Y-m-d', $t);
                $labels[] = date('d/m', $t);
                $data[]   = $counts[$day] ?? 0;
            }
        }

        return ['labels' => $labels, 'data' => $data];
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
