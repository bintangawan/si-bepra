<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../helpers/auth.php';

if (!isLoggedIn() || !hasRole('mahasiswa')) jsonResponse([], 403, "Akses ditolak");

$uid = currentUser()['id'];
$stmt = $conn->prepare("
  SELECT id, tanggal_pengajuan, status_laboran, status_kalab, file_pendukung, catatan,
         laboran_id, kalab_id, approved_laboran_at, approved_kalab_at
  FROM pengajuan
  WHERE mahasiswa_id = ?
  ORDER BY created_at DESC
");
$stmt->bind_param("i", $uid);
$stmt->execute();
$res = $stmt->get_result();
$data = [];
while ($row = $res->fetch_assoc()) $data[] = $row;
jsonResponse($data);
