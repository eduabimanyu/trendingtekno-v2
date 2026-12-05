<?php

class CreateCmsTables
{
    public function up(PDO $db): void
    {
        // 1. Categories table
        $db->exec("CREATE TABLE IF NOT EXISTS `categories` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(100) NOT NULL,
            `slug` VARCHAR(120) NOT NULL UNIQUE,
            `description` VARCHAR(255) NULL,
            `color` VARCHAR(20) DEFAULT '#0284c7',
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 2. Tags table
        $db->exec("CREATE TABLE IF NOT EXISTS `tags` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `name` VARCHAR(80) NOT NULL,
            `slug` VARCHAR(100) NOT NULL UNIQUE,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 3. Posts table
        $db->exec("CREATE TABLE IF NOT EXISTS `posts` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `title` VARCHAR(255) NOT NULL,
            `slug` VARCHAR(255) NOT NULL UNIQUE,
            `excerpt` TEXT NULL,
            `content` LONGTEXT NOT NULL,
            `thumbnail` VARCHAR(255) NULL,
            `category_id` INT UNSIGNED NULL,
            `author_id` INT UNSIGNED NOT NULL,
            `author_type` ENUM('superadmin', 'admin', 'user') NOT NULL DEFAULT 'admin',
            `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
            `views` INT UNSIGNED NOT NULL DEFAULT 0,
            `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
            `is_trending` TINYINT(1) NOT NULL DEFAULT 0,
            `reading_time` INT NOT NULL DEFAULT 3,
            `meta_title` VARCHAR(255) NULL,
            `meta_description` TEXT NULL,
            `meta_keywords` VARCHAR(255) NULL,
            `published_at` DATETIME NULL,
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX `idx_posts_status` (`status`),
            INDEX `idx_posts_published_at` (`published_at`),
            INDEX `idx_posts_featured` (`is_featured`),
            INDEX `idx_posts_trending` (`is_trending`),
            INDEX `idx_posts_category` (`category_id`),
            CONSTRAINT `fk_posts_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 4. Post Tags Pivot table
        $db->exec("CREATE TABLE IF NOT EXISTS `post_tags` (
            `post_id` INT UNSIGNED NOT NULL,
            `tag_id` INT UNSIGNED NOT NULL,
            PRIMARY KEY (`post_id`, `tag_id`),
            CONSTRAINT `fk_post_tags_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
            CONSTRAINT `fk_post_tags_tag` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 5. Site Settings table
        $db->exec("CREATE TABLE IF NOT EXISTS `site_settings` (
            `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            `key` VARCHAR(100) NOT NULL UNIQUE,
            `value` LONGTEXT NULL,
            `group` VARCHAR(50) NOT NULL DEFAULT 'general',
            `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");

        // 6. Default Seeds for Categories, Settings & Sample Post
        $categoryCheck = $db->query("SELECT COUNT(*) FROM `categories`")->fetchColumn();
        if ($categoryCheck == 0) {
            $categories = [
                ['Artificial Intelligence', 'artificial-intelligence', 'Berita dan inovasi AI terkini', '#8b5cf6'],
                ['Gadget & Smartphone', 'gadget-smartphone', 'Kabar smartphone, tablet, dan wearable device', '#3b82f6'],
                ['Hardware & PC', 'hardware-pc', 'Review komponen PC, laptop, GPU, dan prosesor', '#06b6d4'],
                ['Software & Apps', 'software-apps', 'Aplikasi, sistem operasi, dan update software terbaru', '#10b981'],
                ['Games & Console', 'games-console', 'Berita industri game, konsol, dan esports', '#f59e0b'],
                ['Startup & Bisnis Tekno', 'startup-bisnis', 'Kabar pendanaan startup dan tren industri teknologi', '#ef4444'],
                ['Tips & Tutorial', 'tips-tutorial', 'Panduan dan tips trik teknologi praktis sehari-hari', '#ec4899']
            ];

            $stmt = $db->prepare("INSERT INTO `categories` (`name`, `slug`, `description`, `color`) VALUES (?, ?, ?, ?)");
            foreach ($categories as $cat) {
                $stmt->execute($cat);
            }
        }

        $tagCheck = $db->query("SELECT COUNT(*) FROM `tags`")->fetchColumn();
        if ($tagCheck == 0) {
            $tags = [
                ['AI', 'ai'],
                ['ChatGPT', 'chatgpt'],
                ['Android', 'android'],
                ['Apple', 'apple'],
                ['Windows', 'windows'],
                ['NVIDIA', 'nvidia'],
                ['Review', 'review'],
                ['Cybersecurity', 'cybersecurity'],
                ['Google', 'google']
            ];

            $stmtTag = $db->prepare("INSERT INTO `tags` (`name`, `slug`) VALUES (?, ?)");
            foreach ($tags as $tag) {
                $stmtTag->execute($tag);
            }
        }

        $settingsCheck = $db->query("SELECT COUNT(*) FROM `site_settings`")->fetchColumn();
        if ($settingsCheck == 0) {
            $settings = [
                ['site_name', 'TrendingTekno', 'general'],
                ['site_tagline', 'Portal Berita & Tren Teknologi Terkini', 'general'],
                ['site_description', 'TrendingTekno menyajikan update berita teknologi harian, ulasan gadget, kecerdasan buatan (AI), software, dan panduan tekno praktis.', 'general'],
                ['site_logo', '', 'general'],
                ['site_favicon', '', 'general'],
                ['contact_email', 'redaksi@trendingtekno.my.id', 'contact'],
                ['social_facebook', 'https://facebook.com/trendingtekno', 'social'],
                ['social_twitter', 'https://twitter.com/trendingtekno', 'social'],
                ['social_instagram', 'https://instagram.com/trendingtekno', 'social'],
                ['social_youtube', 'https://youtube.com/@trendingtekno', 'social']
            ];

            $stmtSetting = $db->prepare("INSERT INTO `site_settings` (`key`, `value`, `group`) VALUES (?, ?, ?)");
            foreach ($settings as $setting) {
                $stmtSetting->execute($setting);
            }
        }

        // Add a sample post if empty
        $postCheck = $db->query("SELECT COUNT(*) FROM `posts`")->fetchColumn();
        if ($postCheck == 0) {
            $catId = $db->query("SELECT id FROM `categories` WHERE `slug` = 'artificial-intelligence' LIMIT 1")->fetchColumn() ?: 1;
            
            $db->prepare("INSERT INTO `posts` 
                (`title`, `slug`, `excerpt`, `content`, `category_id`, `author_id`, `author_type`, `status`, `views`, `is_featured`, `is_trending`, `reading_time`, `meta_title`, `meta_description`, `published_at`)
                VALUES (?, ?, ?, ?, ?, 1, 'admin', 'published', 125, 1, 1, 3, ?, ?, NOW())"
            )->execute([
                'Selamat Datang di TrendingTekno v2: Wajah Baru Portal Berita Teknologi',
                'selamat-datang-di-trendingtekno-v2-wajah-baru-portal-berita-teknologi',
                'TrendingTekno resmi bertransformasi dengan performa lebih kencang, tampilan modern, dan liputan teknologi yang lebih komprehensif.',
                '<p>Selamat datang di <strong>TrendingTekno v2</strong>! Kami memperbarui seluruh sistem portal berita kami guna menghadirkan pengalaman membaca berita teknologi yang lebih cepat, interaktif, dan informatif.</p><p>Mulai hari ini, Anda dapat menikmati berbagai rubrik baru mulai dari eksplorasi <em>Artificial Intelligence</em>, ulasan gadget terkini, tips keamanan digital, hingga perkembangan dunia startup teknologi di Indonesia dan global.</p><p>Terima kasih telah menjadi pembaca setia kami. Simak terus update teknologi terkini hanya di TrendingTekno!</p>',
                $catId,
                'Selamat Datang di TrendingTekno v2: Wajah Baru Portal Berita Teknologi',
                'TrendingTekno v2 resmi hadir dengan tampilan baru dan performa super kencang untuk menemani pembaca setia teknologi.'
            ]);

            $postId = (int) $db->lastInsertId();
            $tagId = $db->query("SELECT id FROM `tags` WHERE `slug` = 'ai' LIMIT 1")->fetchColumn();
            if ($postId && $tagId) {
                $db->prepare("INSERT INTO `post_tags` (`post_id`, `tag_id`) VALUES (?, ?)")->execute([$postId, $tagId]);
            }
        }
    }

    public function down(PDO $db): void
    {
        $db->exec("DROP TABLE IF EXISTS `post_tags`");
        $db->exec("DROP TABLE IF EXISTS `posts`");
        $db->exec("DROP TABLE IF EXISTS `tags`");
        $db->exec("DROP TABLE IF EXISTS `categories`");
        $db->exec("DROP TABLE IF EXISTS `site_settings`");
    }
}
