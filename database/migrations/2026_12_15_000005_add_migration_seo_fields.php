<?php

class AddMigrationSeoFields
{
    public function up(PDO $db): void
    {
        $cols = $db->query("SHOW COLUMNS FROM `posts`")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array('thumbnail_alt', $cols, true)) {
            $db->exec("ALTER TABLE `posts` ADD COLUMN `thumbnail_alt` VARCHAR(255) NULL AFTER `thumbnail`");
        }
        if (!in_array('thumbnail_caption', $cols, true)) {
            $db->exec("ALTER TABLE `posts` ADD COLUMN `thumbnail_caption` TEXT NULL AFTER `thumbnail_alt`");
        }
        $db->exec("CREATE TABLE IF NOT EXISTS `legacy_redirects` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `source_path` VARCHAR(255) NOT NULL UNIQUE,
            `target_path` VARCHAR(255) NOT NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        $seed = $db->prepare("INSERT IGNORE INTO `legacy_redirects` (`source_path`, `target_path`) VALUES (?, ?)");
        foreach ([
            ['category/kecerdasan-buatan-ai', 'category/artificial-intelligence'],
            ['category/gadget', 'category/gadget-smartphone'],
        ] as $row) {
            $seed->execute($row);
        }
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `legacy_redirects`");
        $cols = $db->query("SHOW COLUMNS FROM `posts`")->fetchAll(PDO::FETCH_COLUMN);
        if (in_array('thumbnail_caption', $cols, true)) {
            $db->exec("ALTER TABLE `posts` DROP COLUMN `thumbnail_caption`");
        }
        if (in_array('thumbnail_alt', $cols, true)) {
            $db->exec("ALTER TABLE `posts` DROP COLUMN `thumbnail_alt`");
        }
    }
}
