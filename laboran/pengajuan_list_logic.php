<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../helpers/auth.php';

header('Content-Type: application/json; charset=UTF-8');

try {
  if (!isLoggedIn() || !hasRole('laboran')) {
    jsonResponse([], 403, "Akses ditolak");
    exit;
  }

  $sql = "
    SELECT 
      p.id AS pengajuan_id,
      p.tanggal_pengajuan,
      p.status_laboran,
      p.status_kalab,
      p.file_pendukung,
      u.nama AS nama_mahasiswa
    FROM pengajuan p
    JOIN users u ON p.mahasiswa_id = u.id
    ORDER BY p.created_at DESC
  ";
  $res = $conn->query($sql);
  $rows = $res->fetch_all(MYSQLI_ASSOC);

  jsonResponse($rows, 200, "List pengajuan berhasil diambil");
} catch (Throwable $e) {
  jsonResponse([], 500, "Server error: ".$e->getMessage());
}
