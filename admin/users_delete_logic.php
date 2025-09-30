<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';

$input = json_decode(file_get_contents("php://input"), true);
$id = $input['id'] ?? '';

if (!$id) jsonResponse([], 400, "ID tidak valid");

$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
  jsonResponse([], 200, "User berhasil dihapus");
} else {
  jsonResponse([], 500, "Gagal menghapus user");
}
