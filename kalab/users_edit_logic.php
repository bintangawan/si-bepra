<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';

$input = json_decode(file_get_contents("php://input"), true);
$id = $input['id'] ?? '';
$nama = $input['nama'] ?? '';
$email = $input['email'] ?? '';
$password = $input['password'] ?? '';
$role = $input['role'] ?? 'mahasiswa';

if (!$id || !$nama || !$email) {
  jsonResponse([], 400, "Data tidak lengkap");
}

if ($password) {
  $hash = password_hash($password, PASSWORD_BCRYPT);
  $stmt = $conn->prepare("UPDATE users SET nama=?, email=?, password=?, role=? WHERE id=?");
  $stmt->bind_param("ssssi", $nama, $email, $hash, $role, $id);
} else {
  $stmt = $conn->prepare("UPDATE users SET nama=?, email=?, role=? WHERE id=?");
  $stmt->bind_param("sssi", $nama, $email, $role, $id);
}

if ($stmt->execute()) {
  jsonResponse([], 200, "User berhasil diperbarui");
} else {
  jsonResponse([], 500, "Gagal update user");
}
