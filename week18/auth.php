<?php
require_once __DIR__ . '/bootstrap.php';
ini_set('session.use_strict_mode', '1');
session_name('campus_session');
session_set_cookie_params([
    'path' => parse_url(url(), PHP_URL_PATH),
    'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax'
]);
session_start();
header('X-Robots-Tag: noindex');
$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf_token'], field('csrf_token'))) {
    http_response_code(403);
    exit('Invalid request.');
}
function require_login(): void {
    if (!isset($_SESSION['user_id'])) redirect('login.php');
}
$prefix = $config['prefix'];
if (!preg_match('/^[a-z0-9_]*$/D', $prefix)) throw new RuntimeException('Invalid table prefix');
$pdo = new PDO($config['dsn'], $config['user'], $config['secret'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
