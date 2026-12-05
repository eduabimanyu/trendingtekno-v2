<?php

class Ad extends Model
{
    /** Slot yang tersedia di tema client. */
    public const PLACEMENTS = [
        'home_top'       => 'Beranda — Banner Atas',
        'home_inline'    => 'Beranda — Dalam Daftar Berita',
        'sidebar_top'    => 'Sidebar — Atas',
        'sidebar_bottom' => 'Sidebar — Bawah',
    ];

    /** Ukuran rekomendasi mengikuti batas render di komponen client/ads.php. */
    public const PLACEMENT_SIZES = [
        'home_top' => [
            'size' => '1200 × 280 px',
            'note' => 'Banner lebar penuh di atas beranda; tinggi maksimal 280 px.',
        ],
        'home_inline' => [
            'size' => '728 × 280 px',
            'note' => 'Banner di dalam daftar berita; lebar menyesuaikan kolom (±700 px), tinggi maksimal 280 px.',
        ],
        'sidebar_top' => [
            'size' => '300 × 250 px',
            'note' => 'Sidebar atas beranda & artikel; tinggi maksimal 250 px.',
        ],
        'sidebar_bottom' => [
            'size' => '300 × 250 px',
            'note' => 'Sidebar bawah beranda & artikel; tinggi maksimal 250 px.',
        ],
    ];

    /** Semua iklan untuk keperluan admin, diurutkan per slot. */
    public function getAll(): array
    {
        return $this->db
            ->query("SELECT * FROM `ads` ORDER BY `placement` ASC, `sort_order` ASC, `id` ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Iklan aktif, dikelompokkan berdasarkan placement. */
    public function getActiveGrouped(): array
    {
        $rows = $this->db
            ->query("SELECT * FROM `ads` WHERE `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC")
            ->fetchAll(PDO::FETCH_ASSOC);

        $grouped = [];
        foreach ($rows as $row) {
            if (!array_key_exists($row['placement'], self::PLACEMENTS)) {
                continue;
            }
            $grouped[$row['placement']][] = $row;
        }

        return $grouped;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM `ads` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): int|false
    {
        $stmt = $this->db->prepare(
            "INSERT INTO `ads`
                (`name`, `placement`, `type`, `image`, `target_url`, `alt_text`, `html`, `width`, `height`, `is_active`, `sort_order`)
             VALUES
                (:name, :placement, :type, :image, :target_url, :alt_text, :html, :width, :height, :is_active, :sort_order)"
        );

        $ok = $stmt->execute([
            ':name'       => $data['name'],
            ':placement'  => $data['placement'],
            ':type'       => $data['type'],
            ':image'      => $data['image'],
            ':target_url' => $data['target_url'],
            ':alt_text'   => $data['alt_text'],
            ':html'       => $data['html'],
            ':width'      => $data['width'],
            ':height'     => $data['height'],
            ':is_active'  => $data['is_active'],
            ':sort_order' => $data['sort_order'],
        ]);

        return $ok ? (int) $this->db->lastInsertId() : false;
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE `ads` SET
                `name` = :name,
                `placement` = :placement,
                `type` = :type,
                `image` = :image,
                `target_url` = :target_url,
                `alt_text` = :alt_text,
                `html` = :html,
                `width` = :width,
                `height` = :height,
                `is_active` = :is_active,
                `sort_order` = :sort_order
             WHERE `id` = :id"
        );

        $data[':id'] = $id;
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM `ads` WHERE `id` = ?");
        return $stmt->execute([$id]);
    }
}
