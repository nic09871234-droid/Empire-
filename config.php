<?php
/**
 * Prompt Empire — configuration
 * Edit the values below after importing database/schema.sql.
 * Do not rename this file or move it out of the project root.
 */

// ---- Database ----------------------------------------------------
define('DB_HOST', 'localhost');
define('DB_NAME', 'prompt_empire');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_CHARSET', 'utf8mb4');

// ---- Site ----------------------------------------------------------
define('SITE_NAME', 'Prompt Empire');
define('SITE_TAGLINE', '2,000 prompts. 50 categories. One vault.');
define('ITEMS_PER_PAGE', 24);

// ---- Security --------------------------------------------------------
// Used to salt the session name only — change this to any random string.
define('APP_KEY', 'change-this-to-a-random-string');

// ---- Environment -------------------------------------------------
// Set to false before you deploy to a live server.
define('APP_DEBUG', true);

if (APP_DEBUG) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}
