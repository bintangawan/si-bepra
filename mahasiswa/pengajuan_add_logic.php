<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../helpers/auth.php';

if (!isLoggedIn() || !hasRole('mahasiswa')) jsonResponse([], 403, "Akses ditolak");

$uid = currentUser()['id'];
$tanggal = date('Y-m-d');
$filename = null;

if (!empty($_FILES['file']['name'])) {
  $targetDir = __DIR__ . '/../storage/uploads/';
  if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
  $ext = pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION);
  $filename = 'pengajuan_' . time() . '.' . $ext;
  move_uploaded_file($_FILES['file']['tmp_name'], $targetDir . $filename);
}

$stmt = $conn->prepare("
  INSERT INTO pengajuan (mahasiswa_id, tanggal_pengajuan, file_pendukung)
  VALUES (?, ?, ?)
");
$stmt->bind_param("iss", $uid, $tanggal, $filename);
$ok = $stmt->execute();

if ($ok) jsonResponse([], 200, "Pengajuan berhasil dikirim");
else jsonResponse([], 500, "Gagal menyimpan pengajuan: " . $stmt->error);
