<?php

class DashboardController extends Controller
{
    public function index()
    {
        require_once 'app/models/User.php';
        require_once 'app/models/Post.php';
        require_once 'app/models/Category.php';
        require_once 'app/models/Comment.php';

        $postModel    = new Post();
        $catModel     = new Category();
        $commentModel = new Comment();

        // ── Metrik konten portal berita ──
        $stats           = $postModel->getDashboardStats();
        $totalPosts      = $stats['total'] ?? 0;
        $publishedPosts  = $stats['published'] ?? 0;
        $draftPosts      = $stats['draft'] ?? 0;
        $archivedPosts   = $stats['archived'] ?? 0;
        $totalViews      = $stats['total_views'] ?? 0;
        $newThisMonth    = $stats['new_this_month'] ?? 0;
        $avgViews        = $stats['avg_views'] ?? 0;

        $categories      = $catModel->getAll();
        $totalCategories = count($categories);

        // ── Komentar (moderasi) ──
        $commentStats    = $commentModel->countByStatus();
        $totalComments   = $commentStats['all'] ?? 0;
        $pendingComments = $commentStats['pending'] ?? 0;

        // ── Data chart & tabel ──
        $publishTrend   = $postModel->getPublishTrend($_GET['from'] ?? null, $_GET['to'] ?? null);
        $categoryStats  = $postModel->countByCategory();
        $topPosts       = $postModel->getTopByViews(5);
        $recentPosts    = $postModel->getAll([], 5, 0);
        $recentActivity = $this->recentActivity(6);

        // ── Sparkline kartu statistik (data nyata) ──
        $sparklines = $postModel->getSparklineData();
        $sparklines['commentsMonthly'] = $commentModel->getMonthlyCounts(12);

        $this->admin('admin/dashboard', [
            'title'            => 'Dashboard',
            'totalPosts'       => $totalPosts,
            'publishedPosts'   => $publishedPosts,
            'draftPosts'       => $draftPosts,
            'archivedPosts'    => $archivedPosts,
            'totalViews'       => $totalViews,
            'avgViews'         => $avgViews,
            'newThisMonth'     => $newThisMonth,
            'totalCategories'  => $totalCategories,
            'totalComments'    => $totalComments,
            'pendingComments'  => $pendingComments,
            'publishTrend'     => $publishTrend,
            'categoryStats'    => $categoryStats,
            'topPosts'         => $topPosts,
            'recentPosts'      => $recentPosts,
            'recentActivity'   => $recentActivity,
            'sparklines'       => $sparklines,
        ]);
    }

    /**
     * Aktivitas terakhir dari activity_logs (login/register/logout, dll)
     */
    private function recentActivity(int $limit = 6): array
    {
        $db = (new Database())->connect();

        $stmt = $db->query(
            "SELECT a.action, a.description, a.created_at,
                    COALESCE(
                        (SELECT name FROM users WHERE id = a.user_id),
                        (SELECT name FROM admins WHERE id = a.user_id),
                        (SELECT name FROM super_admins WHERE id = a.user_id),
                        'Seseorang'
                    ) AS actor
             FROM activity_logs a
             ORDER BY a.created_at DESC, a.id DESC
             LIMIT " . (int) $limit
        );

        return $stmt->fetchAll();
    }

    public function profile()
    {
        $user = Session::get('user');
        $this->admin('admin/profile', ['title' => 'Profile', 'user' => $user]);
    }

    public function settings()
    {
        $this->admin('admin/settings', ['title' => 'Settings']);
    }
}
