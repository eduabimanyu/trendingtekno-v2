<?php

class CommentController extends Controller
{
    /** Ambil soal captcha baru (dipakai tombol refresh). */
    public function ajaxCaptcha(): void
    {
        $this->verifyCsrf();
        require_once 'app/core/Captcha.php';

        Router::json([
            'success' => true,
            'captcha' => Captcha::issue(),
        ]);
    }

    /** Simpan komentar pembaca setelah captcha terverifikasi. */
    public function ajaxStore(): void
    {
        $this->verifyCsrf();
        require_once 'app/core/Captcha.php';
        require_once 'app/models/Post.php';
        require_once 'app/models/Comment.php';

        // Honeypot: field tersembunyi yang tidak boleh diisi manusia.
        if (trim((string) ($_POST['website'] ?? '')) !== '') {
            Router::json(['success' => false, 'message' => 'Komentar ditolak.']);
        }

        $postId = (int) ($_POST['post_id'] ?? 0);
        $post   = $postId > 0 ? (new Post())->findById($postId) : null;
        if (!$post || ($post['status'] ?? '') !== 'published') {
            Router::json(['success' => false, 'message' => 'Artikel tidak ditemukan.']);
        }

        $name    = trim((string) ($_POST['name'] ?? ''));
        $email   = trim((string) ($_POST['email'] ?? ''));
        $content = trim((string) ($_POST['content'] ?? ''));

        if ($name === '' || mb_strlen($name) > 80) {
            Router::json(['success' => false, 'message' => 'Nama wajib diisi (maksimal 80 karakter).']);
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Router::json(['success' => false, 'message' => 'Format email tidak valid.']);
        }
        if (mb_strlen($content) < 5 || mb_strlen($content) > 2000) {
            Router::json(['success' => false, 'message' => 'Komentar harus antara 5 sampai 2000 karakter.']);
        }

        if (!Captcha::verify($_POST['captcha_token'] ?? '', $_POST['captcha_answer'] ?? '')) {
            Router::json([
                'success' => false,
                'message' => 'Jawaban captcha salah atau sudah kedaluwarsa.',
                'captcha' => Captcha::issue(),
            ]);
        }

        $commentId = (new Comment())->create([
            'post_id'    => $postId,
            'parent_id'  => (int) ($_POST['parent_id'] ?? 0),
            'name'       => mb_substr($name, 0, 80),
            'email'      => $email !== '' ? mb_substr($email, 0, 120) : null,
            'content'    => mb_substr($content, 0, 2000),
            'status'     => 'approved',
            'ip_address' => substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45),
            'user_agent' => substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
        ]);

        if ($commentId === false) {
            Router::json(['success' => false, 'message' => 'Gagal menyimpan komentar.', 'captcha' => Captcha::issue()]);
        }

        $comment = (new Comment())->find($commentId);

        ob_start();
        include 'app/views/components/client/comment-item.php';
        $html = ob_get_clean();

        Router::json([
            'success' => true,
            'message' => 'Komentar berhasil dikirim.',
            'id'      => $commentId,
            'html'    => $html,
            'captcha' => Captcha::issue(),
        ]);
    }
}
