<?php

class CommentController extends Controller
{
    public function index(): void
    {
        require_once 'app/models/Comment.php';

        $commentModel = new Comment();
        $status       = trim($_GET['status'] ?? '');
        $search       = trim($_GET['q'] ?? '');

        $filters = [];
        if ($status !== '' && array_key_exists($status, Comment::STATUSES)) {
            $filters['status'] = $status;
        }
        if ($search !== '') {
            $filters['search'] = mb_substr($search, 0, 120);
        }

        $this->admin('admin/comments/index', [
            'title'      => 'Kelola Komentar',
            'comments'   => $commentModel->getAll($filters),
            'counts'     => $commentModel->countByStatus(),
            'currentStatus' => $filters['status'] ?? '',
            'search'     => $filters['search'] ?? '',
        ]);
    }

    public function ajaxUpdateStatus(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Comment.php';

        $id     = (int) ($_POST['id'] ?? 0);
        $status = trim((string) ($_POST['status'] ?? ''));

        if ($id <= 0) {
            Router::json(['success' => false, 'message' => 'ID komentar tidak valid.']);
        }

        $model = new Comment();
        if (!$model->find($id)) {
            Router::json(['success' => false, 'message' => 'Komentar tidak ditemukan.']);
        }

        if (!array_key_exists($status, Comment::STATUSES)) {
            Router::json(['success' => false, 'message' => 'Status komentar tidak valid.']);
        }

        if (!$model->updateStatus($id, $status)) {
            Router::json(['success' => false, 'message' => 'Gagal memperbarui status komentar.']);
        }

        Router::json(['success' => true, 'message' => 'Status komentar berhasil diperbarui.']);
    }

    public function ajaxDelete(): void
    {
        $this->verifyCsrf();
        require_once 'app/models/Comment.php';

        $id    = (int) ($_POST['id'] ?? 0);
        $model = new Comment();

        if ($id <= 0 || !$model->find($id)) {
            Router::json(['success' => false, 'message' => 'Komentar tidak ditemukan.']);
        }

        if (!$model->delete($id)) {
            Router::json(['success' => false, 'message' => 'Gagal menghapus komentar.']);
        }

        Router::json(['success' => true, 'message' => 'Komentar berhasil dihapus.']);
    }
}
