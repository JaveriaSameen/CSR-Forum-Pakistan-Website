<?php
// ============================================================
// CSR Forum Pakistan — Shared Helper Functions
// ============================================================

require_once __DIR__ . '/../config/db.php';

// ---- Security ---------------------------------------------------

function clean($v) {
    return htmlspecialchars(trim((string)($v ?? '')), ENT_QUOTES, 'UTF-8');
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf() {
    $t = $_POST['csrf_token'] ?? '';
    if (!$t || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $t)) {
        http_response_code(400);
        die('Security check failed. Please go back and try again.');
    }
}

// ---- Navigation / redirect ---------------------------------------

function base_url($path = '') {
    return BASE_URL . '/' . ltrim($path, '/');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// ---- Flash messages ----------------------------------------------

function set_flash($type, $msg) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $msg];
}

function get_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

// ---- Text helpers ------------------------------------------------

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = trim(strtolower($text), '-');
    $text = preg_replace('~[^-\w]+~', '', $text);
    return $text ?: 'item-' . time();
}

function truncate($text, $limit = 150) {
    $text = strip_tags((string)$text);
    return mb_strlen($text) <= $limit ? $text : mb_substr($text, 0, $limit) . '…';
}

function format_date($date, $fmt = 'd M Y') {
    if (!$date || $date === '0000-00-00') return '';
    return date($fmt, strtotime($date));
}

// ---- Settings store --------------------------------------------

function get_setting($key, $default = '') {
    global $conn;
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        $r = $conn->query('SELECT setting_key, setting_value FROM site_settings');
        while ($row = $r->fetch_assoc()) $cache[$row['setting_key']] = $row['setting_value'];
    }
    return $cache[$key] ?? $default;
}

// ---- DB helpers (prepared statements) --------------------------

function db_fetch_all($sql, $types = '', $params = []) {
    global $conn;
    $s = $conn->prepare($sql);
    if ($types && $params) $s->bind_param($types, ...$params);
    $s->execute();
    $rows = $s->get_result()->fetch_all(MYSQLI_ASSOC);
    $s->close();
    return $rows;
}

function db_fetch_one($sql, $types = '', $params = []) {
    $rows = db_fetch_all($sql, $types, $params);
    return $rows[0] ?? null;
}

function db_execute($sql, $types = '', $params = []) {
    global $conn;
    $s = $conn->prepare($sql);
    if ($types && $params) $s->bind_param($types, ...$params);
    $ok = $s->execute();
    $id = $s->insert_id;
    $s->close();
    return ['ok' => $ok, 'insert_id' => $id];
}

// ---- File uploads -----------------------------------------------

function handle_upload($field, $subfolder, $allowedTypes, &$error = null) {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK)          { $error = 'Upload failed (code ' . $file['error'] . ').'; return null; }
    if ($file['size'] > MAX_UPLOAD_SIZE)            { $error = 'File too large (max 5 MB).'; return null; }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedTypes, true))       { $error = 'Type not allowed: ' . implode(', ', $allowedTypes); return null; }
    $dir = UPLOAD_PATH . '/' . $subfolder;
    if (!is_dir($dir)) mkdir($dir, 0755, true);
    $name = slugify(pathinfo($file['name'], PATHINFO_FILENAME)) . '-' . time() . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) { $error = 'Could not save file.'; return null; }
    return $name;
}

function upload_url($subfolder, $filename) {
    if (empty($filename)) return base_url('assets/images/placeholder.svg');
    return UPLOAD_URL . '/' . $subfolder . '/' . $filename;
}
