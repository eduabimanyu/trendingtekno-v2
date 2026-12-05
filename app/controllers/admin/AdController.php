<?php

class AdController extends Controller
{
    public function index(): void
    {
        require_once 'app/models/Ad.php';

        $this->admin('admin/ads/index', [
            'title'      => 'Banner & Iklan',
            'ads'            => (new Ad())->getAll(),
            'placements'     => Ad::PLACEMENTS,
            'placementSizes' => Ad::PLACEMENT_SIZES,
        ]);
    }

    public function ajaxStore(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Ad.php';

        $data = $this->collectPostData();
        if ($data === null) {
            return;
        }

        $upload = $this->handleImageUpload($_FILES['image'] ?? null);
        if (!$upload['ok']) {
            Router::json(['success' => false, 'message' => $upload['error']]);
        }

        $data['image'] = $upload['path'];

        if ($this->validatePayload($data) === false) {
            return;
        }

        $id = (new Ad())->create($data);
        if ($id === false) {
            Router::json(['success' => false, 'message' => 'Gagal menyimpan iklan.']);
        }

        Router::json(['success' => true, 'message' => 'Iklan berhasil ditambahkan.', 'id' => $id]);
    }

    public function ajaxUpdate(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Ad.php';

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            Router::json(['success' => false, 'message' => 'ID iklan tidak valid.']);
        }

        $model  = new Ad();
        $existing = $model->find($id);
        if (!$existing) {
            Router::json(['success' => false, 'message' => 'Iklan tidak ditemukan.']);
        }

        $data = $this->collectPostData();
        if ($data === null) {
            return;
        }

        $data['image'] = $existing['image'];

        $upload = $this->handleImageUpload($_FILES['image'] ?? null);
        if (!$upload['ok']) {
            Router::json(['success' => false, 'message' => $upload['error']]);
        }

        if ($upload['path'] !== null) {
            $data['image'] = $upload['path'];
            $this->removeImageFile($existing['image'] ?? null);
        }

        if ($this->validatePayload($data) === false) {
            return;
        }

        if (!$model->update($id, $data)) {
            Router::json(['success' => false, 'message' => 'Gagal memperbarui iklan.']);
        }

        Router::json(['success' => true, 'message' => 'Iklan berhasil diperbarui.']);
    }

    public function ajaxDelete(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Ad.php';

        $id = (int) ($_POST['id'] ?? 0);
        if ($id <= 0) {
            Router::json(['success' => false, 'message' => 'ID iklan tidak valid.']);
        }

        $model = new Ad();
        $ad    = $model->find($id);
        if (!$ad) {
            Router::json(['success' => false, 'message' => 'Iklan tidak ditemukan.']);
        }

        if (!$model->delete($id)) {
            Router::json(['success' => false, 'message' => 'Gagal menghapus iklan.']);
        }

        $this->removeImageFile($ad['image'] ?? null);
        Router::json(['success' => true, 'message' => 'Iklan berhasil dihapus.']);
    }

    public function ajaxToggle(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Ad.php';

        $id = (int) ($_POST['id'] ?? 0);
        $model = new Ad();
        $ad    = $id > 0 ? $model->find($id) : null;

        if (!$ad) {
            Router::json(['success' => false, 'message' => 'Iklan tidak ditemukan.']);
        }

        $model->update($id, [
            'name'       => $ad['name'],
            'placement'  => $ad['placement'],
            'type'       => $ad['type'],
            'image'      => $ad['image'],
            'target_url' => $ad['target_url'],
            'alt_text'   => $ad['alt_text'],
            'html'       => $ad['html'],
            'width'      => $ad['width'],
            'height'     => $ad['height'],
            'is_active'  => $ad['is_active'] ? 0 : 1,
            'sort_order' => $ad['sort_order'],
        ]);

        Router::json(['success' => true, 'message' => 'Status iklan berhasil diubah.']);
    }

    /** Normalisasi input POST menjadi payload model. */
    private function collectPostData(): ?array
    {
        $name      = trim($_POST['name'] ?? '');
        $placement = trim($_POST['placement'] ?? 'sidebar_top');
        $type      = trim($_POST['type'] ?? 'image');

        if ($name === '') {
            Router::json(['success' => false, 'message' => 'Nama iklan wajib diisi.']);
            return null;
        }

        if (!array_key_exists($placement, Ad::PLACEMENTS)) {
            Router::json(['success' => false, 'message' => 'Lokasi iklan tidak valid.']);
            return null;
        }

        $targetUrl = trim($_POST['target_url'] ?? '');
        if ($targetUrl !== '' && !preg_match('#^https?://#i', $targetUrl)) {
            $targetUrl = '';
        }

        return [
            'name'       => mb_substr($name, 0, 100),
            'placement'  => $placement,
            'type'       => in_array($type, ['image', 'html'], true) ? $type : 'image',
            'image'      => null,
            'target_url' => mb_substr($targetUrl, 0, 500) ?: null,
            'alt_text'   => (trim($_POST['alt_text'] ?? '') !== '') ? mb_substr(trim($_POST['alt_text']), 0, 255) : null,
            'html'       => (trim($_POST['html'] ?? '') !== '') ? trim($_POST['html']) : null,
            'width'      => (int) ($_POST['width'] ?? 0) ?: null,
            'height'     => (int) ($_POST['height'] ?? 0) ?: null,
            'is_active'  => !empty($_POST['is_active']) ? 1 : 0,
            'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        ];
    }

    /** Pastikan tiap jenis iklan punya konten yang bisa ditampilkan. */
    private function validatePayload(array $data): bool
    {
        if ($data['type'] === 'image' && empty($data['image'])) {
            Router::json(['success' => false, 'message' => 'Gambar banner wajib diunggah.']);
            return false;
        }

        if ($data['type'] === 'html' && empty($data['html'])) {
            Router::json(['success' => false, 'message' => 'Kode iklan (HTML/script) wajib diisi.']);
            return false;
        }

        return true;
    }

    /** Unggah banner ke storage/uploads/ads. */
    private function handleImageUpload($file): array
    {
        if (!is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['ok' => true, 'path' => null, 'error' => null];
        }

        if (($file['error'] ?? -1) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'path' => null, 'error' => 'Gagal mengunggah gambar.'];
        }

        if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
            return ['ok' => false, 'path' => null, 'error' => 'Ukuran gambar maksimal 2 MB.'];
        }

        $info = @getimagesize($file['tmp_name']);
        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif',
        ];

        $mime = $info['mime'] ?? '';
        if (!array_key_exists($mime, $allowed)) {
            return ['ok' => false, 'path' => null, 'error' => 'Format gambar harus JPG, PNG, WebP, atau GIF.'];
        }

        $dir = 'storage/uploads/ads/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = 'ad_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], $dir . $filename)) {
            return ['ok' => false, 'path' => null, 'error' => 'Gagal menyimpan gambar ke server.'];
        }

        return ['ok' => true, 'path' => $dir . $filename, 'error' => null];
    }

    private function removeImageFile(?string $path): void
    {
        if (!$path || !str_starts_with($path, 'storage/uploads/ads/')) {
            return;
        }
        $full = dirname(__DIR__, 3) . '/' . $path;
        if (is_file($full)) {
            @unlink($full);
        }
    }
}
