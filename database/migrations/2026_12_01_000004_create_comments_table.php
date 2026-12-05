<?php

class CreateCommentsTable
{
    public function up(PDO $db): void
    {
        $db->exec("CREATE TABLE IF NOT EXISTS `comments` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `post_id` INT UNSIGNED NOT NULL,
            `parent_id` INT UNSIGNED NULL,
            `name` VARCHAR(80) NOT NULL,
            `email` VARCHAR(120) NULL,
            `content` TEXT NOT NULL,
            `status` ENUM('approved', 'pending', 'spam') NOT NULL DEFAULT 'approved',
            `ip_address` VARCHAR(45) NULL,
            `user_agent` VARCHAR(255) NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_comments_post_status` (`post_id`, `status`, `created_at`),
            INDEX `idx_comments_parent` (`parent_id`),
            CONSTRAINT `fk_comments_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `comments`");
    }
}
