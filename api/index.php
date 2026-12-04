<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$page = preg_replace('/\.php$/', '', trim($path, '/'));
if ($page === '') $page = 'index';

$blocked = ['config', 'config.sample', 'inc'];
$file = __DIR__ . '/../app/' . $page . '.php';

if (!preg_match('/^[A-Za-z0-9_]+$/', $page) || in_array($page, $blocked) || !is_file($file)) {
    http_response_code(404);
    exit('Halaman tidak ditemukan');
}

chdir(__DIR__ . '/../app');
require $file;