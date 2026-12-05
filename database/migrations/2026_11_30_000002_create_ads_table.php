<?php

class CreateAdsTable
{
    public function up(PDO $db): void
    {
        $db->exec("CREATE TABLE IF NOT EXISTS `ads` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL COMMENT 'Label internal, tidak tampil di publik',
            `placement` VARCHAR(50) NOT NULL DEFAULT 'sidebar_top' COMMENT 'home_top, home_inline, sidebar_top, sidebar_bottom',
            `type` ENUM('image', 'html') NOT NULL DEFAULT 'image',
            `image` VARCHAR(255) NULL COMMENT 'Path relatif gambar banner',
            `target_url` VARCHAR(500) NULL,
            `alt_text` VARCHAR(255) NULL,
            `html` TEXT NULL COMMENT 'Kode iklan / script dari penyedia (AdSense, dll)',
            `width` INT UNSIGNED NULL,
            `height` INT UNSIGNED NULL,
            `is_active` TINYINT(1) NOT NULL DEFAULT 1,
            `sort_order` INT NOT NULL DEFAULT 0,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_ads_placement` (`placement`),
            INDEX `idx_ads_active` (`is_active`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `ads`");
    }
}
