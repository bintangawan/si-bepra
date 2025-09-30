<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';

$query = $conn->query("SELECT status, COUNT(*) as total FROM pengajuan GROUP BY status");
$data = ["pending" => 0, "disetujui" => 0, "ditolak" => 0];
while ($row = $query->fetch_assoc()) {
  $data[$row['status']] = (int)$row['total'];
}

jsonResponse($data, 200, "Data laporan berhasil diambil");
