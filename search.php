<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: text/html; charset=UTF-8');
// This endpoint is fetched only by app.js to refresh the results
// container. It intentionally shares includes/results.php with
// index.php so a live search and a full page load never disagree.

$categorySlug = isset($_GET['category']) ? trim((string) $_GET['category']) : null;
$search       = isset($_GET['q']) ? trim((string) $_GET['q']) : null;
$page         = isset($_GET['page']) ? max(1, (int) $_GET['page']) : 1;
$perPage      = ITEMS_PER_PAGE;

require __DIR__ . '/includes/results.php';
