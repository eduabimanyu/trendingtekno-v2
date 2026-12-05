<?php

class CategoryController extends Controller
{
    public function index(): void
    {
        require_once 'app/models/Category.php';
        $categories = (new Category())->getAll();

        $this->admin('admin/categories/index', [
            'title'      => 'Kategori Berita',
            'categories' => $categories,
        ]);
    }

    public function ajaxCreate(): void
    {
        require_once 'app/models/Category.php';

        $name        = trim($_POST['name'] ?? '');
        $slug        = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $color       = trim($_POST['color'] ?? '#0284c7');

        if (!$name) {
            Router::json(['success' => false, 'message' => 'Nama kategori wajib diisi.']);
        }

        if (!$slug) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
        }

        $catModel = new Category();
        if ($catModel->slugExists($slug)) {
            Router::json(['success' => false, 'message' => 'Slug sudah digunakan oleh kategori lain.']);
        }

        $id = $catModel->create($name, $slug, $description ?: null, $color);
        if ($id === false) {
            Router::json(['success' => false, 'message' => 'Gagal membuat kategori.']);
        }

        Router::json(['success' => true, 'message' => 'Kategori berhasil ditambahkan.', 'id' => $id]);
    }

    public function ajaxUpdate(): void
    {
        require_once 'app/models/Category.php';

        $id          = (int) ($_POST['id'] ?? 0);
        $name        = trim($_POST['name'] ?? '');
        $slug        = trim($_POST['slug'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $color       = trim($_POST['color'] ?? '#0284c7');

        if ($id <= 0 || !$name || !$slug) {
            Router::json(['success' => false, 'message' => 'ID, Nama dan Slug kategori wajib diisi.']);
        }

        $catModel = new Category();
        if ($catModel->slugExists($slug, $id)) {
            Router::json(['success' => false, 'message' => 'Slug sudah digunakan oleh kategori lain.']);
        }

        $updated = $catModel->update($id, $name, $slug, $description ?: null, $color);
        if (!$updated) {
            Router::json(['success' => false, 'message' => 'Gagal memperbarui kategori.']);
        }

        Router::json(['success' => true, 'message' => 'Kategori berhasil diperbarui.']);
    }

    public function ajaxDelete(): void
    {
        require_once 'app/models/Category.php';

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            Router::json(['success' => false, 'message' => 'ID kategori tidak valid.']);
        }

        $catModel = new Category();
        $deleted = $catModel->delete($id);

        if (!$deleted) {
            Router::json(['success' => false, 'message' => 'Gagal menghapus kategori.']);
        }

        Router::json(['success' => true, 'message' => 'Kategori berhasil dihapus.']);
    }
}
