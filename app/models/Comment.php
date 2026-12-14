<?php

class Comment extends Model
{
    public const STATUSES = [
        'approved' => 'Disetujui',
        'pending'  => 'Menunggu',
        'spam'     => 'Spam',
    ];

    /** Komentar yang tampil di publik untuk sebuah artikel. */
    public function getApprovedByPost(int $postId, int $limit = 200): array
    {
        $stmt = $this->db->prepare(
            "SELECT `id`, `post_id`, `parent_id`, `name`, `content`, `created_at`
             FROM `comments`
             WHERE `post_id` = ? AND `status` = 'approved'
             ORDER BY `created_at` ASC, `id` ASC
             LIMIT $limit"
        );
        $stmt->execute([$postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countApprovedByPost(int $postId): int
    {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) FROM `comments` WHERE `post_id` = ? AND `status` = 'approved'"
        );
        $stmt->execute([$postId]);
        return (int) $stmt->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM `comments` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /** Daftar komentar untuk admin, dengan filter status/pencarian. */
    public function getAll(array $filters = [], int $limit = 100, int $offset = 0): array
    {
        $where  = [];
        $params = [];

        if (!empty($filters['status']) && array_key_exists($filters['status'], self::STATUSES)) {
            $where[]  = 'c.status = ?';
            $params[] = $filters['status'];
        }

        if (!empty($filters['post_id'])) {
            $where[]  = 'c.post_id = ?';
            $params[] = (int) $filters['post_id'];
        }

        if (!empty($filters['search'])) {
            $where[]  = '(c.name LIKE ? OR c.email LIKE ? OR c.content LIKE ? OR p.title LIKE ?)';
            $q        = '%' . $filters['search'] . '%';
            array_push($params, $q, $q, $q, $q);
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

        $stmt = $this->db->prepare(
            "SELECT c.*, p.title AS post_title, p.slug AS post_slug
             FROM `comments` c
             LEFT JOIN `posts` p ON p.id = c.post_id
             $whereSql
             ORDER BY c.created_at DESC, c.id DESC
             LIMIT $limit OFFSET $offset"
        );
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(array $filters = []): int
    {
        $where  = [];
        $params = [];

        if (!empty($filters['status']) && array_key_exists($filters['status'], self::STATUSES)) {
            $where[]  = 'c.status = ?';
            $params[] = $filters['status'];
        }

        if (!empty($filters['post_id'])) {
            $where[]  = 'c.post_id = ?';
            $params[] = (int) $filters['post_id'];
        }

        if (!empty($filters['search'])) {
            $where[]  = '(c.name LIKE ? OR c.email LIKE ? OR c.content LIKE ? OR p.title LIKE ?)';
            $q        = '%' . $filters['search'] . '%';
            array_push($params, $q, $q, $q, $q);
        }

        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $stmt = $this->db->prepare(
            "SELECT COUNT(*)
             FROM `comments` c
             LEFT JOIN `posts` p ON p.id = c.post_id
             $whereSql"
        );
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function countByStatus(): array
    {
        $counts = ['all' => 0, 'approved' => 0, 'pending' => 0, 'spam' => 0];
        $rows = $this->db->query("SELECT status, COUNT(*) AS total FROM `comments` GROUP BY status")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $row) {
            $status = $row['status'] ?? '';
            $total  = (int) ($row['total'] ?? 0);
            if (isset($counts[$status])) {
                $counts[$status] = $total;
            }
            $counts['all'] += $total;
        }
        return $counts;
    }

    /**
     * Jumlah komentar per bulan untuk sparkline dashboard (N bulan terakhir)
     */
    public function getMonthlyCounts(int $months = 12): array
    {
        $keys  = [];
        $base  = strtotime(date('Y-m-01'));
        for ($i = $months - 1; $i >= 0; $i--) {
            $keys[] = date('Y-m', strtotime("-$i month", $base));
        }
        $counts = array_fill_keys($keys, 0);

        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS m, COUNT(*) AS c
             FROM `comments` WHERE created_at >= ? GROUP BY m"
        );
        $stmt->execute([date('Y-m-01', strtotime('-' . ($months - 1) . ' month'))]);
        foreach ($stmt->fetchAll() as $row) {
            if (isset($counts[$row['m']])) {
                $counts[$row['m']] = (int) $row['c'];
            }
        }

        return array_values($counts);
    }

    public function updateStatus(int $id, string $status): bool
    {
        if (!array_key_exists($status, self::STATUSES)) {
            return false;
        }
        $stmt = $this->db->prepare("UPDATE `comments` SET `status` = ? WHERE `id` = ?");
        return $stmt->execute([$status, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM `comments` WHERE `id` = ?");
        return $stmt->execute([$id]);
    }

    public function create(array $data): int|false
    {
        $stmt = $this->db->prepare(
            "INSERT INTO `comments`
                (`post_id`, `parent_id`, `name`, `email`, `content`, `status`, `ip_address`, `user_agent`)
             VALUES
                (:post_id, :parent_id, :name, :email, :content, :status, :ip_address, :user_agent)"
        );

        $ok = $stmt->execute([
            ':post_id'    => $data['post_id'],
            ':parent_id'  => $data['parent_id'] ?: null,
            ':name'       => $data['name'],
            ':email'      => $data['email'] ?: null,
            ':content'    => $data['content'],
            ':status'     => $data['status'] ?? 'approved',
            ':ip_address' => $data['ip_address'] ?? null,
            ':user_agent' => $data['user_agent'] ?? null,
        ]);

        return $ok ? (int) $this->db->lastInsertId() : false;
    }
}
