<?php

function dd($data)
{
    echo "<pre>";
    print_r($data);
    echo "</pre>";
}

/**
 * Absolute base URL for the site (scheme + host + subfolder).
 * Uses APP_URL from .env when set (e.g. https://trendingtekno.my.id),
 * otherwise auto-detects from the current request — works on localhost
 * and production without config changes.
 */
function app_url(): string
{
    $configured = rtrim($_ENV['APP_URL'] ?? '', '/');
    if ($configured !== '') {
        return $configured;
    }

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme = $isHttps ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';

    $basePath = '';
    if (defined('BASE_URL')) {
        $basePath = rtrim(parse_url(BASE_URL, PHP_URL_PATH) ?? '', '/');
    }

    return $scheme . '://' . $host . $basePath;
}

/**
 * Template tema portal dari site_settings ('default' | 'red-black').
 * Dipakai shared/head.php — aman dipanggil walau DB gagal (fallback 'default').
 */
function theme_template(): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $cached = 'default';
    try {
        if (!class_exists('SiteSetting')) {
            require_once dirname(__DIR__) . '/models/SiteSetting.php';
        }
        $value = (new SiteSetting())->get('theme_template', 'default');
        $cached = ($value === 'red-black') ? 'red-black' : 'default';
    } catch (Throwable $e) {
        $cached = 'default';
    }

    return $cached;
}

/**
 * Build an absolute URL for a given path (e.g. url('post/my-article'))
 */
function url(string $path = ''): string
{
    return app_url() . '/' . ltrim($path, '/');
}

/**
 * Absolute URL of the current request — used for <link rel="canonical">
 * and og:url. Tracking parameters (utm_*, fbclid, gclid, ref) are stripped,
 * other query params (e.g. ?page=2) are kept.
 */
function current_url(): string
{
    $uri = explode('#', $_SERVER['REQUEST_URI'] ?? '/')[0];

    // Strip subfolder prefix so it isn't doubled with app_url()
    $basePath = '';
    if (defined('BASE_URL')) {
        $basePath = rtrim(parse_url(BASE_URL, PHP_URL_PATH) ?? '', '/');
    }
    if ($basePath !== '' && str_starts_with($uri, $basePath)) {
        $uri = substr($uri, strlen($basePath));
    }

    $path  = $uri;
    $query = '';
    if (str_contains($uri, '?')) {
        [$path, $rawQuery] = explode('?', $uri, 2);
        $keep = [];
        foreach (explode('&', $rawQuery) as $pair) {
            if ($pair === '') {
                continue;
            }
            $key = strtolower(explode('=', $pair, 2)[0]);
            if (str_starts_with($key, 'utm_') || in_array($key, ['fbclid', 'gclid', 'msclkid'], true)) {
                continue;
            }
            $keep[] = $pair;
        }
        $query = $keep ? '?' . implode('&', $keep) : '';
    }

    return rtrim(app_url(), '/') . '/' . ltrim($path, '/') . $query;
}

/**
 * Extract keywords from text using simple frequency analysis
 */
function extractKeywords(string $text, int $maxCount = 7): array
{
    $text = strip_tags($text);
    $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);
    $text = preg_replace('/\s+/u', ' ', $text);
    $text = mb_strtolower($text, 'UTF-8');

    // Remove common Indonesian stopwords
    $stopwords = [
        'dan', 'di', 'ke', 'dari', 'untuk', 'dengan', 'ini', 'itu', 'anda',
        'saya', 'kami', 'mereka', 'ia', 'sering', 'atau', 'bahwa', 'sebagai',
        'pada', 'oleh', 'ataupun', 'jika', 'karena', 'yang', 'bukan', 'adalah',
        'ada', 'dalam', 'tidak', 'lebih', 'sangat', 'memiliki', 'juga', 'dapat',
        'akan', 'sudah', 'para', 'banget', 'dengan', 'sekali', 'maka'
    ];

    $words = array_count_values(preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY));

    // Filter stopwords and short words
    $filtered = [];
    foreach ($words as $word => $count) {
        $word = trim($word);
        if (strlen($word) < 3) continue;
        if (in_array($word, $stopwords, true)) continue;
        $filtered[$word] = $count;
    }

    // Sort by frequency
    arsort($filtered);
    return array_keys(array_slice($filtered, 0, $maxCount, true));
}

/**
 * Generate SEO-friendly meta description (~150 chars)
 */
function generateMetaDescription(string $content): string
{
    // Strip HTML tags but keep readable text
    $clean = strip_tags($content);
    $clean = preg_replace('/\s+/u', ' ', $clean);

    // Take first 150 characters of meaningful content
    $description = mb_substr($clean, 0, 150, 'UTF-8');

    // Try to complete to nearest sentence
    $lastDot = strrpos($description, '.');
    if ($lastDot !== false && $lastDot > 100) {
        $description = mb_substr($description, 0, $lastDot + 1, 'UTF-8');
    }

    return trim($description) . (strlen($clean) > 150 ? '...' : '');
}

/**
 * Absolute site base URL honouring APP_URL, then BASE_URL (path-only "/v2"
 * for staging, fully-qualified URL, or empty for domain root at go-live).
 */
function site_base_url(): string
{
    $appUrl = rtrim($_ENV['APP_URL'] ?? '', '/');
    if ($appUrl !== '') {
        $basePath = defined('BASE_URL') ? rtrim(parse_url(BASE_URL, PHP_URL_PATH) ?? '', '/') : '';
        return $appUrl . $basePath;
    }
    $configured = defined('BASE_URL') ? BASE_URL : ($_ENV['BASE_URL'] ?? '');
    $basePath   = rtrim(parse_url($configured, PHP_URL_PATH) ?? '', '/');
    $scheme     = parse_url($configured, PHP_URL_SCHEME);
    $host       = parse_url($configured, PHP_URL_HOST);
    if ($scheme && $host) {
        $port = parse_url($configured, PHP_URL_PORT);
        return $scheme . '://' . $host . ($port ? ':' . $port : '') . $basePath;
    }
    $forwarded = strtolower(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')[0]));
    $scheme = in_array($forwarded, ['https', 'http'], true)
        ? $forwarded
        : ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (!preg_match('/^[A-Za-z0-9.\-]+(:\d{1,5})?$/', $host)) {
        $host = 'localhost';
    }
    return $scheme . '://' . $host . $basePath;
}

function canonical_url(string $path = ''): string
{
    return site_base_url() . '/' . ltrim($path, '/');
}

function absolute_asset_url(?string $path): string
{
    $path = trim((string) $path);
    if ($path === '') return '';
    if (preg_match('#^https?://#i', $path)) return $path;
    return canonical_url(ltrim($path, '/'));
}
