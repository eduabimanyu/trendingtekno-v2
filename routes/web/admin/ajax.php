<?php

// ── Admin AJAX Routes ─────────────────────────────────────────
Router::post('ajax/users/create',        ['UserController', 'ajaxCreate'])->middleware('admin');
Router::post('ajax/users/update',        ['UserController', 'ajaxUpdate'])->middleware('admin');
Router::post('ajax/users/delete',        ['UserController', 'ajaxDelete'])->middleware('admin');

// Posts
Router::post('ajax/posts/store',         ['PostController', 'ajaxStore'])->middleware('admin');
Router::post('ajax/posts/update',        ['PostController', 'ajaxUpdate'])->middleware('admin');
Router::post('ajax/posts/delete',        ['PostController', 'ajaxDelete'])->middleware('admin');
Router::post('ajax/posts/seo-suggestion', ['PostController', 'ajaxSeoSuggestion'])->middleware('admin');

// Categories
Router::post('ajax/categories/create',   ['CategoryController', 'ajaxCreate'])->middleware('admin');
Router::post('ajax/categories/update',   ['CategoryController', 'ajaxUpdate'])->middleware('admin');
Router::post('ajax/categories/delete',   ['CategoryController', 'ajaxDelete'])->middleware('admin');

// Tags
Router::post('ajax/tags/create',         ['TagController', 'ajaxCreate'])->middleware('admin');
Router::post('ajax/tags/update',         ['TagController', 'ajaxUpdate'])->middleware('admin');
Router::post('ajax/tags/delete',         ['TagController', 'ajaxDelete'])->middleware('admin');

// Banner & Ads
Router::post('ajax/ads/store',           ['AdController', 'ajaxStore'])->middleware('admin');
Router::post('ajax/ads/update',          ['AdController', 'ajaxUpdate'])->middleware('admin');
Router::post('ajax/ads/delete',          ['AdController', 'ajaxDelete'])->middleware('admin');
Router::post('ajax/ads/toggle',          ['AdController', 'ajaxToggle'])->middleware('admin');

// Comments moderation
Router::post('ajax/comments/update-status', ['CommentController', 'ajaxUpdateStatus'])->middleware('admin');
Router::post('ajax/comments/delete',        ['CommentController', 'ajaxDelete'])->middleware('admin');

// Menu Management
Router::post('ajax/menus/store',         ['MenuController', 'ajaxStore'])->middleware('admin');
Router::post('ajax/menus/update',        ['MenuController', 'ajaxUpdate'])->middleware('admin');
Router::post('ajax/menus/delete',        ['MenuController', 'ajaxDelete'])->middleware('admin');
Router::post('ajax/menus/toggle',        ['MenuController', 'ajaxToggle'])->middleware('admin');

// Site Settings
Router::post('ajax/settings/update',     ['SettingController', 'ajaxUpdate'])->middleware('admin');

// Backup & Restore
Router::post('ajax/backup/create',       ['BackupController', 'ajaxCreate'])->middleware('admin');
Router::post('ajax/backup/restore',      ['BackupController', 'ajaxRestore'])->middleware('admin');
Router::post('ajax/backup/delete',       ['BackupController', 'ajaxDelete'])->middleware('admin');
Router::post('ajax/backup/upload',       ['BackupController', 'ajaxUpload'])->middleware('admin');
