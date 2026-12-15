<?php

class SettingController extends Controller
{
    public function index(): void
    {
        require_once 'app/models/SiteSetting.php';
        require_once 'app/controllers/admin/BackupController.php';
        $settingModel = new SiteSetting();
        $settings     = $settingModel->getAll();

        $this->admin('admin/settings', [
            'title'    => 'Pengaturan Situs & Portal',
            'settings' => $settings,
            'backups'  => BackupController::listFiles(),
        ]);
    }

    public function ajaxUpdate(): void
    {
        require_once 'app/models/SiteSetting.php';
        $settingModel = new SiteSetting();

        // Field mapping and groups
        $schema = [
            'site_name'        => 'general',
            'site_tagline'     => 'general',
            'site_description' => 'general',
            'footer_copyright' => 'general',
            'contact_email'    => 'contact',
            'contact_phone'    => 'contact',
            'address'          => 'contact',
            'social_facebook'  => 'social',
            'social_twitter'   => 'social',
            'social_instagram' => 'social',
            'social_youtube'   => 'social',
            'theme_template'   => 'system',
        ];

        foreach ($schema as $key => $group) {
            if (isset($_POST[$key])) {
                $val = trim($_POST[$key]);

                // Whitelist nilai template tema
                if ($key === 'theme_template' && !in_array($val, ['default', 'red-black'], true)) {
                    $val = 'default';
                }

                $settingModel->set($key, $val, $group);
            }
        }

        // Handle logo upload if provided
        if (isset($_FILES['site_logo']) && $_FILES['site_logo']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['site_logo'];
            $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/svg+xml'];
            if (in_array($file['type'], $allowed)) {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'logo_' . time() . '.' . $ext;
                $targetDir = 'storage/uploads/settings/';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                if (move_uploaded_file($file['tmp_name'], $targetDir . $filename)) {
                    $settingModel->set('site_logo', $targetDir . $filename, 'general');
                }
            }
        }

        // Handle favicon upload if provided
        if (isset($_FILES['site_favicon']) && $_FILES['site_favicon']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['site_favicon'];
            $allowed = ['image/x-icon', 'image/vnd.microsoft.icon', 'image/png', 'image/svg+xml'];
            if (in_array($file['type'], $allowed)) {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = 'favicon_' . time() . '.' . $ext;
                $targetDir = 'storage/uploads/settings/';
                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }
                if (move_uploaded_file($file['tmp_name'], $targetDir . $filename)) {
                    $settingModel->set('site_favicon', $targetDir . $filename, 'general');
                }
            }
        }

        Router::json([
            'success' => true,
            'message' => 'Pengaturan portal berita berhasil disimpan.',
        ]);
    }
}
