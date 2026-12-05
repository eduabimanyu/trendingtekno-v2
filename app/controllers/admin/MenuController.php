<?php

class MenuController extends Controller
{
    public function index(): void
    {
        require_once 'app/models/Menu.php';

        $this->admin('admin/menus/index', [
            'title'     => 'Manajemen Menu',
            'menus'     => (new Menu())->getAll(),
            'locations' => Menu::LOCATIONS,
        ]);
    }

    public function ajaxStore(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Menu.php';

        $data = $this->collectPostData();
        if ($data === null) {
            return;
        }

        $id = (new Menu())->create($data);
        if ($id === false) {
            Router::json(['success' => false, 'message' => 'Gagal menyimpan menu.']);
        }

        Router::json(['success' => true, 'message' => 'Menu berhasil ditambahkan.', 'id' => $id]);
    }

    public function ajaxUpdate(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Menu.php';

        $id = (int) ($_POST['id'] ?? 0);
        $model = new Menu();
        $existing = $id > 0 ? $model->find($id) : null;
        if (!$existing) {
            Router::json(['success' => false, 'message' => 'Menu tidak ditemukan.']);
        }

        $data = $this->collectPostData();
        if ($data === null) {
            return;
        }

        if (!$model->update($id, $data)) {
            Router::json(['success' => false, 'message' => 'Gagal memperbarui menu.']);
        }

        Router::json(['success' => true, 'message' => 'Menu berhasil diperbarui.']);
    }

    public function ajaxDelete(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Menu.php';

        $id = (int) ($_POST['id'] ?? 0);
        $model = new Menu();
        $menu = $id > 0 ? $model->find($id) : null;
        if (!$menu) {
            Router::json(['success' => false, 'message' => 'Menu tidak ditemukan.']);
        }

        if (!$model->delete($id)) {
            Router::json(['success' => false, 'message' => 'Gagal menghapus menu.']);
        }

        Router::json(['success' => true, 'message' => 'Menu berhasil dihapus.']);
    }

    public function ajaxToggle(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Menu.php';

        $id = (int) ($_POST['id'] ?? 0);
        $model = new Menu();
        $menu = $id > 0 ? $model->find($id) : null;
        if (!$menu) {
            Router::json(['success' => false, 'message' => 'Menu tidak ditemukan.']);
        }

        $model->update($id, [
            'label'      => $menu['label'],
            'url'        => $menu['url'],
            'location'   => $menu['location'],
            'target'     => $menu['target'],
            'icon'       => $menu['icon'],
            'is_active'  => $menu['is_active'] ? 0 : 1,
            'sort_order' => $menu['sort_order'],
        ]);

        Router::json(['success' => true, 'message' => 'Status menu berhasil diubah.']);
    }

    private function collectPostData(): ?array
    {
        $label    = trim($_POST['label'] ?? '');
        $url      = trim($_POST['url'] ?? '');
        $location = trim($_POST['location'] ?? 'header');
        $target   = trim($_POST['target'] ?? '_self');

        if ($label === '') {
            Router::json(['success' => false, 'message' => 'Label menu wajib diisi.']);
            return null;
        }
        if ($url === '') {
            Router::json(['success' => false, 'message' => 'URL menu wajib diisi.']);
            return null;
        }
        if (!array_key_exists($location, Menu::LOCATIONS)) {
            Router::json(['success' => false, 'message' => 'Lokasi menu tidak valid.']);
            return null;
        }
        if (!in_array($target, ['_self', '_blank'], true)) {
            $target = '_self';
        }

        // Basic URL safety: allow relative paths, anchors, and http(s)
        if (!preg_match('~^(https?://|/|#|mailto:|tel:)~i', $url)) {
            $url = '/' . ltrim($url, '/');
        }

        $icon = trim($_POST['icon'] ?? '');

        return [
            'label'      => mb_substr($label, 0, 100),
            'url'        => mb_substr($url, 0, 500),
            'location'   => $location,
            'target'     => $target,
            'icon'       => $icon !== '' ? mb_substr($icon, 0, 80) : null,
            'is_active'  => !empty($_POST['is_active']) ? 1 : 0,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ];
    }
}
