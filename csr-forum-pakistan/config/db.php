<?php
require_once __DIR__ . '/config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset(DB_CHARSET);
} catch (mysqli_sql_exception $e) {
    $msg = APP_DEBUG
        ? 'Database connection failed: ' . $e->getMessage()
          . '<br><br>Make sure XAMPP MySQL is running and you have imported <code>database/csr_forum.sql</code> in phpMyAdmin.'
        : 'Site unavailable. Please try again later.';
    die($msg);
}
