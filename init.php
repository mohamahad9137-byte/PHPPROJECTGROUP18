<?php
/* Loaded by every page: database, session, cookies and helper functions. */
require_once __DIR__ . '/../config/database.php';
session_start();
const SESSION_LIMIT = 300; // 5 minutes of inactivity
const METHODS = ['EVC Plus', 'ZAAD', 'Sahal', 'eDahab', 'Visa / Mastercard', 'PayPal', 'Bank transfer', 'Cash at office'];
const PLANS = ['Standard' => 1.0, 'Premium' => 1.3, 'VIP' => 1.7];

define('BASE', rtrim(str_replace(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '',
    str_replace('\\', '/', dirname(__DIR__))), '/'));

function url($path = '') { return BASE . '/' . $path; }
function e($value) { return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'); }
function redirect($path) { header('Location: ' . url($path)); exit; }

/* Run a prepared statement (protects against SQL injection). */
function q($sql, $params = []) {
    global $conn;
    $stmt = $conn->prepare($sql);
    if ($params) { $stmt->bind_param(str_repeat('s', count($params)), ...$params); }
    $stmt->execute();
    $result = $stmt->get_result();
    return $result ?: $stmt;
}
function rows($sql, $p = []) { return q($sql, $p)->fetch_all(MYSQLI_ASSOC); }
function row($sql, $p = []) { return q($sql, $p)->fetch_assoc(); }

/* Website text stored in the database */
function content($slug) {
    return row('SELECT title, body FROM contents WHERE slug = ?', [$slug]) ?? ['title' => '', 'body' => ''];
}
/* Uploaded picture, or a built-in illustration that matches the place name */
function image($file, $name = '') {
    if ($file) { return url('uploads/' . rawurlencode($file)); }
    $art = ['zanzibar' => 'zanzibar', 'istanbul' => 'istanbul', 'dubai' => 'dubai', 'kuala' => 'malaysia', 'malaysia' => 'malaysia'];
    foreach ($art as $word => $pic) { if (stripos($name, $word) !== false) { return url("assets/img/$pic.svg"); } }
    return url('assets/img/travel.svg');
}
/* Profile picture, or the default avatar when there is none */
function avatar($file) { return $file ? url('uploads/' . rawurlencode($file)) : url('assets/img/avatar.svg'); }

/* CSRF protection for every POST form */
function csrf() {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}
function posted() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { return false; }
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { exit('Invalid form token. Go back and reload the page.'); }
    return true;
}
function input($key) { return trim((string) ($_POST[$key] ?? '')); }
function flash($msg = null) {
    if ($msg !== null) { $_SESSION['flash'] = $msg; return; }
    $m = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $m;
}

/* Save an uploaded picture. Returns the file name, or $old when nothing was uploaded. */
function upload($field, $old, &$errors) {
    if (empty($_FILES[$field]['name'])) { return $old; }
    $f = $_FILES[$field];
    $info = $f['error'] === 0 ? @getimagesize($f['tmp_name']) : false;
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    if (!$info || !isset($types[$info[2]]) || $f['size'] > 2 * 1024 * 1024) {
        $errors[] = 'Picture must be a JPG, PNG or WEBP under 2 MB.'; return $old;
    }
    $name = bin2hex(random_bytes(8)) . '.' . $types[$info[2]];
    move_uploaded_file($f['tmp_name'], __DIR__ . '/../uploads/' . $name);
    return $name;
}

/* ---------- Sessions and cookies ---------- */
function cookie($name, $value, $time) {
    setcookie($name, $value, ['expires' => $time, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
}
function start_login($user, $remember) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['last_activity'] = time();
    if ($remember) {
        $token = bin2hex(random_bytes(32));
        q('UPDATE users SET remember_token = ? WHERE id = ?', [hash('sha256', $token), $user['id']]);
        cookie('remember_token', $token, time() + 30 * 86400);
        cookie('remember_user', $user['username'], time() + 30 * 86400);
    }
}
function forget_token($id) {
    q('UPDATE users SET remember_token = NULL WHERE id = ?', [$id]);
    cookie('remember_token', '', time() - 3600);
}

/* 1) expire idle sessions  2) restore a remembered login  3) load the current user */
if (isset($_SESSION['user_id']) && time() - $_SESSION['last_activity'] > SESSION_LIMIT) {
    forget_token($_SESSION['user_id']);
    $_SESSION = [];
    session_regenerate_id(true);
    redirect('auth/login.php?expired=1');
}
if (!isset($_SESSION['user_id']) && !empty($_COOKIE['remember_token'])) {
    $u = row("SELECT * FROM users WHERE remember_token = ? AND status = 'active'", [hash('sha256', $_COOKIE['remember_token'])]);
    if ($u) { start_login($u, false); }
}
$me = null;
if (isset($_SESSION['user_id'])) {
    $me = row("SELECT * FROM users WHERE id = ? AND status = 'active'", [$_SESSION['user_id']]);
    if ($me) { $_SESSION['last_activity'] = time(); } else { $_SESSION = []; }
}
function require_login() { global $me; if (!$me) { redirect('auth/login.php?denied=1'); } }
function require_admin() {
    global $me; require_login();
    if ($me['user_type'] !== 'admin') { http_response_code(403); exit('Access denied: administrators only.'); }
}
