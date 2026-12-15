#!/usr/bin/env php
<?php

/**
 * WordPress → TrendingTekno CMS importer
 * --------------------------------------
 * Migrates posts, categories, tags and images from a WordPress site
 * (REST API) into the local CMS database.
 *
 * Usage:
 *   php tools/import_wordpress.php [options]
 *
 * Options:
 *   --source=URL     WordPress base URL (default: https://trendingtekno.my.id)
 *   --dry-run        Show what would be imported without writing to DB/files
 *   --update         Update posts that already exist (matched by slug)
 *   --limit=N        Only import the first N posts
 *   --only=ID1,ID2   Only import these WordPress post ids
 *   --skip-images    Do not download images (keeps remote URLs)
 *   --author=ID      Local admin id used as post author (default: 1)
 *   --help           Show this help
 *
 * Examples:
 *   php tools/import_wordpress.php --dry-run
 *   php tools/import_wordpress.php
 *   php tools/import_wordpress.php --update --limit=5
 */

$ROOT = dirname(__DIR__);

// ── Options ──────────────────────────────────────────────────
$opts = [
    'source'      => 'https://trendingtekno.my.id',
    'dry-run'     => false,
    'update'      => false,
    'limit'       => 0,
    'skip-images' => false,
    'author'      => 1,
    'only'        => [],
    'help'        => false,
];

foreach (array_slice($argv, 1) as $arg) {
    if ($arg === '--help' || $arg === '-h') {
        $opts['help'] = true;
    } elseif ($arg === '--dry-run') {
        $opts['dry-run'] = true;
    } elseif ($arg === '--update') {
        $opts['update'] = true;
    } elseif ($arg === '--skip-images') {
        $opts['skip-images'] = true;
    } elseif (str_starts_with($arg, '--source=')) {
        $opts['source'] = rtrim(substr($arg, 9), '/');
    } elseif (str_starts_with($arg, '--limit=')) {
        $opts['limit'] = max(0, (int) substr($arg, 8));
    } elseif (str_starts_with($arg, '--author=')) {
        $opts['author'] = max(1, (int) substr($arg, 9));
    } elseif (str_starts_with($arg, '--only=')) {
        $opts['only'] = array_values(array_filter(array_map('intval', explode(',', substr($arg, 7)))));
    } else {
        fwrite(STDERR, "Unknown option: {$arg}\n");
        exit(2);
    }
}

if ($opts['help']) {
    fwrite(STDOUT, "WordPress → TrendingTekno CMS importer\n\n");
    fwrite(STDOUT, "Usage: php tools/import_wordpress.php [--source=URL] [--dry-run] [--update]\n");
    fwrite(STDOUT, "       [--limit=N] [--skip-images] [--author=ID] [--only=ID1,ID2]\n");
    exit(0);
}

// ── Environment + database ───────────────────────────────────
$envPath = $ROOT . '/.env';
if (!file_exists($envPath)) {
    fwrite(STDERR, "ERROR: .env not found at {$envPath}\n");
    exit(1);
}
$env = parse_ini_file($envPath);
if ($env === false) {
    fwrite(STDERR, "ERROR: could not parse .env\n");
    exit(1);
}

try {
    $dsn = sprintf(
        'mysql:host=%s;dbname=%s;charset=utf8mb4',
        $env['DB_HOST'] ?? 'localhost',
        $env['DB_NAME'] ?? ''
    );
    $db = new PDO($dsn, $env['DB_USER'] ?? 'root', $env['DB_PASS'] ?? '', [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
    // Verify the CMS tables are present.
    $db->query('SELECT 1 FROM posts LIMIT 1');
    $db->query('SELECT 1 FROM categories LIMIT 1');
    $db->query('SELECT 1 FROM tags LIMIT 1');
} catch (Throwable $e) {
    fwrite(STDERR, "ERROR: database connection failed: {$e->getMessage()}\n");
    exit(1);
}

$authorId = (int) $opts['author'];
$author = $db->prepare('SELECT id, name FROM admins WHERE id = ? LIMIT 1');
$author->execute([$authorId]);
$authorRow = $author->fetch();
if (!$authorRow) {
    fwrite(STDERR, "ERROR: admin id {$authorId} not found. Use --author=ID with an existing admin.\n");
    exit(1);
}

// Optional migration columns/tables (added by 2026_12_15_000005).
$postColumns = $db->query('SHOW COLUMNS FROM posts')->fetchAll(PDO::FETCH_COLUMN);
$hasCaptionCols = in_array('thumbnail_alt', $postColumns, true)
    && in_array('thumbnail_caption', $postColumns, true);
$hasLegacyTable = (bool) $db->query("SHOW TABLES LIKE 'legacy_redirects'")->fetchColumn();
if (!$hasCaptionCols) {
    fwrite(STDOUT, "NOTE: posts.thumbnail_alt/thumbnail_caption missing — run migrations to keep photo captions.\n");
}

$recordLegacyRedirect = function (string $source, string $target) use ($db, $opts, $hasLegacyTable): void {
    if ($opts['dry-run'] || !$hasLegacyTable || $source === $target) {
        return;
    }
    $stmt = $db->prepare(
        'INSERT INTO legacy_redirects (source_path, target_path) VALUES (?, ?)
         ON DUPLICATE KEY UPDATE target_path = VALUES(target_path)'
    );
    $stmt->execute([trim($source, '/'), trim($target, '/')]);
};

// ── Directories ──────────────────────────────────────────────
$uploadDir = $ROOT . '/storage/uploads/posts/import';
$uploadRel = 'storage/uploads/posts/import';
$cacheDir  = $ROOT . '/storage/cache';
$logDir    = $ROOT . '/storage/logs';
foreach ([$uploadDir, $cacheDir, $logDir] as $dir) {
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        fwrite(STDERR, "ERROR: could not create {$dir}\n");
        exit(1);
    }
}

// ── HTTP client (handles InfinityFree's AES challenge) ──────
final class WpClient
{
    private string $source;
    private string $cookieFile;
    private ?string $cookie = null;
    private bool $skipImages;
    private string $uploadDir;
    private string $uploadRel;

    /** @var array<string,string> url => relative path */
    private array $imageCache = [];

    public int $imagesDownloaded = 0;
    public int $imagesReused = 0;
    public int $imagesFailed = 0;

    /** @var list<string> */
    public array $errors = [];

    /** @var array<string,string> lowercase header => value (last response) */
    public array $lastHeaders = [];

    public function __construct(
        string $source,
        string $cookieFile,
        bool $skipImages,
        string $uploadDir,
        string $uploadRel
    ) {
        $this->source      = rtrim($source, '/');
        $this->cookieFile  = $cookieFile;
        $this->skipImages  = $skipImages;
        $this->uploadDir   = $uploadDir;
        $this->uploadRel   = $uploadRel;
        if (is_file($cookieFile)) {
            $saved = trim((string) file_get_contents($cookieFile));
            if ($saved !== '') {
                $this->cookie = $saved;
            }
        }
    }

    public function get(string $url, bool $follow = false): array
    {
        for ($attempt = 0; $attempt < 3; $attempt++) {
            [$code, $headers, $body, $err] = $this->rawGet($url, $follow);

            if ($body !== '' && (str_contains($body, 'slowAES') || str_contains($body, 'toNumbers('))) {
                $cookie = $this->solveChallenge($body);
                if ($cookie !== null) {
                    $url = preg_replace('/[?&]i=\d+/', '', $url) ?? $url;
                    $sep = str_contains($url, '?') ? '&' : '?';
                    $url .= $sep . 'i=' . ($attempt + 1);
                    continue;
                }
            }

            return [$code, $headers, $body, $err];
        }

        return [0, '', '', 'challenge not solved'];
    }

    private function rawGet(string $url, bool $follow): array
    {
        // Same-host HTTP source (internal fetch): rewrite https URLs of the
        // same host to http so image/API fetches avoid a broken TLS chain.
        if (str_starts_with($this->source, 'http://')) {
            $httpsSource = 'https://' . substr($this->source, 7);
            if (str_starts_with($url, $httpsSource)) {
                $url = $this->source . substr($url, strlen($httpsSource));
            }
        }
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER         => true,
            CURLOPT_FOLLOWLOCATION => $follow,
            CURLOPT_MAXREDIRS      => 5,
            CURLOPT_TIMEOUT        => 120,
            CURLOPT_CONNECTTIMEOUT => 20,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0 Safari/537.36',
            CURLOPT_HTTPHEADER      => ['Accept: */*'],
        ]);
        $caBundle = __DIR__ . '/cacert.pem';
        if (is_file($caBundle)) {
            curl_setopt($ch, CURLOPT_CAINFO, $caBundle);
        }
        if ($this->cookie !== null) {
            curl_setopt($ch, CURLOPT_COOKIE, $this->cookie);
        }

        $response  = curl_exec($ch);
        $code      = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $headerLen = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
        $err       = curl_error($ch);
        curl_close($ch);

        if ($response === false) {
            return [0, '', '', $err !== '' ? $err : 'curl failed'];
        }

        $headers = substr((string) $response, 0, $headerLen);
        $body    = substr((string) $response, $headerLen);
        $this->lastHeaders = $this->parseHeaders($headers);

        return [$code, $headers, $body, ''];
    }

    private function parseHeaders(string $headers): array
    {
        $out = [];
        foreach (preg_split('/\r?\n/', $headers) as $line) {
            if (!str_contains($line, ':')) {
                continue;
            }
            [$key, $value] = explode(':', $line, 2);
            $out[strtolower(trim($key))] = trim($value);
        }
        return $out;
    }

    private function solveChallenge(string $html): ?string
    {
        if (!preg_match(
            '/toNumbers\("([0-9a-f]+)"\),\s*b\s*=\s*toNumbers\("([0-9a-f]+)"\),\s*c\s*=\s*toNumbers\("([0-9a-f]+)"\)/',
            $html,
            $m
        )) {
            return null;
        }

        $key = hex2bin($m[1]);
        $iv  = hex2bin($m[2]);
        $ct  = hex2bin($m[3]);
        if ($key === false || $iv === false || $ct === false) {
            return null;
        }

        $plain = openssl_decrypt($ct, 'aes-128-cbc', $key, OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING, $iv);
        if ($plain === false) {
            return null;
        }

        $this->cookie = '__test=' . bin2hex($plain);
        @file_put_contents($this->cookieFile, $this->cookie);

        return $this->cookie;
    }

    public function api(string $path): array
    {
        $url = $this->source . '/wp-json/wp/v2/' . ltrim($path, '/');
        [$code, $headers, $body, $err] = $this->get($url);

        if ($code === 0 || $err !== '') {
            throw new RuntimeException("API request failed ({$url}): {$err}");
        }

        $data = json_decode($body, true);
        if (!is_array($data)) {
            $preview = preg_replace('/\s+/', ' ', substr($body, 0, 300)) ?? '';
            throw new RuntimeException(
                "API returned invalid JSON ({$url}), HTTP {$code}, " .
                'body ' . strlen($body) . " bytes: {$preview}"
            );
        }

        return $data;
    }

    public function apiAll(string $endpoint): array
    {
        $all   = [];
        $page  = 1;
        $total = 0;

        do {
            $sep  = str_contains($endpoint, '?') ? '&' : '?';
            $data = $this->api($endpoint . $sep . 'per_page=100&page=' . $page);

            // WP returns an error object for out-of-range pages.
            if (isset($data['code'])) {
                break;
            }
            if ($data === [] || !isset($data[0])) {
                break;
            }

            $all  = array_merge($all, $data);
            $total = (int) ($this->lastHeaders['x-wp-totalpages'] ?? 0);

            if ($total > 0 && $page >= $total) {
                break;
            }
            if ($total === 0 && count($data) < 100) {
                break;
            }

            $page++;
        } while ($page <= 100);

        return $all;
    }

    public function absolute(string $url): string
    {
        $url = html_entity_decode(trim($url), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if ($url === '' || str_starts_with($url, 'data:')) {
            return '';
        }
        if (str_starts_with($url, '//')) {
            return 'https:' . $url;
        }
        if (str_starts_with($url, '/')) {
            return $this->source . $url;
        }
        if (!preg_match('#^https?://#i', $url)) {
            return $this->source . '/' . ltrim($url, '/');
        }
        return $url;
    }

    public function downloadImage(string $rawUrl): ?string
    {
        if ($this->skipImages) {
            return null;
        }

        $url = $this->absolute($rawUrl);
        if ($url === '') {
            return null;
        }
        if (isset($this->imageCache[$url])) {
            $this->imagesReused++;
            return $this->imageCache[$url];
        }

        [$code, $headers, $body, $err] = $this->get($url, true);
        $contentType = strtolower((string) ($this->lastHeaders['content-type'] ?? ''));

        if ($code !== 200 || $body === '' || $err !== '') {
            $this->imagesFailed++;
            $this->errors[] = "image {$code}: {$url}" . ($err !== '' ? " ({$err})" : '');
            return null;
        }
        if (str_contains($contentType, 'text/html') || str_contains($contentType, 'svg')) {
            $this->imagesFailed++;
            $this->errors[] = "image rejected ({$contentType}): {$url}";
            return null;
        }

        $ext = $this->resolveExtension($url, $contentType);
        if ($ext === null) {
            $this->imagesFailed++;
            $this->errors[] = "image type unsupported ({$contentType}): {$url}";
            return null;
        }

        $path      = (string) (parse_url($url, PHP_URL_PATH) ?? '');
        $base      = rawurldecode(basename($path));
        $base      = preg_replace('/\.(?:jpe?g|png|gif)\.(webp|avif)$/i', '.$1', $base) ?? $base;
        $base      = preg_replace('/[^A-Za-z0-9._-]+/', '-', $base) ?? 'image';
        $base      = trim($base, '-_.');
        if ($base === '') {
            $base = 'image.' . $ext;
        }
        if (!str_ends_with(strtolower($base), '.' . $ext)) {
            $base = preg_replace('/\.[A-Za-z0-9]+$/', '', $base) . '.' . $ext;
        }
        if (strlen($base) > 90) {
            $base = substr($base, 0, 80) . '.' . $ext;
        }

        $filename = 'wp-' . substr(sha1($url), 0, 10) . '-' . $base;
        $dest     = $this->uploadDir . '/' . $filename;

        if (file_put_contents($dest, $body) === false) {
            $this->imagesFailed++;
            $this->errors[] = "image write failed: {$dest}";
            return null;
        }

        $rel = $this->uploadRel . '/' . $filename;
        $this->imageCache[$url] = $rel;
        $this->imagesDownloaded++;

        return $rel;
    }

    private function resolveExtension(string $url, string $contentType): ?string
    {
        $map = [
            'image/jpeg' => 'jpg',
            'image/jpg'  => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
            'image/avif' => 'avif',
        ];
        if (isset($map[$contentType])) {
            return $map[$contentType];
        }

        $path = strtolower((string) parse_url($url, PHP_URL_PATH));
        if (preg_match('/\.(jpe?g|png|gif|webp|avif)$/', $path, $m)) {
            return $m[1] === 'jpeg' ? 'jpg' : $m[1];
        }

        return null;
    }

    public function rewriteContent(string $html): string
    {
        // Remove WordPress block comments and normal HTML comments.
        $html = preg_replace('/<!--.*?-->/s', '', $html) ?? $html;

        // Download and localise inline images.
        $html = preg_replace_callback('/<img\b[^>]*>/i', function (array $m): string {
            $tag = $m[0];
            if (!preg_match('/\bsrc\s*=\s*(["\'])(.*?)\1/i', $tag, $sm)) {
                return $tag;
            }

            $local = $this->downloadImage($sm[2]);
            if ($local !== null) {
                $tag = preg_replace(
                    '/\bsrc\s*=\s*(["\']).*?\1/i',
                    'src="' . htmlspecialchars($local, ENT_QUOTES, 'UTF-8') . '"',
                    $tag,
                    1
                ) ?? $tag;
            }

            // WordPress responsive attributes are no longer valid after localising.
            $tag = preg_replace('/\s(?:srcset|sizes|loading|decoding)\s*=\s*(["\']).*?\1/i', '', $tag) ?? $tag;

            return $tag;
        }, $html) ?? $html;

        // Keep only video embeds from known providers.
        $html = preg_replace_callback('/<iframe\b[^>]*>.*?<\/iframe>/is', function (array $m): string {
            $tag = html_entity_decode($m[0], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (!preg_match('#(?:youtube\.com|youtu\.be|youtube-nocookie\.com|vimeo\.com)#i', $tag)) {
                return '';
            }
            return $tag;
        }, $html) ?? $html;

        // Drop WordPress-only classes but keep alignment helpers.
        $html = preg_replace_callback('/\sclass=(["\'])(.*?)\1/i', function (array $m): string {
            $classes = preg_split('/\s+/', trim($m[2])) ?: [];
            $keep    = [];
            foreach ($classes as $class) {
                if ($class === '') {
                    continue;
                }
                if (preg_match('/^(?:wp-block-|wp-image-|size-|is-layout-|is-style-|has-(?!text-align-center))/', $class)) {
                    continue;
                }
                $keep[] = $class;
            }
            return $keep === [] ? '' : ' class="' . implode(' ', $keep) . '"';
        }, $html) ?? $html;

        // Remove empty paragraphs left behind by the block editor.
        $html = preg_replace('/<p[^>]*>\s*(?:&nbsp;|\s)*<\/p>/i', '', $html) ?? $html;

        return trim($html);
    }
}

// ── Helpers ──────────────────────────────────────────────────
function decodeText(?string $html): string
{
    $text = html_entity_decode((string) $html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = strip_tags($text);
    return trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
}

function slugify(string $text): string
{
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = mb_strtolower($text, 'UTF-8');
    $text = preg_replace('/[^a-z0-9-]+/u', '-', $text) ?? $text;
    return trim(preg_replace('/-+/', '-', $text) ?? $text, '-');
}

function isJunkTag(string $name): bool
{
    $name = trim($name);
    $lower = mb_strtolower($name, 'UTF-8');

    if ($name === '' || in_array($lower, ['tentu', 'ya', 'baik', 'ok', 'terima kasih'], true)) {
        return true;
    }

    foreach ([
        'berikut adalah',
        'dipisahkan dengan',
        'saran tag',
        'tag seo',
        'relevan dan populer',
        'koma dan spasi',
        'dan spasi:',
    ] as $phrase) {
        if (str_contains($lower, $phrase)) {
            return true;
        }
    }

    if (mb_strlen($name, 'UTF-8') > 45) {
        return true;
    }
    if (count(preg_split('/\s+/u', $name) ?: []) > 6) {
        return true;
    }
    if (str_contains($name, ',')) {
        return true;
    }
    if (str_contains($name, ':') && mb_strlen($name, 'UTF-8') > 30) {
        return true;
    }

    return false;
}

function generateExcerpt(string $content): string
{
    $text = decodeText($content);
    if (mb_strlen($text, 'UTF-8') <= 180) {
        return $text;
    }
    return rtrim(mb_substr($text, 0, 177, 'UTF-8')) . '...';
}

/** Extract Yoast SEO title/description from a WP REST post, if present. */
function yoastMeta(array $wpPost): array
{
    $title = '';
    $desc  = '';
    $json  = $wpPost['yoast_head_json'] ?? null;
    if (is_array($json)) {
        $title = decodeText((string) ($json['title'] ?? ''));
        $desc  = decodeText((string) ($json['description'] ?? ''));
        // Yoast appends " - Site Name" / separator variants; keep as-is:
        // it is exactly what search engines saw on the old site.
    }
    $meta = $wpPost['meta'] ?? null;
    if (is_array($meta)) {
        if ($title === '' && !empty($meta['_yoast_wpseo_title'])) {
            $title = decodeText((string) $meta['_yoast_wpseo_title']);
        }
        if ($desc === '' && !empty($meta['_yoast_wpseo_metadesc'])) {
            $desc = decodeText((string) $meta['_yoast_wpseo_metadesc']);
        }
    }
    if (($title === '' || $desc === '') && !empty($wpPost['yoast_head']) && is_string($wpPost['yoast_head'])) {
        if ($title === '' && preg_match('/<title>(.*?)<\/title>/is', $wpPost['yoast_head'], $m)) {
            $title = decodeText($m[1]);
        }
        if ($desc === '' && preg_match('/<meta[^>]+name=["\']description["\'][^>]+content=["\'](.*?)["\']/is', $wpPost['yoast_head'], $m)) {
            $desc = decodeText($m[1]);
        }
    }
    return [$title, $desc];
}

function categoryColor(string $slug): string
{
    $colors = ['#0284c7', '#8b5cf6', '#3b82f6', '#06b6d4', '#10b981', '#f59e0b', '#ef4444', '#ec4899', '#f7931a'];
    $index  = crc32($slug) % count($colors);
    return $colors[$index];
}

// ── Load WordPress data ──────────────────────────────────────
$client = new WpClient(
    $opts['source'],
    $cacheDir . '/wp_import_cookie.txt',
    (bool) $opts['skip-images'] || (bool) $opts['dry-run'],
    $uploadDir,
    $uploadRel
);

fwrite(STDOUT, "Source : {$opts['source']}\n");
fwrite(STDOUT, "Target : {$env['DB_NAME']} @ {$env['DB_HOST']}\n");
fwrite(STDOUT, "Author : {$authorRow['name']} (id {$authorId})\n");
fwrite(STDOUT, 'Mode   : ' . ($opts['dry-run'] ? 'DRY RUN (no writes)' : 'IMPORT') . "\n\n");

try {
    fwrite(STDOUT, "Fetching posts...\n");
    $wpPosts = $client->apiAll('posts?orderby=date&order=asc');

    fwrite(STDOUT, "Fetching categories...\n");
    $wpCategories = $client->apiAll('categories');

    fwrite(STDOUT, "Fetching tags...\n");
    $wpTags = $client->apiAll('tags');

    fwrite(STDOUT, "Fetching media...\n");
    $wpMedia = $client->apiAll('media');
} catch (Throwable $e) {
    fwrite(STDERR, "ERROR: {$e->getMessage()}\n");
    exit(1);
}

if ($opts['limit'] > 0) {
    $wpPosts = array_slice($wpPosts, 0, $opts['limit']);
}

if ($opts['only'] !== []) {
    $wpPosts = array_values(array_filter(
        $wpPosts,
        static fn (array $post): bool => in_array((int) ($post['id'] ?? 0), $opts['only'], true)
    ));
}

$categoriesById = [];
foreach ($wpCategories as $category) {
    if (isset($category['id'])) {
        $categoriesById[(int) $category['id']] = $category;
    }
}

$tagsById = [];
foreach ($wpTags as $tag) {
    if (isset($tag['id'])) {
        $tagsById[(int) $tag['id']] = $tag;
    }
}

$mediaById = [];
foreach ($wpMedia as $media) {
    if (isset($media['id'])) {
        $mediaById[(int) $media['id']] = $media;
    }
}

fwrite(STDOUT, sprintf(
    "Loaded %d posts, %d categories, %d tags, %d media.\n\n",
    count($wpPosts),
    count($categoriesById),
    count($tagsById),
    count($mediaById)
));

// ── Local category resolution ────────────────────────────────
/** @var array<string,int> wordpress category slug => local id */
$categoryMap = [
    'gadget'                => 'gadget-smartphone',
    'kecerdasan-buatan-ai'  => 'artificial-intelligence',
];
$localCategoryCache = [];
$categoriesCreated  = 0;

$findCategory = $db->prepare('SELECT id FROM categories WHERE slug = ? LIMIT 1');
$insertCategory = $db->prepare(
    'INSERT INTO categories (name, slug, description, color) VALUES (?, ?, ?, ?)'
);

$resolveCategoryInner = function (array $wpCategory) use (
    $db,
    $findCategory,
    $insertCategory,
    $categoryMap,
    &$localCategoryCache,
    &$categoriesCreated,
    $opts
): int {
    $sourceSlug = (string) ($wpCategory['slug'] ?? '');
    $targetSlug = $categoryMap[$sourceSlug] ?? $sourceSlug;
    if ($targetSlug === '') {
        return 0;
    }

    if (isset($localCategoryCache[$targetSlug])) {
        return $localCategoryCache[$targetSlug];
    }

    $findCategory->execute([$targetSlug]);
    $id = (int) $findCategory->fetchColumn();
    if ($id > 0) {
        return $localCategoryCache[$targetSlug] = $id;
    }

    // Map to an existing category with the same slug if it was created earlier.
    if (isset($localCategoryCache[$targetSlug])) {
        return $localCategoryCache[$targetSlug];
    }

    $name = decodeText($wpCategory['name'] ?? $targetSlug);
    $name = mb_substr($name !== '' ? $name : $targetSlug, 0, 100, 'UTF-8');
    $desc = decodeText($wpCategory['description'] ?? '');
    $desc = $desc !== '' ? mb_substr($desc, 0, 250, 'UTF-8') : null;

    if ($opts['dry-run']) {
        $categoriesCreated++;
        return $localCategoryCache[$targetSlug] = -1;
    }

    $insertCategory->execute([$name, $targetSlug, $desc, categoryColor($targetSlug)]);
    $categoriesCreated++;

    return $localCategoryCache[$targetSlug] = (int) $db->lastInsertId();
};

$resolveCategory = function (array $wpCategory) use ($resolveCategoryInner, $categoryMap, $recordLegacyRedirect): int {
    $id = $resolveCategoryInner($wpCategory);
    $sourceSlug = (string) ($wpCategory['slug'] ?? '');
    $targetSlug = $categoryMap[$sourceSlug] ?? $sourceSlug;
    if ($sourceSlug !== '' && $targetSlug !== '') {
        $recordLegacyRedirect('category/' . $sourceSlug, 'category/' . $targetSlug);
    }
    return $id;
};

// ── Local tag resolution ─────────────────────────────────────
$findTag = $db->prepare('SELECT id FROM tags WHERE slug = ? LIMIT 1');
$insertTag = $db->prepare('INSERT INTO tags (name, slug) VALUES (?, ?)');
/** @var array<string,int> tag slug => local id */
$tagCache = [];
$tagsCreated = 0;
$tagsSkipped = 0;

$resolveTag = function (array $wpTag) use (
    $db,
    $findTag,
    $insertTag,
    &$tagCache,
    &$tagsCreated,
    &$tagsSkipped,
    $opts
): int {
    $name = decodeText($wpTag['name'] ?? '');
    if (isJunkTag($name)) {
        $tagsSkipped++;
        return 0;
    }

    $name = mb_substr($name, 0, 80, 'UTF-8');
    $slug = trim((string) ($wpTag['slug'] ?? ''));
    if ($slug === '') {
        $slug = slugify($name);
    }
    $slug = mb_substr($slug, 0, 100, 'UTF-8');
    if ($slug === '') {
        $tagsSkipped++;
        return 0;
    }

    if (isset($tagCache[$slug])) {
        return $tagCache[$slug];
    }

    $findTag->execute([$slug]);
    $id = (int) $findTag->fetchColumn();
    if ($id > 0) {
        return $tagCache[$slug] = $id;
    }

    if ($opts['dry-run']) {
        $tagsCreated++;
        return $tagCache[$slug] = -1 * (abs(crc32($slug)) + 1);
    }

    $insertTag->execute([$name, $slug]);
    $tagsCreated++;

    return $tagCache[$slug] = (int) $db->lastInsertId();
};

// ── Prepared statements ─────────────────────────────────────
$findPostBySlug = $db->prepare('SELECT id FROM posts WHERE slug = ? LIMIT 1');
$captionColsSql = $hasCaptionCols ? ', thumbnail_alt, thumbnail_caption' : '';
$captionValsSql = $hasCaptionCols ? ', ?, ?' : '';
$insertPost = $db->prepare(
    'INSERT INTO posts
        (title, slug, excerpt, content, thumbnail' . $captionColsSql . ', category_id, author_id, author_type,
         status, views, is_featured, is_trending, reading_time,
         meta_title, meta_description, meta_keywords, published_at, created_at, updated_at)
     VALUES (?, ?, ?, ?, ?' . $captionValsSql . ', ?, ?, ?, ?, 0, 0, 0, ?, ?, ?, ?, ?, ?, ?)'
);
$captionSetSql = $hasCaptionCols
    ? ', thumbnail_alt = COALESCE(?, thumbnail_alt), thumbnail_caption = COALESCE(?, thumbnail_caption)'
    : '';
$updatePost = $db->prepare(
    'UPDATE posts SET
        title = ?, slug = ?, excerpt = ?, content = ?, thumbnail = COALESCE(?, thumbnail)' . $captionSetSql . ',
        category_id = ?, status = ?, reading_time = ?,
        meta_title = ?, meta_description = ?, meta_keywords = ?,
        published_at = ?, updated_at = ?
     WHERE id = ?'
);
$deletePostTags = $db->prepare('DELETE FROM post_tags WHERE post_id = ?');
$insertPostTag = $db->prepare('INSERT IGNORE INTO post_tags (post_id, tag_id) VALUES (?, ?)');

// ── Import loop ──────────────────────────────────────────────
$stats = [
    'inserted' => 0,
    'updated'  => 0,
    'skipped'  => 0,
    'failed'   => 0,
];
$report = [];

foreach ($wpPosts as $wpPost) {
    $wpId = (int) ($wpPost['id'] ?? 0);
    $title = decodeText($wpPost['title']['rendered'] ?? '');
    $slug  = trim((string) ($wpPost['slug'] ?? ''));
    if ($slug === '') {
        $slug = slugify($title);
    }
    $slug = rawurldecode($slug);

    if ($wpId === 0 || $title === '' || $slug === '') {
        $stats['failed']++;
        $report[] = [$wpId, $slug, 'failed: missing id/title/slug', '', 0, 0, ''];
        continue;
    }

    // Category (first WordPress category = primary; extra ones become tags).
    $primaryCategory = null;
    $extraCategoryNames = [];
    $wpCategoryIds = array_map('intval', (array) ($wpPost['categories'] ?? []));
    foreach ($wpCategoryIds as $index => $categoryId) {
        if (!isset($categoriesById[$categoryId])) {
            continue;
        }
        if ($primaryCategory === null) {
            $primaryCategory = $categoriesById[$categoryId];
        } else {
            $extraCategoryNames[] = decodeText($categoriesById[$categoryId]['name'] ?? '');
        }
    }

    $categoryId = $primaryCategory !== null ? $resolveCategory($primaryCategory) : 0;

    // Tags: attached WordPress tags + additional category names.
    $tagIds = [];
    foreach ((array) ($wpPost['tags'] ?? []) as $tagId) {
        $tagId = (int) $tagId;
        if (isset($tagsById[$tagId])) {
            $resolved = $resolveTag($tagsById[$tagId]);
            if ($resolved !== 0) {
                $tagIds[$resolved] = $resolved;
            }
        }
    }
    foreach ($extraCategoryNames as $extraName) {
        if ($extraName === '') {
            continue;
        }
        $resolved = $resolveTag(['name' => $extraName, 'slug' => slugify($extraName)]);
        $recordLegacyRedirect('category/' . slugify($extraName), 'tag/' . slugify($extraName));
        if ($resolved !== 0) {
            $tagIds[$resolved] = $resolved;
        }
    }

    // Excerpt: prefer WordPress excerpt, fall back to first content text.
    $excerpt = decodeText($wpPost['excerpt']['rendered'] ?? '');
    $excerpt = preg_replace('/\s*\[(?:…|\.\.\.|&hellip;)\]\s*$/u', '', $excerpt) ?? $excerpt;
    if (mb_strlen($excerpt, 'UTF-8') > 300) {
        $excerpt = mb_substr($excerpt, 0, 297, 'UTF-8') . '...';
    }

    // Content cleanup + image localisation.
    $content = $client->rewriteContent((string) ($wpPost['content']['rendered'] ?? ''));
    if ($content === '') {
        $content = '<p>' . htmlspecialchars($excerpt !== '' ? $excerpt : $title, ENT_QUOTES, 'UTF-8') . '</p>';
    }
    if ($excerpt === '') {
        $excerpt = generateExcerpt($content);
    }

    // Featured image (+ alt text and caption/credit from WP media).
    $thumbnail = null;
    $thumbnailAlt = null;
    $thumbnailCaption = null;
    $featuredId = (int) ($wpPost['featured_media'] ?? 0);
    if ($featuredId > 0) {
        $media = $mediaById[$featuredId] ?? null;
        if ($media === null && !$opts['dry-run']) {
            try {
                $media = $client->api('media/' . $featuredId);
            } catch (Throwable) {
                $media = null;
            }
        }
        if (!empty($media['source_url'])) {
            $thumbnail = $client->downloadImage((string) $media['source_url']);
            $alt = decodeText((string) ($media['alt_text'] ?? ''));
            $thumbnailAlt = $alt !== '' ? mb_substr($alt, 0, 255, 'UTF-8') : null;
            $caption = decodeText((string) ($media['caption']['rendered'] ?? ''));
            $thumbnailCaption = $caption !== '' ? $caption : null;
        }
    }

    // Fallback thumbnail: first downloaded image inside the article.
    if ($thumbnail === null && !$opts['skip-images']) {
        if (preg_match('/<img\b[^>]*\bsrc\s*=\s*(["\'])(.*?)\1/i', $content, $imgMatch)) {
            $src = $imgMatch[2];
            if (!str_starts_with($src, 'http') && $src !== '') {
                $thumbnail = $src;
            }
        }
    }

    // Fallback: if an inline image could not be downloaded, reuse the featured
    // image instead of leaving a broken hotlink in the article.
    if ($thumbnail !== null && !$opts['skip-images'] && !$opts['dry-run']) {
        $content = preg_replace_callback('/<img\b[^>]*>/i', function (array $m) use ($thumbnail): string {
            if (!preg_match('/\bsrc\s*=\s*(["\'])(.*?)\1/i', $m[0], $sm)) {
                return $m[0];
            }
            $src = $sm[2];
            if (str_starts_with($src, 'storage/')) {
                return $m[0];
            }
            if (!preg_match('#^https?://#i', $src)) {
                return $m[0];
            }
            return preg_replace(
                '/\bsrc\s*=\s*(["\']).*?\1/i',
                'src="' . htmlspecialchars($thumbnail, ENT_QUOTES, 'UTF-8') . '"',
                $m[0],
                1
            ) ?? $m[0];
        }, $content) ?? $content;
    }

    // Reading time (~200 words/minute).
    $wordCount   = str_word_count(decodeText($content));
    $readingTime = max(1, (int) ceil($wordCount / 200));

    $publishedAt = date('Y-m-d H:i:s', strtotime((string) ($wpPost['date'] ?? 'now')) ?: time());
    $updatedAt   = date(
        'Y-m-d H:i:s',
        strtotime((string) ($wpPost['modified'] ?? $wpPost['date'] ?? 'now')) ?: time()
    );
    [$yoastTitle, $yoastDesc] = yoastMeta($wpPost);
    $metaTitle = mb_substr($yoastTitle !== '' ? $yoastTitle : $title, 0, 255, 'UTF-8');
    $metaDesc  = mb_substr($yoastDesc !== '' ? $yoastDesc : $excerpt, 0, 500, 'UTF-8');

    // Build a clean keyword list from the tags actually attached to this post.
    $tagNames = [];
    foreach ((array) ($wpPost['tags'] ?? []) as $tagId) {
        $tagId = (int) $tagId;
        if (isset($tagsById[$tagId])) {
            $name = decodeText($tagsById[$tagId]['name'] ?? '');
            if (!isJunkTag($name)) {
                $tagNames[] = $name;
            }
        }
    }
    $metaKeys = mb_substr(implode(', ', array_unique($tagNames)), 0, 255, 'UTF-8');

    // Existing post?
    $findPostBySlug->execute([$slug]);
    $existingId = (int) $findPostBySlug->fetchColumn();

    if ($existingId > 0 && !$opts['update']) {
        $stats['skipped']++;
        $report[] = [$wpId, $slug, 'skipped: already exists', $primaryCategory['name'] ?? '', count($tagIds), 0, $thumbnail ?? ''];
        fwrite(STDOUT, "[SKIP] {$wpId} {$slug}\n");
        continue;
    }

    if ($opts['dry-run']) {
        $stats[$existingId > 0 ? 'updated' : 'inserted']++;
        $report[] = [
            $wpId,
            $slug,
            $existingId > 0 ? 'would update' : 'would insert',
            $primaryCategory['name'] ?? '',
            count($tagIds),
            substr_count(strtolower($content), '<img'),
            $thumbnail ?? '',
        ];
        fwrite(STDOUT, sprintf(
            "[PLAN] %-5d %-55s cat=%-22s tags=%-2d img=%-2d\n",
            $wpId,
            mb_substr($title, 0, 55, 'UTF-8'),
            $primaryCategory['name'] ?? '-',
            count($tagIds),
            substr_count(strtolower($content), '<img')
        ));
        continue;
    }

    try {
        $db->beginTransaction();

        if ($existingId > 0) {
            $updatePost->execute(array_merge([
                $title,
                $slug,
                $excerpt,
                $content,
                $thumbnail,
            ], $hasCaptionCols ? [$thumbnailAlt, $thumbnailCaption] : [], [
                $categoryId > 0 ? $categoryId : null,
                'published',
                $readingTime,
                $metaTitle,
                $metaDesc,
                $metaKeys !== '' ? $metaKeys : null,
                $publishedAt,
                $updatedAt,
                $existingId,
            ]));
            $postId = $existingId;
            $stats['updated']++;
            $status = 'updated';
        } else {
            $insertPost->execute(array_merge([
                $title,
                $slug,
                $excerpt,
                $content,
                $thumbnail,
            ], $hasCaptionCols ? [$thumbnailAlt, $thumbnailCaption] : [], [
                $categoryId > 0 ? $categoryId : null,
                $authorId,
                'admin',
                'published',
                $readingTime,
                $metaTitle,
                $metaDesc,
                $metaKeys !== '' ? $metaKeys : null,
                $publishedAt,
                $publishedAt,
                $updatedAt,
            ]));
            $postId = (int) $db->lastInsertId();
            $stats['inserted']++;
            $status = 'inserted';
        }

        // Replace tags.
        $deletePostTags->execute([$postId]);
        foreach ($tagIds as $tagId) {
            $insertPostTag->execute([$postId, $tagId]);
        }

        $db->commit();

        $report[] = [
            $wpId,
            $slug,
            $status,
            $primaryCategory['name'] ?? '',
            count($tagIds),
            substr_count(strtolower($content), '<img'),
            $thumbnail ?? '',
        ];
        fwrite(STDOUT, sprintf(
            "[OK]   %-5d %-55s cat=%-22s tags=%-2d img=%-2d\n",
            $wpId,
            mb_substr($title, 0, 55, 'UTF-8'),
            $primaryCategory['name'] ?? '-',
            count($tagIds),
            substr_count(strtolower($content), '<img')
        ));
    } catch (Throwable $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        $stats['failed']++;
        $report[] = [$wpId, $slug, 'failed: ' . $e->getMessage(), '', 0, 0, ''];
        fwrite(STDERR, "[FAIL] {$wpId} {$slug}: {$e->getMessage()}\n");
    }
}

// ── Summary + CSV report ─────────────────────────────────────
$summary = sprintf(
    "\nDone. inserted=%d updated=%d skipped=%d failed=%d | categories_created=%d tags_created=%d tags_skipped=%d | images_downloaded=%d images_reused=%d images_failed=%d\n",
    $stats['inserted'],
    $stats['updated'],
    $stats['skipped'],
    $stats['failed'],
    $categoriesCreated,
    $tagsCreated,
    $tagsSkipped,
    $client->imagesDownloaded,
    $client->imagesReused,
    $client->imagesFailed
);
fwrite(STDOUT, $summary);

if ($client->errors !== []) {
    fwrite(STDOUT, "\nImage issues:\n");
    foreach (array_slice($client->errors, 0, 30) as $error) {
        fwrite(STDOUT, " - {$error}\n");
    }
    if (count($client->errors) > 30) {
        fwrite(STDOUT, ' - ... ' . (count($client->errors) - 30) . " more\n");
    }
}

$reportFile = $logDir . '/wp-import-' . date('Ymd-His') . '.csv';
$fh = fopen($reportFile, 'w');
if ($fh !== false) {
    fputcsv($fh, ['wp_id', 'slug', 'status', 'category', 'tag_count', 'image_count', 'thumbnail'], ',', '"', '');
    foreach ($report as $row) {
        fputcsv($fh, $row, ',', '"', '');
    }
    fclose($fh);
    fwrite(STDOUT, "Report: {$reportFile}\n");
}

if ($opts['dry-run']) {
    fwrite(STDOUT, "\nDry run only — no database or image changes were made.\n");
}
