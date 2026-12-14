<?php

/**
 * SitemapController — sitemap.xml & robots.txt dinamis untuk SEO.
 *
 * Sitemap dibangun langsung dari database (artikel tayang, kategori, tag,
 * halaman statis) sehingga selalu sinkron dengan konten terbaru.
 */
class SitemapController extends Controller
{
    private const CHANGE_FREQ_PAGES  = 'monthly';
    private const CHANGE_FREQ_POST   = 'weekly';
    private const CHANGE_FREQ_CAT    = 'daily';
    private const CHANGE_FREQ_TAG    = 'weekly';

    public function xml(): void
    {
        require_once 'app/models/Post.php';
        require_once 'app/models/Category.php';
        require_once 'app/models/Tag.php';

        $base = app_url();
        $urls = [];

        // ── Halaman utama ──
        $urls[] = [
            'loc'        => $base . '/',
            'lastmod'    => date('c'),
            'changefreq' => 'daily',
            'priority'   => '1.0',
        ];

        // ── Halaman statis ──
        $staticPages = [
            ['path' => 'about',   'changefreq' => self::CHANGE_FREQ_PAGES, 'priority' => '0.6'],
            ['path' => 'terms',   'changefreq' => 'yearly',                'priority' => '0.3'],
            ['path' => 'privacy', 'changefreq' => 'yearly',                'priority' => '0.3'],
        ];
        foreach ($staticPages as $page) {
            $urls[] = [
                'loc'        => $base . '/' . $page['path'],
                'lastmod'    => null,
                'changefreq' => $page['changefreq'],
                'priority'   => $page['priority'],
            ];
        }

        // ── Semua artikel tayang ──
        $posts = (new Post())->getPublishedForSitemap();
        foreach ($posts as $post) {
            $lastmod = $post['updated_at'] ?: ($post['published_at'] ?? null);
            $urls[] = [
                'loc'        => $base . '/post/' . rawurlencode($post['slug']),
                'lastmod'    => $lastmod ? date('c', strtotime($lastmod)) : null,
                'changefreq' => self::CHANGE_FREQ_POST,
                'priority'   => '0.8',
            ];
        }

        // ── Kategori (yang punya artikel tayang) ──
        foreach ((new Category())->getAll() as $cat) {
            if ((int) ($cat['total_posts'] ?? 0) === 0) {
                continue;
            }
            $urls[] = [
                'loc'        => $base . '/category/' . rawurlencode($cat['slug']),
                'lastmod'    => !empty($cat['updated_at']) ? date('c', strtotime($cat['updated_at'])) : null,
                'changefreq' => self::CHANGE_FREQ_CAT,
                'priority'   => '0.6',
            ];
        }

        // ── Tag (yang punya artikel tayang) ──
        foreach ((new Tag())->getAll() as $tag) {
            if ((int) ($tag['total_posts'] ?? 0) === 0) {
                continue;
            }
            $urls[] = [
                'loc'        => $base . '/tag/' . rawurlencode($tag['slug']),
                'lastmod'    => null,
                'changefreq' => self::CHANGE_FREQ_TAG,
                'priority'   => '0.4',
            ];
        }

        // ── Render XML ──
        header('Content-Type: application/xml; charset=utf-8');

        $xml  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $entry) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
            if ($entry['lastmod']) {
                $xml .= '    <lastmod>' . htmlspecialchars($entry['lastmod'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
            }
            $xml .= '    <changefreq>' . $entry['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $entry['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= "</urlset>\n";

        echo $xml;
        exit;
    }

    public function robots(): void
    {
        // Subfolder deployment (mis. /starter-kit) ikut disertakan di aturan
        $prefix = '';
        if (defined('BASE_URL')) {
            $prefix = rtrim(parse_url(BASE_URL, PHP_URL_PATH) ?? '', '/');
        }

        header('Content-Type: text/plain; charset=utf-8');

        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: {$prefix}/admin\n";
        echo "Disallow: {$prefix}/superadmin\n";
        echo "Disallow: {$prefix}/app/\n";
        echo "Disallow: {$prefix}/ajax/\n";
        echo "Disallow: {$prefix}/api/\n";
        echo "Disallow: {$prefix}/oauth/\n";
        echo "Disallow: {$prefix}/login\n";
        echo "Disallow: {$prefix}/register\n";
        echo "Disallow: {$prefix}/search\n";
        echo "Disallow: {$prefix}/profile\n";
        echo "\n";
        echo 'Sitemap: ' . app_url() . "/sitemap.xml\n";

        exit;
    }
}
