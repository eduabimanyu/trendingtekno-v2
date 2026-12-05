<?php

class TagController extends Controller
{
    public function index(): void
    {
        require_once 'app/models/Tag.php';
        $tags = (new Tag())->getAll();

        $this->admin('admin/tags/index', [
            'title' => 'Tag & Topik',
            'tags'  => $tags,
        ]);
    }

    public function ajaxCreate(): void
    {
        require_once 'app/models/Tag.php';

        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');

        if (!$name) {
            Router::json(['success' => false, 'message' => 'Nama tag wajib diisi.']);
        }

        if (!$slug) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
        }

        $tagModel = new Tag();
        if ($tagModel->slugExists($slug)) {
            Router::json(['success' => false, 'message' => 'Slug sudah digunakan oleh tag lain.']);
        }

        $id = $tagModel->create($name, $slug);
        if ($id === false) {
            Router::json(['success' => false, 'message' => 'Gagal membuat tag.']);
        }

        Router::json(['success' => true, 'message' => 'Tag berhasil ditambahkan.', 'id' => $id]);
    }

    public function ajaxUpdate(): void
    {
        require_once 'app/models/Tag.php';

        $id   = (int) ($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $slug = trim($_POST['slug'] ?? '');

        if ($id <= 0 || !$name || !$slug) {
            Router::json(['success' => false, 'message' => 'ID, Nama dan Slug tag wajib diisi.']);
        }

        $tagModel = new Tag();
        if ($tagModel->slugExists($slug, $id)) {
            Router::json(['success' => false, 'message' => 'Slug sudah digunakan oleh tag lain.']);
        }

        $updated = $tagModel->update($id, $name, $slug);
        if (!$updated) {
            Router::json(['success' => false, 'message' => 'Gagal memperbarui tag.']);
        }

        Router::json(['success' => true, 'message' => 'Tag berhasil diperbarui.']);
    }

    public function ajaxDelete(): void
    {
        require_once 'app/models/Tag.php';

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            Router::json(['success' => false, 'message' => 'ID tag tidak valid.']);
        }

        $tagModel = new Tag();
        $deleted = $tagModel->delete($id);

        if (!$deleted) {
            Router::json(['success' => false, 'message' => 'Gagal menghapus tag.']);
        }

        Router::json(['success' => true, 'message' => 'Tag berhasil dihapus.']);
    }
}
