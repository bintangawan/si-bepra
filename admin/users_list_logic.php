<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';

$result = $conn->query("SELECT id, nama, email, role FROM users ORDER BY id DESC");
$users = [];
while ($row = $result->fetch_assoc()) {
  $users[] = $row;
}

jsonResponse($users, 200, "List user berhasil diambil");
