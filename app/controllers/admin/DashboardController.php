<?php

class DashboardController extends Controller
{
    public function index()
    {
        require_once 'app/models/User.php';
        require_once 'app/models/Post.php';
        require_once 'app/models/Category.php';

        $userModel   = new User();
        $allUsers    = $userModel->getAll();
        $totalUsers  = count($allUsers);
        $activeUsers = count(array_filter($allUsers, fn($u) => $u['status'] === 'active'));
        $inactiveUsers = $totalUsers - $activeUsers;
        $newThisMonth  = count(array_filter($allUsers, fn($u) =>
            date('Y-m', strtotime($u['created_at'])) === date('Y-m')
        ));
        $recentUsers = array_slice($allUsers, 0, 5);

        // CMS Metrics
        $postModel       = new Post();
        $catModel        = new Category();
        $totalPosts      = $postModel->count();
        $publishedPosts  = $postModel->count(['status' => 'published']);
        $totalCategories = count($catModel->getAll());
        $recentPosts     = $postModel->getAll([], 5, 0);

        $this->admin('admin/dashboard', [
            'title'           => 'Dashboard',
            'totalUsers'      => $totalUsers,
            'activeUsers'     => $activeUsers,
            'inactiveUsers'   => $inactiveUsers,
            'newThisMonth'    => $newThisMonth,
            'recentUsers'     => $recentUsers,
            'totalPosts'      => $totalPosts,
            'publishedPosts'  => $publishedPosts,
            'totalCategories' => $totalCategories,
            'recentPosts'     => $recentPosts,
        ]);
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
