<?php

class CreateMenusTable
{
    public function up(PDO $db): void
    {
        $db->exec("CREATE TABLE IF NOT EXISTS `menus` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `label` VARCHAR(100) NOT NULL,
            `url` VARCHAR(500) NOT NULL,
            `location` VARCHAR(50) NOT NULL DEFAULT 'header' COMMENT 'header, footer_rubrik, footer_info',
            `target` VARCHAR(20) NOT NULL DEFAULT '_self' COMMENT '_self, _blank',
            `icon` VARCHAR(80) NULL COMMENT 'Opsional, nama/kelas ikon',
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order` INT NOT NULL DEFAULT 0,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_menus_location` (`location`),
            INDEX `idx_menus_active` (`is_active`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `menus`");
    }
}
