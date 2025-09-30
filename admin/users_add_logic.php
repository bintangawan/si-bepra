<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';

$input = json_decode(file_get_contents("php://input"), true);
$nama = $input['nama'] ?? '';
$email = $input['email'] ?? '';
$password = $input['password'] ?? '';
$role = $input['role'] ?? 'mahasiswa';

if (!$nama || !$email || !$password) {
  jsonResponse([], 400, "Data tidak lengkap");
}

$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $conn->prepare("INSERT INTO users (nama, email, password, role) VALUES (?,?,?,?)");
$stmt->bind_param("ssss", $nama, $email, $hash, $role);

if ($stmt->execute()) {
  jsonResponse([], 200, "User berhasil ditambahkan");
} else {
  jsonResponse([], 500, "Gagal menambah user");
}
