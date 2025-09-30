<?php
require_once __DIR__ . '/../config/constants.php';
require_once BASE_PATH . 'helpers/response.php';
require_once BASE_PATH . 'helpers/auth.php';

// hapus semua data sesi
$_SESSION = [];
if (ini_get('session.use_cookies')) {
  $params = session_get_cookie_params();
  setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();

jsonResponse([], 200, 'Logout berhasil');
