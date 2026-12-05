<?php

/**
 * Public entry point for shared hosting.
 * Proxies to the main application index.php one level up.
 */

// Ensure the main index.php exists
$mainIndex = __DIR__ . '/../index.php';
if (!file_exists($mainIndex)) {
    http_response_code(500);
    exit('Application entry point not found.');
}

require_once $mainIndex;
