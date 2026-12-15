<?php

/**
 * Legacy WordPress URL redirects (301).
 *
 * Sitemap/robots are handled by SitemapController; this controller only
 * keeps old WordPress permalinks and category/tag slugs working.
 */
class LegacyRedirectController extends Controller
{
    /**
     * Absolute base URL of the site, e.g. https://trendingtekno.my.id
     * (plus the subfolder path when deployed under one).
     */
    private function baseUrl(): string
    {
        $configured = defined('BASE_URL') ? BASE_URL : ($_ENV['BASE_URL'] ?? '');
        $basePath   = rtrim(parse_url($configured, PHP_URL_PATH) ?? '', '/');

        // A fully-qualified BASE_URL is the canonical origin: prefer it so
        // sitemap/robots URLs cannot be poisoned via the Host header.
        $configuredScheme = parse_url($configured, PHP_URL_SCHEME);
        $configuredHost   = parse_url($configured, PHP_URL_HOST);
        if ($configuredScheme && $configuredHost) {
            $port = parse_url($configured, PHP_URL_PORT);
            return $configuredScheme . '://' . $configuredHost
                . ($port ? ':' . $port : '') . $basePath;
        }

        // Behind a TLS-terminating proxy (Cloudflare, nginx, Railway, ...)
        // PHP sees plain HTTP; honour the forwarded scheme so URLs stay https.
        $forwardedProto = strtolower(trim(explode(',', $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')[0]));
        if ($forwardedProto === 'https' || $forwardedProto === 'http') {
            $scheme = $forwardedProto;
        } else {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        }

        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        if (!preg_match('/^[A-Za-z0-9.\-]+(:\d{1,5})?$/', $host)) {
            $host = 'localhost';
        }

        return $scheme . '://' . $host . $basePath;
    }

    private function basePath(): string
    {
        $configured = defined('BASE_URL') ? BASE_URL : ($_ENV['BASE_URL'] ?? '');
        return rtrim(parse_url($configured, PHP_URL_PATH) ?? '', '/');
    }

    private function url(string $path = ''): string
    {
        return $this->baseUrl() . '/' . ltrim($path, '/');
    }

    /**
     * Legacy WordPress permalink: GET /{slug}
     *
     * The old portal served articles at the root slug, while v2 uses
     * /post/{slug}. A permanent (301) redirect keeps the indexed URL,
     * backlinks, and shared links working after migration.
     * Unknown slugs fall through to the normal 404 page.
     */
    public function legacyPost(string $slug = ''): void
    {
        require_once 'app/models/Post.php';

        $post = $slug !== '' ? (new Post())->findBySlug($slug) : false;

        if (!$post) {
            require_once 'app/controllers/ErrorController.php';
            (new ErrorController())->notFound();
            return;
        }

        header('Location: ' . $this->url('post/' . rawurlencode($post['slug'])), true, 301);
        exit;
    }

    /**
     * Legacy WordPress category/tag URL -> 301 to the v2 archive.
     * Falls back to the normal archive when the slug still exists.
     */
    public function legacyArchive(string $kind, string $slug = ''): void
    {
        $slug = trim($slug, '/');
        $source = $kind . '/' . $slug;
        $target = null;

        $known = [
            'category/kecerdasan-buatan-ai' => 'category/artificial-intelligence',
            'category/gadget' => 'category/gadget-smartphone',
        ];
        if (isset($known[$source])) {
            $target = $known[$source];
        } else {
            try {
                require_once 'app/core/Database.php';
                $db = (new Database())->connect();
                $stmt = $db->prepare('SELECT target_path FROM legacy_redirects WHERE source_path = ? LIMIT 1');
                $stmt->execute([$source]);
                $target = $stmt->fetchColumn() ?: null;
            } catch (Throwable) {
                $target = null;
            }
        }

        if ($target) {
            header('Location: ' . $this->url($target), true, 301);
            exit;
        }

        require_once 'app/controllers/ErrorController.php';
        (new ErrorController())->notFound();
    }

    public function legacyCategory(string $slug = ''): void
    {
        // Existing v2 category wins; only unknown slugs try legacy mapping.
        require_once 'app/models/Category.php';
        if ((new Category())->findBySlug($slug)) {
            require_once 'app/controllers/client/HomeController.php';
            (new HomeController())->category($slug);
            return;
        }
        $this->legacyArchive('category', $slug);
    }

    public function legacyTag(string $slug = ''): void
    {
        require_once 'app/models/Tag.php';
        if ((new Tag())->findBySlug($slug)) {
            require_once 'app/controllers/client/HomeController.php';
            (new HomeController())->tag($slug);
            return;
        }
        $this->legacyArchive('tag', $slug);
    }
}
