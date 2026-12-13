<?php
// Render the public sitemap for this installation, not a hard-coded host.
if (PHP_SAPI !== 'cli') exit;
require __DIR__ . '/bootstrap.php';
$xml = file_get_contents(__DIR__ . '/sitemap.xml');
if (!file_put_contents(__DIR__ . '/public/sitemap.xml', str_replace('{{base_url}}', e($base), $xml))) {
    exit(1);
}
