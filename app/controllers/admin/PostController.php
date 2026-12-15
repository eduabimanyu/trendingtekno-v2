<?php

class PostController extends Controller
{
    /**
     * List all posts
     */
    public function index(): void
    {
        require_once 'app/models/Post.php';
        require_once 'app/models/Category.php';

        $postModel = new Post();
        $catModel  = new Category();

        $page     = max(1, (int) ($_GET['page'] ?? 1));
        $limit    = 15;
        $offset   = ($page - 1) * $limit;
        $status   = trim($_GET['status'] ?? '');
        $category = (int) ($_GET['category'] ?? 0);
        $search   = trim($_GET['search'] ?? '');

        $filters = [];
        if ($status) $filters['status'] = $status;
        if ($category) $filters['category_id'] = $category;
        if ($search) $filters['search'] = $search;

        $posts      = $postModel->getAll($filters, $limit, $offset);
        $totalPosts = $postModel->count($filters);
        $totalPages = max(1, (int) ceil($totalPosts / $limit));
        $categories = $catModel->getAll();

        $this->admin('admin/posts/index', [
            'title'        => 'Semua Artikel Berita',
            'posts'        => $posts,
            'totalPosts'   => $totalPosts,
            'currentPage'  => $page,
            'totalPages'   => $totalPages,
            'categories'   => $categories,
            'filterStatus' => $status,
            'filterCat'    => $category,
            'filterSearch' => $search,
        ]);
    }

    /**
     * Show form to create new post
     */
    public function create(): void
    {
        require_once 'app/models/Category.php';
        require_once 'app/models/Tag.php';

        $categories = (new Category())->getAll();
        $tags       = (new Tag())->getAll();

        $this->admin('admin/posts/create', [
            'title'      => 'Tulis Berita Baru',
            'categories' => $categories,
            'tags'       => $tags,
        ]);
    }

    /**
     * Show form to edit existing post
     */
    public function edit(): void
    {
        require_once 'app/models/Post.php';
        require_once 'app/models/Category.php';
        require_once 'app/models/Tag.php';

        $id = (int) ($_GET['id'] ?? 0);
        if ($id <= 0) {
            Router::redirect('admin/posts');
        }

        $postModel = new Post();
        $post = $postModel->findById($id);

        if (!$post) {
            Router::redirect('admin/posts');
        }

        $categories = (new Category())->getAll();
        $tags       = (new Tag())->getAll();

        $postTagIds = array_column($post['tags'] ?? [], 'id');

        $this->admin('admin/posts/edit', [
            'title'      => 'Edit Berita: ' . $post['title'],
            'post'       => $post,
            'postTagIds' => $postTagIds,
            'categories' => $categories,
            'tags'       => $tags,
        ]);
    }

    /**
     * Handle AJAX Store (Create)
     */
    public function ajaxStore(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Post.php';
        require_once 'app/models/Tag.php';

        $title       = trim($_POST['title'] ?? '');
        $slug        = trim($_POST['slug'] ?? '');
        $categoryId  = (int) ($_POST['category_id'] ?? 0);
        $status      = trim($_POST['status'] ?? 'draft');
        $excerpt     = trim($_POST['excerpt'] ?? '');
        $content     = trim($_POST['content'] ?? '');
        $isFeatured  = !empty($_POST['is_featured']) ? 1 : 0;
        $isTrending  = !empty($_POST['is_trending']) ? 1 : 0;
        $metaTitle   = trim($_POST['meta_title'] ?? '');
        $metaDesc    = trim($_POST['meta_description'] ?? '');
        $metaKeys    = trim($_POST['meta_keywords'] ?? '');

        // Tag IDs from multi-select or checkbox
        $tagIds = $_POST['tags'] ?? [];
        if (!is_array($tagIds)) {
            $tagIds = array_filter(explode(',', (string) $tagIds));
        }

        if (!$title) {
            Router::json(['success' => false, 'message' => 'Judul berita wajib diisi.']);
        }
        if (!$content) {
            Router::json(['success' => false, 'message' => 'Konten berita wajib diisi.']);
        }

        if (!$slug) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        }

        $postModel = new Post();
        if ($postModel->slugExists($slug)) {
            $slug .= '-' . time();
        }

        // Calculate reading time (~200 words per minute)
        $wordCount   = str_word_count(strip_tags($content));
        $readingTime = max(1, (int) ceil($wordCount / 200));

        // Auto generate excerpt if empty
        if (!$excerpt) {
            $plainText = trim(preg_replace('/\s+/', ' ', strip_tags($content)));
            $excerpt = mb_strimwidth($plainText, 0, 160, '...');
        }

        // Handle Thumbnail Upload
        $thumbnailUrl = null;
        if (!empty($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->handleThumbnailUpload($_FILES['thumbnail']);
            if (!$uploadResult['success']) {
                Router::json($uploadResult);
            }
            $thumbnailUrl = $uploadResult['url'];
        }

        // Resolve current author
        $session = Session::get('user') ?? [];
        $authorId = (int) ($session['id'] ?? 1);
        $role = $session['role'] ?? 'admin';
        $authorType = match($role) {
            'superadmin' => 'superadmin',
            'user'       => 'user',
            default      => 'admin',
        };

        $postId = $postModel->create([
            'title'            => $title,
            'slug'             => $slug,
            'excerpt'          => $excerpt,
            'content'          => $content,
            'thumbnail'        => $thumbnailUrl,
            'thumbnail_alt'    => trim($_POST['thumbnail_alt'] ?? '') ?: null,
            'thumbnail_caption' => trim($_POST['thumbnail_caption'] ?? '') ?: null,
            'category_id'      => $categoryId > 0 ? $categoryId : null,
            'author_id'        => $authorId,
            'author_type'      => $authorType,
            'status'           => in_array($status, ['published', 'draft', 'archived']) ? $status : 'draft',
            'is_featured'      => $isFeatured,
            'is_trending'      => $isTrending,
            'reading_time'     => $readingTime,
            'meta_title'       => $metaTitle ?: $title,
            'meta_description' => $metaDesc ?: $excerpt,
            'meta_keywords'    => $metaKeys ?: null,
            'tag_ids'          => $tagIds,
        ]);

        if (!$postId) {
            Router::json(['success' => false, 'message' => 'Gagal menyimpan berita ke database.']);
        }

        Router::json([
            'success'  => true,
            'message'  => 'Berita berhasil disimpan.',
            'id'       => $postId,
            'redirect' => BASE_URL . '/admin/posts',
        ]);
    }

    /**
     * Handle AJAX Update
     */
    public function ajaxUpdate(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Post.php';
        require_once 'app/models/Tag.php';

        $id          = (int) ($_POST['id'] ?? 0);
        $title       = trim($_POST['title'] ?? '');
        $slug        = trim($_POST['slug'] ?? '');
        $categoryId  = (int) ($_POST['category_id'] ?? 0);
        $status      = trim($_POST['status'] ?? 'draft');
        $excerpt     = trim($_POST['excerpt'] ?? '');
        $content     = trim($_POST['content'] ?? '');
        $isFeatured  = !empty($_POST['is_featured']) ? 1 : 0;
        $isTrending  = !empty($_POST['is_trending']) ? 1 : 0;
        $metaTitle   = trim($_POST['meta_title'] ?? '');
        $metaDesc    = trim($_POST['meta_description'] ?? '');
        $metaKeys    = trim($_POST['meta_keywords'] ?? '');

        $tagIds = $_POST['tags'] ?? [];
        if (!is_array($tagIds)) {
            $tagIds = array_filter(explode(',', (string) $tagIds));
        }

        if ($id <= 0 || !$title || !$content) {
            Router::json(['success' => false, 'message' => 'ID, Judul, dan Konten berita wajib diisi.']);
        }

        if (!$slug) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        }

        $postModel = new Post();
        if ($postModel->slugExists($slug, $id)) {
            $slug .= '-' . time();
        }

        // Calculate reading time
        $wordCount   = str_word_count(strip_tags($content));
        $readingTime = max(1, (int) ceil($wordCount / 200));

        // Auto generate excerpt if empty
        if (!$excerpt) {
            $plainText = trim(preg_replace('/\s+/', ' ', strip_tags($content)));
            $excerpt = mb_strimwidth($plainText, 0, 160, '...');
        }

        // Handle Thumbnail Upload if provided
        $thumbnailUrl = null;
        if (!empty($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->handleThumbnailUpload($_FILES['thumbnail']);
            if (!$uploadResult['success']) {
                Router::json($uploadResult);
            }
            $thumbnailUrl = $uploadResult['url'];
        }

        $updated = $postModel->update($id, [
            'title'            => $title,
            'slug'             => $slug,
            'excerpt'          => $excerpt,
            'content'          => $content,
            'thumbnail'        => $thumbnailUrl,
            'thumbnail_alt'    => trim($_POST['thumbnail_alt'] ?? '') ?: null,
            'thumbnail_caption' => trim($_POST['thumbnail_caption'] ?? '') ?: null,
            'category_id'      => $categoryId > 0 ? $categoryId : null,
            'status'           => in_array($status, ['published', 'draft', 'archived']) ? $status : 'draft',
            'is_featured'      => $isFeatured,
            'is_trending'      => $isTrending,
            'reading_time'     => $readingTime,
            'meta_title'       => $metaTitle ?: $title,
            'meta_description' => $metaDesc ?: $excerpt,
            'meta_keywords'    => $metaKeys ?: null,
            'tag_ids'          => $tagIds,
        ]);

        if (!$updated) {
            Router::json(['success' => false, 'message' => 'Gagal memperbarui berita.']);
        }

        Router::json([
            'success'  => true,
            'message'  => 'Berita berhasil diperbarui.',
            'redirect' => BASE_URL . '/admin/posts',
        ]);
    }

    /**
     * AJAX: Generate SEO suggestions using text analysis
     */
    public function ajaxSeoSuggestion(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Post.php';
        require_once 'app/helpers/helper.php';

        $content = trim($_POST['content'] ?? '');
        $title   = trim($_POST['title'] ?? '');

        if (empty($content)) {
            Router::json(['success' => false, 'message' => 'Konten wajib diisi.']);
        }

        $description = generateMetaDescription($content);
        $keywords    = extractKeywords($content . ' ' . $title, 7);
        $keywordsStr = implode(', ', $keywords);

        // Batas karakter untuk meta_description
        if (mb_strlen($description, 'UTF-8') > 300) {
            $description = mb_substr($description, 0, 300, 'UTF-8') . '...';
        }

        Router::json([
            'success'        => true,
            'meta_description' => $description,
            'meta_keywords'    => $keywordsStr,
            'keywords_list'    => $keywords,
        ]);
    }

    /**
     * Handle AJAX Delete
     */
    public function ajaxDelete(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Post.php';

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            Router::json(['success' => false, 'message' => 'ID berita tidak valid.']);
        }

        $postModel = new Post();
        $post = $postModel->findById($id);

        if (!$post) {
            Router::json(['success' => false, 'message' => 'Berita tidak ditemukan.']);
        }

        // Optionally remove old thumbnail
        if (!empty($post['thumbnail']) && file_exists(__DIR__ . '/../../../' . ltrim($post['thumbnail'], '/'))) {
            @unlink(__DIR__ . '/../../../' . ltrim($post['thumbnail'], '/'));
        }

        $deleted = $postModel->delete($id);
        if (!$deleted) {
            Router::json(['success' => false, 'message' => 'Gagal menghapus berita.']);
        }

        Router::json(['success' => true, 'message' => 'Berita berhasil dihapus.']);
    }

    /**
     * Helper to handle thumbnail upload
     */
    private function handleThumbnailUpload(array $file): array
    {
        $allowed   = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $maxBytes  = 5 * 1024 * 1024; // 5 MB

        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($mimeType, $allowed)) {
            return ['success' => false, 'message' => 'Format file thumbnail harus JPG, PNG, GIF, atau WEBP.'];
        }

        if ($file['size'] > $maxBytes) {
            return ['success' => false, 'message' => 'Ukuran thumbnail maksimal 5 MB.'];
        }

        $ext = match ($mimeType) {
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp',
        };

        $dir = __DIR__ . '/../../../storage/uploads/posts/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'post_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destPath = $dir . $filename;

        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            return ['success' => false, 'message' => 'Gagal mengunggah thumbnail. Periksa izin folder storage.'];
        }

        return [
            'success' => true,
            'url'     => 'storage/uploads/posts/' . $filename,
        ];
    }
}
