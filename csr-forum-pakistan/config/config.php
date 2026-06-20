<?php
// ============================================================
// CSR Forum Pakistan — Configuration
// Edit DB_* constants to match your XAMPP MySQL setup
// ============================================================

define('DB_HOST',    'localhost');
define('DB_NAME',    'csr_forum_pk');
define('DB_USER',    'root');
define('DB_PASS',    '');        // XAMPP default: empty
define('DB_CHARSET', 'utf8mb4');

// BASE_URL: the subfolder under htdocs where this project lives.
// e.g. if the folder is htdocs/csr-forum-pakistan → '/csr-forum-pakistan'
// If you put it directly in htdocs root → ''
define('BASE_URL', '/csr-forum-pakistan');

define('SITE_NAME',   'CSR Forum Pakistan');
define('ROOT_PATH',   dirname(__DIR__));
define('UPLOAD_PATH', ROOT_PATH . '/assets/uploads');
define('UPLOAD_URL',  BASE_URL . '/assets/uploads');

// Upload limits
define('MAX_UPLOAD_SIZE',      5 * 1024 * 1024); // 5 MB
define('ALLOWED_IMAGE_TYPES',  ['jpg','jpeg','png','webp','gif']);
define('ALLOWED_DOC_TYPES',    ['pdf','doc','docx','xls','xlsx','ppt','pptx']);

// Debug: set false on live/shared hosting
define('APP_DEBUG', true);
if (APP_DEBUG) { error_reporting(E_ALL); ini_set('display_errors','1'); }
else           { error_reporting(0);     ini_set('display_errors','0'); }

date_default_timezone_set('Asia/Karachi');

if (session_status() === PHP_SESSION_NONE) { session_start(); }
