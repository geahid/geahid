<?php
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);
$config = require __DIR__ . '/config.php';
ini_set('display_errors', $config['debug'] ? '1' : '0');
$base = rtrim($config['base_url'], '/');
if (!filter_var($base, FILTER_VALIDATE_URL) || !preg_match('#^https?://#', $base)) {
    exit('Configure base_url before using this site.');
}
function url(string $path = ''): string {
    global $base;
    return $base . '/' . $path;
}
function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function redirect(string $path): never {
    header('Location: ' . url($path), true, 303);
    exit;
}
function field(string $name): string {
    return is_string($_POST[$name] ?? null) ? $_POST[$name] : '';
}
$secure = str_starts_with($base, 'https://');
if ($secure) header('Strict-Transport-Security: max-age=31536000');
header("Content-Security-Policy: default-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'; form-action 'self'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Cache-Control: no-store');
