<?php

// ── Client / Public AJAX Routes ───────────────────────────────
Router::post('ajax/comments/store',    ['CommentController', 'ajaxStore']);
Router::post('ajax/comments/captcha',  ['CommentController', 'ajaxCaptcha']);
