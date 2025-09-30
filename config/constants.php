<?php
// HARUS selaras dengan .htaccess: RewriteBase /si-bepra.com/
define('BASE_DIR', '/si-bepra.com/');

// Bangun ROOT_URL absolut (http/https + host + BASE_DIR)
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('ROOT_URL', $scheme . '://' . $host . BASE_DIR);

// Path filesystem absolut untuk require
define('BASE_PATH', __DIR__ . '/../');
