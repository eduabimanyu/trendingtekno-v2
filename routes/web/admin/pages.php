<?php

// ── Admin Page Routes ─────────────────────────────────────────
Router::get('admin/dashboard',    ['DashboardController', 'index'])->middleware('admin');
Router::get('admin/posts',        ['PostController', 'index'])->middleware('admin');
Router::get('admin/posts/create', ['PostController', 'create'])->middleware('admin');
Router::get('admin/posts/edit',   ['PostController', 'edit'])->middleware('admin');
Router::get('admin/categories',   ['CategoryController', 'index'])->middleware('admin');
Router::get('admin/tags',         ['TagController', 'index'])->middleware('admin');
Router::get('admin/ads',          ['AdController', 'index'])->middleware('admin');
Router::get('admin/comments',     ['CommentController', 'index'])->middleware('admin');
Router::get('admin/menus',        ['MenuController', 'index'])->middleware('admin');
Router::get('admin/users',        ['UserController', 'index'])->middleware('admin');
Router::get('admin/settings',     ['SettingController', 'index'])->middleware('admin');
Router::get('admin/backups/download/{file}', ['BackupController', 'download'])->middleware('admin');
Router::get('admin/profile',      ['DashboardController', 'profile'])->middleware('admin');
