<?php

class HomeController extends Controller
{
    /**
     * Homepage - Tech News Portal
     */
    public function index(): void
    {
        require_once 'app/models/Post.php';
        require_once 'app/models/Category.php';
        require_once 'app/models/Tag.php';
        require_once 'app/models/SiteSetting.php';

        $postModel    = new Post();
        $catModel     = new Category();
        $tagModel     = new Tag();
        $settingModel = new SiteSetting();

        $featuredPosts = $postModel->getFeatured(4);
        // Fallback: If no post flagged as featured yet, take latest published posts
        if (empty($featuredPosts)) {
            $featuredPosts = $postModel->getLatest(4);
        }

        $trendingPosts = $postModel->getTrending(5);
        $latestPosts   = $postModel->getLatest(8);
        $categories    = $catModel->getAll();
        $popularTags   = array_slice($tagModel->getAll(), 0, 10);
        $settings      = $settingModel->getAll();

        // Get AI Category posts
        $aiCat = $catModel->findBySlug('artificial-intelligence');
        $aiPosts = $aiCat ? $postModel->getLatest(4, $aiCat['id']) : [];

        // Get Gadget Category posts
        $gadgetCat = $catModel->findBySlug('gadget-smartphone');
        $gadgetPosts = $gadgetCat ? $postModel->getLatest(4, $gadgetCat['id']) : [];

        $this->client('client/home', [
            'title'         => ($settings['site_name'] ?? 'TrendingTekno') . ' — ' . ($settings['site_tagline'] ?? 'Portal Berita Teknologi'),
            'metaDesc'      => $settings['site_description'] ?? 'Berita teknologi terkini, review gadget, info AI, game, dan tips tekno.',
            'featuredPosts' => $featuredPosts,
            'trendingPosts' => $trendingPosts,
            'latestPosts'   => $latestPosts,
            'categories'    => $categories,
            'popularTags'   => $popularTags,
            'aiPosts'       => $aiPosts,
            'aiCat'         => $aiCat,
            'gadgetPosts'   => $gadgetPosts,
            'gadgetCat'     => $gadgetCat,
            'settings'      => $settings,
        ]);
    }

    /**
     * Single Post / Article View
     */
    public function single(string $slug = ''): void
    {
        if (!$slug) {
            $slug = trim($_GET['slug'] ?? '');
        }

        if (!$slug) {
            $this->abort(404);
        }

        require_once 'app/models/Post.php';
        require_once 'app/models/Category.php';
        require_once 'app/models/SiteSetting.php';
        require_once 'app/models/Comment.php';
        require_once 'app/core/Captcha.php';

        $postModel = new Post();
        $post      = $postModel->findBySlug($slug);

        if (!$post) {
            $this->abort(404);
        }

        // Increment view count
        $postModel->incrementViews((int) $post['id']);

        $catModel      = new Category();
        $categories    = $catModel->getAll();
        $relatedPosts  = $postModel->getRelated((int) $post['id'], $post['category_id'], 3);
        $trendingPosts = $postModel->getTrending(5);
        $settings      = (new SiteSetting())->getAll();

        $commentModel = new Comment();
        $comments     = $commentModel->getApprovedByPost((int) $post['id']);
        $captcha      = Captcha::issue();

        $this->client('client/post', [
            'title'         => $post['meta_title'] ?: $post['title'],
            'metaDesc'      => $post['meta_description'] ?: $post['excerpt'],
            'metaKeys'      => $post['meta_keywords'] ?? '',
            'metaThumb'     => $post['thumbnail'] ? url($post['thumbnail']) : '',
            'ogType'        => 'article',
            'jsonLd'        => $this->newsArticleJsonLd($post, $settings),
            'post'          => $post,
            'relatedPosts'  => $relatedPosts,
            'trendingPosts' => $trendingPosts,
            'categories'    => $categories,
            'settings'      => $settings,
            'comments'      => $comments,
            'captcha'       => $captcha,
        ]);
    }

    /**
     * Category Archive View
     */
    public function category(string $slug = ''): void
    {
        if (!$slug) {
            $slug = trim($_GET['slug'] ?? '');
        }

        if (!$slug) {
            $this->abort(404);
        }

        require_once 'app/models/Category.php';
        require_once 'app/models/Post.php';

        $catModel = new Category();
        $category = $catModel->findBySlug($slug);

        if (!$category) {
            $this->abort(404);
        }

        $postModel   = new Post();
        $page        = max(1, (int) ($_GET['page'] ?? 1));
        $limit       = 9;
        $offset      = ($page - 1) * $limit;

        $filters     = ['category_id' => $category['id'], 'status' => 'published'];
        $posts       = $postModel->getAll($filters, $limit, $offset);
        $totalPosts  = $postModel->count($filters);
        $totalPages  = max(1, (int) ceil($totalPosts / $limit));
        $categories  = $catModel->getAll();

        $this->client('client/category', [
            'title'       => 'Berita ' . $category['name'],
            'category'    => $category,
            'posts'       => $posts,
            'totalPosts'  => $totalPosts,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'categories'  => $categories,
        ]);
    }

    /**
     * Tag Archive View
     */
    public function tag(string $slug = ''): void
    {
        if (!$slug) {
            $slug = trim($_GET['slug'] ?? '');
        }

        if (!$slug) {
            $this->abort(404);
        }

        require_once 'app/models/Tag.php';
        require_once 'app/models/Post.php';
        require_once 'app/models/Category.php';

        $tagModel = new Tag();
        $tag      = $tagModel->findBySlug($slug);

        if (!$tag) {
            $this->abort(404);
        }

        $postModel   = new Post();
        $page        = max(1, (int) ($_GET['page'] ?? 1));
        $limit       = 9;
        $offset      = ($page - 1) * $limit;

        $posts       = $postModel->getByTagSlug($slug, $limit, $offset);
        $totalPosts  = $postModel->countByTagSlug($slug);
        $totalPages  = max(1, (int) ceil($totalPosts / $limit));
        $categories  = (new Category())->getAll();

        $this->client('client/tag', [
            'title'       => 'Topik: #' . $tag['name'],
            'tag'         => $tag,
            'posts'       => $posts,
            'totalPosts'  => $totalPosts,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'categories'  => $categories,
        ]);
    }

    /**
     * Search View
     */
    public function search(): void
    {
        require_once 'app/models/Post.php';
        require_once 'app/models/Category.php';

        $query       = trim($_GET['q'] ?? '');
        $postModel   = new Post();
        $page        = max(1, (int) ($_GET['page'] ?? 1));
        $limit       = 9;
        $offset      = ($page - 1) * $limit;

        $posts       = [];
        $totalPosts  = 0;

        if (!empty($query)) {
            $filters    = ['search' => $query, 'status' => 'published'];
            $posts      = $postModel->getAll($filters, $limit, $offset);
            $totalPosts = $postModel->count($filters);
        }

        $totalPages = max(1, (int) ceil($totalPosts / $limit));
        $categories = (new Category())->getAll();

        $this->client('client/search', [
            'title'       => !empty($query) ? 'Hasil Pencarian: "' . $query . '"' : 'Pencarian Berita',
            'query'       => $query,
            'posts'       => $posts,
            'totalPosts'  => $totalPosts,
            'currentPage' => $page,
            'totalPages'  => $totalPages,
            'categories'  => $categories,
        ]);
    }

    public function about(): void
    {
        require_once 'app/models/SiteSetting.php';
        $settings = (new SiteSetting())->getAll();
        $this->client('client/about', [
            'title'    => 'Tentang TrendingTekno',
            'settings' => $settings,
        ]);
    }

    private function newsArticleJsonLd(array $post, array $settings): string
    {
        $published = !empty($post['published_at']) ? date('c', strtotime($post['published_at'])) : null;
        $modified  = !empty($post['updated_at']) ? date('c', strtotime($post['updated_at'])) : $published;
        $data = [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $post['title'] ?? '',
            'description' => $post['meta_description'] ?: ($post['excerpt'] ?? ''),
            'mainEntityOfPage' => canonical_url('post/' . rawurlencode($post['slug'] ?? '')),
            'author' => ['@type' => 'Person', 'name' => $post['author_name'] ?? 'Redaksi TrendingTekno'],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $settings['site_name'] ?? 'TrendingTekno',
                'url' => canonical_url(''),
            ],
        ];
        if (!empty($post['thumbnail'])) $data['image'] = [absolute_asset_url($post['thumbnail'])];
        if ($published) $data['datePublished'] = $published;
        if ($modified) $data['dateModified'] = $modified;
        return json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?: '';
    }
}
