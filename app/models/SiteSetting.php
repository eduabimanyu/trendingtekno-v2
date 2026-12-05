<?php

class SiteSetting extends Model
{
    private static array $cachedSettings = [];

    /**
     * Get all settings as key-value array
     */
    public function getAll(): array
    {
        if (!empty(self::$cachedSettings)) {
            return self::$cachedSettings;
        }

        $rows = $this->db->query("SELECT `key`, `value` FROM site_settings")->fetchAll(PDO::FETCH_ASSOC);
        $settings = [];
        foreach ($rows as $row) {
            $settings[$row['key']] = $row['value'];
        }

        self::$cachedSettings = $settings;
        return $settings;
    }

    /**
     * Get single setting value by key
     */
    public function get(string $key, $default = null): ?string
    {
        $all = $this->getAll();
        return $all[$key] ?? $default;
    }

    /**
     * Set / update single setting
     */
    public function set(string $key, ?string $value, string $group = 'general'): bool
    {
        $stmt = $this->db->prepare("INSERT INTO site_settings (`key`, `value`, `group`) 
            VALUES (?, ?, ?) 
            ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), `group` = VALUES(`group`)");
        $result = $stmt->execute([$key, $value, $group]);

        // Invalidate in-memory cache
        self::$cachedSettings = [];
        return $result;
    }

    /**
     * Get settings filtered by group
     */
    public function getByGroup(string $group): array
    {
        $stmt = $this->db->prepare("SELECT `key`, `value` FROM site_settings WHERE `group` = ?");
        $stmt->execute([$group]);
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
