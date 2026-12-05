<?php

/**
 * CAPTCHA sederhana berbasis sesi (tanpa layanan eksternal).
 * Menghasilkan soal aritmetika kecil + token sekali pakai.
 */
class Captcha
{
    public const SESSION_KEY = 'comment_captcha';
    public const TTL = 600; // 10 menit

    /** Buat soal baru dan simpan jawabannya di sesi. */
    public static function issue(): array
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);

        if (random_int(0, 1) === 1 && $a > $b) {
            $operator = '-';
            $answer   = $a - $b;
        } else {
            $operator = '+';
            $answer   = $a + $b;
        }

        $token = bin2hex(random_bytes(12));

        $_SESSION[self::SESSION_KEY] = [
            'token'    => $token,
            'answer'   => (string) $answer,
            'issued_at'=> time(),
        ];

        return [
            'token'    => $token,
            'question' => sprintf('%d %s %d = ?', $a, $operator, $b),
        ];
    }

    /**
     * Verifikasi jawaban. Token dan jawaban harus cocok, belum kedaluwarsa,
     * dan token hanya bisa dipakai sekali.
     */
    public static function verify($token, $answer): bool
    {
        $stored = $_SESSION[self::SESSION_KEY] ?? null;
        unset($_SESSION[self::SESSION_KEY]);

        if (!is_array($stored)) {
            return false;
        }
        if (empty($stored['token']) || empty($stored['answer']) || empty($stored['issued_at'])) {
            return false;
        }
        if (!is_string($token) || !hash_equals((string) $stored['token'], $token)) {
            return false;
        }
        if (time() - (int) $stored['issued_at'] > self::TTL) {
            return false;
        }

        $answer = trim((string) $answer);
        return hash_equals((string) $stored['answer'], $answer);
    }
}
