<?php

class BackupController extends Controller
{
    /** Folder penyimpanan file backup .sql */
    private const DIR = 'storage/backups';

    /** Maksimal ukuran file backup yang diunggah (64 MB) */
    private const MAX_UPLOAD = 67108864;

    /**
     * Daftar file backup (.sql) di storage/backups, terbaru di atas.
     * Dipakai juga oleh SettingController untuk tab Backup & Restore.
     */
    public static function listFiles(): array
    {
        if (!is_dir(self::DIR)) {
            return [];
        }

        $files = [];
        foreach (glob(self::DIR . '/*.sql') ?: [] as $path) {
            $files[] = [
                'name' => basename($path),
                'size' => (int) filesize($path),
                'time' => (int) filemtime($path),
            ];
        }

        usort($files, fn ($a, $b) => $b['time'] <=> $a['time']);
        return $files;
    }

    /**
     * POST ajax/backup/create — buat dump SQL baru (struktur + data).
     */
    public function ajaxCreate(): void
    {
        $this->verifyCsrf();
        set_time_limit(300);

        try {
            if (!is_dir(self::DIR)) {
                mkdir(self::DIR, 0755, true);
            }

            $dump = $this->buildDump();
            $name = 'backup-' . date('Ymd-His') . '.sql';
            $path = self::DIR . '/' . $name;

            if (file_put_contents($path, $dump['sql']) === false) {
                Router::json([
                    'success' => false,
                    'message' => 'Gagal menulis file backup ke storage/backups.',
                ], 500);
            }

            Router::json([
                'success' => true,
                'message' => 'Backup berhasil dibuat (' . $dump['tables'] . ' tabel).',
                'file'    => [
                    'name' => $name,
                    'size' => (int) filesize($path),
                    'time' => (int) filemtime($path),
                ],
            ]);
        } catch (Throwable $e) {
            Router::json([
                'success' => false,
                'message' => 'Backup gagal: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST ajax/backup/restore — pulihkan database dari file .sql.
     * Seluruh file dieksekusi sebagai satu rangkaian statement
     * (DROP/CREATE/INSERT) sehingga data kembali persis seperti backup.
     */
    public function ajaxRestore(): void
    {
        $this->verifyCsrf();
        set_time_limit(300);

        $name = $this->sanitizeName((string) ($_POST['file'] ?? ''));
        $path = $name !== '' ? self::DIR . '/' . $name : '';

        if ($path === '' || !is_file($path)) {
            Router::json([
                'success' => false,
                'message' => 'File backup tidak ditemukan.',
            ], 404);
        }

        $sql = file_get_contents($path);
        if ($sql === false || trim($sql) === ''
            || (stripos($sql, 'CREATE TABLE') === false && stripos($sql, 'INSERT INTO') === false)) {
            Router::json([
                'success' => false,
                'message' => 'File backup kosong atau bukan file SQL yang valid.',
            ], 422);
        }

        try {
            $pdo = (new Database())->connect();
            $pdo->exec($sql); // multi-statement: DROP + CREATE + INSERT dalam satu eksekusi

            Router::json([
                'success' => true,
                'message' => 'Database berhasil dipulihkan dari ' . $name . '.',
            ]);
        } catch (Throwable $e) {
            Router::json([
                'success' => false,
                'message' => 'Restore gagal: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * POST ajax/backup/delete — hapus file backup.
     */
    public function ajaxDelete(): void
    {
        $this->verifyCsrf();

        $name = $this->sanitizeName((string) ($_POST['file'] ?? ''));
        $path = $name !== '' ? self::DIR . '/' . $name : '';

        if ($path === '' || !is_file($path)) {
            Router::json([
                'success' => false,
                'message' => 'File backup tidak ditemukan.',
            ], 404);
        }

        if (!unlink($path)) {
            Router::json([
                'success' => false,
                'message' => 'Gagal menghapus file backup.',
            ], 500);
        }

        Router::json([
            'success' => true,
            'message' => 'File backup ' . $name . ' berhasil dihapus.',
        ]);
    }

    /**
     * POST ajax/backup/upload — unggah file .sql (mis. hasil unduhan
     * di mesin lain) untuk dipulihkan ke server ini.
     */
    public function ajaxUpload(): void
    {
        $this->verifyCsrf();

        $file = $_FILES['backup'] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            Router::json([
                'success' => false,
                'message' => 'Unggahan gagal (error code: ' . ($file['error'] ?? '-') . ').',
            ], 422);
        }

        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        if ($ext !== 'sql') {
            Router::json([
                'success' => false,
                'message' => 'Hanya file berekstensi .sql yang diizinkan.',
            ], 422);
        }

        if ((int) $file['size'] > self::MAX_UPLOAD) {
            Router::json([
                'success' => false,
                'message' => 'Ukuran file melebihi batas 64 MB.',
            ], 422);
        }

        if (!is_dir(self::DIR)) {
            mkdir(self::DIR, 0755, true);
        }

        $base = preg_replace('/[^A-Za-z0-9_-]/', '', pathinfo((string) $file['name'], PATHINFO_FILENAME));
        $name = 'upload-' . date('Ymd-His') . '-' . substr($base ?: 'file', 0, 40) . '.sql';

        if (!move_uploaded_file($file['tmp_name'], self::DIR . '/' . $name)) {
            Router::json([
                'success' => false,
                'message' => 'Gagal menyimpan file unggahan ke storage/backups.',
            ], 500);
        }

        Router::json([
            'success' => true,
            'message' => 'File ' . $name . ' berhasil diunggah. Jalankan Pulihkan untuk memulihkan data.',
            'file'    => [
                'name' => $name,
                'size' => (int) filesize(self::DIR . '/' . $name),
                'time' => (int) filemtime(self::DIR . '/' . $name),
            ],
        ]);
    }

    /**
     * GET admin/backups/download/{file} — unduh file backup.
     */
    public function download(string $file): void
    {
        $name = $this->sanitizeName($file);
        $path = $name !== '' ? self::DIR . '/' . $name : '';

        if ($path === '' || !is_file($path)) {
            $this->abort(404);
        }

        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . filesize($path));
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: no-store');

        readfile($path);
        exit;
    }

    /**
     * Bangun dump SQL murni PHP (tanpa mysqldump) — portabel di
     * shared hosting. Struktur via SHOW CREATE TABLE, data via INSERT
     * berbatch 500 baris dengan escaping PDO::quote.
     */
    private function buildDump(): array
    {
        $pdo    = (new Database())->connect();
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);

        $out  = "-- TrendingTekno CMS — Backup Database\n";
        $out .= "-- Dibuat: " . date('Y-m-d H:i:s') . "\n";
        $out .= "-- Tabel: " . count($tables) . "\n\n";
        $out .= "SET NAMES utf8mb4;\n";
        $out .= "SET FOREIGN_KEY_CHECKS=0;\n";
        $out .= "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\n\n";

        foreach ($tables as $table) {
            $create = $pdo->query("SHOW CREATE TABLE `$table`")->fetch(PDO::FETCH_NUM);

            $out .= "DROP TABLE IF EXISTS `$table`;\n";
            $out .= ($create[1] ?? '') . ";\n\n";

            $stmt  = $pdo->query("SELECT * FROM `$table`");
            $cols  = null;
            $batch = [];

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                if ($cols === null) {
                    $cols = '`' . implode('`,`', array_keys($row)) . '`';
                }

                $values = [];
                foreach ($row as $value) {
                    $values[] = ($value === null) ? 'NULL' : $pdo->quote((string) $value);
                }

                $batch[] = '(' . implode(',', $values) . ')';

                if (count($batch) >= 500) {
                    $out   .= "INSERT INTO `$table` ($cols) VALUES\n" . implode(",\n", $batch) . ";\n";
                    $batch  = [];
                }
            }

            if ($batch) {
                $out .= "INSERT INTO `$table` ($cols) VALUES\n" . implode(",\n", $batch) . ";\n";
            }

            $stmt->closeCursor();
            $out .= "\n";
        }

        $out .= "SET FOREIGN_KEY_CHECKS=1;\n";

        return ['sql' => $out, 'tables' => count($tables)];
    }

    /**
     * Validasi nama file backup (anti path traversal): hanya
     * [A-Za-z0-9._-]+.sql tanpa titik ganda.
     */
    private function sanitizeName(string $name): string
    {
        $name = basename(trim($name));

        if ($name === '' || str_contains($name, '..') || !preg_match('/^[A-Za-z0-9._-]+\.sql$/', $name)) {
            return '';
        }

        return $name;
    }
}
