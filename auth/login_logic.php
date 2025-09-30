<?php
require_once __DIR__ . '/../config/constants.php';
require_once BASE_PATH . 'config/database.php';
require_once BASE_PATH . 'helpers/response.php';
require_once BASE_PATH . 'helpers/auth.php';
require_once BASE_PATH . 'helpers/utils.php';

$input = json_decode(file_get_contents('php://input'), true) ?? [];

$email    = filter_var($input['email'] ?? '', FILTER_VALIDATE_EMAIL) ? strtolower(trim($input['email'])) : '';
$password = $input['password'] ?? '';

if (!$email || !$password) {
  jsonResponse([], 400, 'Email dan password wajib diisi');
}

$stmt = $conn->prepare('SELECT id, nama, email, password, role FROM users WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
  jsonResponse([], 404, 'User tidak ditemukan');
}

if (!password_verify($password, $user['password'])) {
  jsonResponse([], 401, 'Password salah');
}

// simpan session minimal (id, nama, role)
$_SESSION['user'] = [
  'id'   => (int)$user['id'],
  'nama' => $user['nama'],
  'role' => $user['role'],
];

jsonResponse($_SESSION['user'], 200, 'Login berhasil');
