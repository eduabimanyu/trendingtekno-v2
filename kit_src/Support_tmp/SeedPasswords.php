<?php

/**
 * Rotates the seeded demo accounts away from any known/default password.
 *
 * starter.sql intentionally ships a hash of a random, discarded secret,
 * so the seeded accounts cannot be logged into until this rotation runs
 * (automatically after `php kit db:seed` / `php kit db:fresh`, or manually
 * via `php kit db:seed-passwords` after a phpMyAdmin import).
 *
 * Passwords are generated per account and printed ONCE to the terminal.
 * The owner may pin them instead via .env:
 *   SEED_SUPERADMIN_PASSWORD, SEED_ADMIN_PASSWORD, SEED_USER_PASSWORD
 * (SEED_USER_PASSWORD applies to every seeded demo user).
 */
class SeedPasswords
{
    /** table => [env override key, seeded emails] */
    private const ACCOUNTS = [
        'super_admins' => ['SEED_SUPERADMIN_PASSWORD', ['superadmin@starter.com']],
        'admins'       => ['SEED_ADMIN_PASSWORD',      ['admin@starter.com']],
        'users'        => ['SEED_USER_PASSWORD',       [
            'alice@example.com', 'bob@example.com', 'carol@example.com',
            'david@example.com', 'eva@example.com',
        ]],
    ];

    public static function rotate(PDO $pdo): void
    {
        Output::line();
        Output::warn('Seed account passwords (shown ONCE — save them now):');

        foreach (self::ACCOUNTS as $table => [$envKey, $emails]) {
            $override = trim((string) ($_ENV[$envKey] ?? ''));
            if ($override !== '' && (strlen($override) < 12 || strcasecmp($override, 'password') === 0)) {
                throw new RuntimeException(
                    "$envKey is too weak (minimum 12 characters, and not \"password\"). " .
                    'Fix it in .env or leave it empty to auto-generate.'
                );
            }

            $stmt = $pdo->prepare("UPDATE `$table` SET `password` = ? WHERE `email` = ?");
            foreach ($emails as $email) {
                $plain = $override !== '' ? $override : self::generate();
                $stmt->execute([password_hash($plain, PASSWORD_DEFAULT), $email]);
                if ($stmt->rowCount() > 0) {
                    $source = $override !== '' ? " (from $envKey)" : '';
                    Output::line("  $email  $plain$source");
                }
            }
        }

        Output::warn('These replace any default seed password. Store them in a password manager.');
        Output::line();
    }

    private static function generate(): string
    {
        // 24 chars, URL-safe, ~144 bits of entropy.
        return rtrim(strtr(base64_encode(random_bytes(18)), '+/', '-_'), '=');
    }
}
