<?php

class Menu extends Model
{
    /** Lokasi menu yang didukung tema client. */
    public const LOCATIONS = [
        'header'        => 'Header / Navigasi Utama',
        'footer_rubrik' => 'Footer — Rubrik Berita',
        'footer_info'   => 'Footer — Informasi',
    ];

    public function getAll(): array
    {
        return $this->db
            ->query("SELECT * FROM `menus` ORDER BY `location` ASC, `sort_order` ASC, `id` ASC")
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Menu aktif, dikelompokkan berdasarkan location. */
    public function getActiveGrouped(): array
    {
        $rows = $this->db
            ->query("SELECT * FROM `menus` WHERE `is_active` = 1 ORDER BY `sort_order` ASC, `id` ASC")
            ->fetchAll(PDO::FETCH_ASSOC);

        $grouped = [];
        foreach (self::LOCATIONS as $key => $_) {
            $grouped[$key] = [];
        }
        foreach ($rows as $row) {
            if (!array_key_exists($row['location'], self::LOCATIONS)) {
                continue;
            }
            $grouped[$row['location']][] = $row;
        }

        return $grouped;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM `menus` WHERE `id` = ? LIMIT 1");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function create(array $data): int|false
    {
        $stmt = $this->db->prepare(
            "INSERT INTO `menus` (`label`, `url`, `location`, `target`, `icon`, `is_active`, `sort_order`)
             VALUES (:label, :url, :location, :target, :icon, :is_active, :sort_order)"
        );

        $ok = $stmt->execute([
            ':label'      => $data['label'],
            ':url'        => $data['url'],
            ':location'   => $data['location'],
            ':target'     => $data['target'],
            ':icon'       => $data['icon'],
            ':is_active'  => $data['is_active'],
            ':sort_order' => $data['sort_order'],
        ]);

        return $ok ? (int) $this->db->lastInsertId() : false;
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE `menus` SET
                `label` = :label,
                `url` = :url,
                `location` = :location,
                `target` = :target,
                `icon` = :icon,
                `is_active` = :is_active,
                `sort_order` = :sort_order
             WHERE `id` = :id"
        );

        $data[':id'] = $id;
        return $stmt->execute($data);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM `menus` WHERE `id` = ?");
        return $stmt->execute([$id]);
    }
}
