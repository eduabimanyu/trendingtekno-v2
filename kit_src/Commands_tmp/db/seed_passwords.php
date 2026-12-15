<?php

// Rotate seeded demo-account passwords without re-importing starter.sql.
// Use this after importing database/starter.sql manually (e.g. phpMyAdmin),
// which bypasses the automatic rotation in db:seed / db:fresh.

require_once (defined('KIT_ROOT') ? KIT_ROOT : dirname(__DIR__, 3))
    . '/kit_src/Support_tmp/SeedPasswords.php';

try {
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    SeedPasswords::rotate($pdo);
    Output::success('Seed account passwords rotated.');
} catch (Throwable $e) {
    Output::error('Password rotation failed: ' . $e->getMessage());
    exit(1);
}
