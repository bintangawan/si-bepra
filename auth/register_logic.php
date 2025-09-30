<?php
require_once __DIR__ . '/../config/constants.php';
require_once BASE_PATH . 'config/database.php';
require_once BASE_PATH . 'helpers/response.php';
require_once BASE_PATH . 'helpers/utils.php';

$input = json_decode(file_get_contents('php://input'), true) ?? [];

$nama     = cleanInput($input['nama'] ?? '');
$emailRaw = $input['email'] ?? '';
$email    = filter_var($emailRaw, FILTER_VALIDATE_EMAIL) ? strtolower(trim($emailRaw)) : '';
$password = $input['password'] ?? '';

if (!$nama || !$email || !$password) {
  jsonResponse([], 400, 'Semua field wajib diisi');
}

if (strlen($password) < 6) {
  jsonResponse([], 422, 'Password minimal 6 karakter');
}

// cek duplikasi email
$cek = $conn->prepare('SELECT id FROM users WHERE email = ?');
$cek->bind_param('s', $email);
$cek->execute();
if ($cek->get_result()->fetch_assoc()) {
  jsonResponse([], 409, 'Email sudah terdaftar');
}

$hash = password_hash($password, PASSWORD_BCRYPT);

$ins = $conn->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'mahasiswa')");
$ins->bind_param('sss', $nama, $email, $hash);
$ins->execute();

jsonResponse(['id' => $ins->insert_id, 'nama' => $nama, 'email' => $email, 'role' => 'mahasiswa'], 200, 'Registrasi berhasil');
