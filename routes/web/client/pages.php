<?php

// ── Client / Public Page Routes ───────────────────────────────
Router::get('',               ['HomeController',  'index']);
Router::get('post/{slug}',     ['HomeController',  'single']);
Router::get('category/{slug}', ['LegacyRedirectController', 'legacyCategory']);
Router::get('tag/{slug}',      ['LegacyRedirectController', 'legacyTag']);
Router::get('search',          ['HomeController',  'search']);

Router::get('about',           ['HomeController',  'about']);
Router::get('terms',           ['LegalController', 'terms']);
Router::get('privacy',         ['LegalController', 'privacy']);

// ── SEO ────────────────────────────────────────────────────────
Router::get('sitemap.xml',     ['SitemapController', 'xml']);
Router::get('robots.txt',      ['SitemapController', 'robots']);

// Profile redirect helper
Router::get('profile', function() {
    if (!Auth::check()) {
        Router::redirect('login');
    }
    $u = Session::get('user');
    $role = $u['role'] ?? 'user';
    if ($role === 'superadmin') {
        Router::redirect('superadmin/profile');
    } elseif (in_array($role, ['admin', 'editor'])) {
        Router::redirect('admin/profile');
    } else {
        Router::redirect('app/profile');
    }
});

// Legacy WordPress permalink (/{slug}) → 301 to /post/{slug}. Must stay
// last among client routes; unknown slugs return the normal 404.
Router::get('{slug}',          ['LegacyRedirectController', 'legacyPost']);
