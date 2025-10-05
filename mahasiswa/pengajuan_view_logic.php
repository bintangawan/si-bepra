<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../helpers/auth.php';

if (!isLoggedIn() || !hasRole('mahasiswa')) jsonResponse([], 403, "Akses ditolak");

$id = intval($_GET['id'] ?? 0);
$uid = currentUser()['id'];

if ($id <= 0) jsonResponse([], 400, "ID tidak valid");

$stmt = $conn->prepare("
  SELECT p.*, 
         l.nama AS nama_laboran, 
         k.nama AS nama_kalab
  FROM pengajuan p
  LEFT JOIN users l ON p.laboran_id = l.id
  LEFT JOIN users k ON p.kalab_id = k.id
  WHERE p.id = ? AND p.mahasiswa_id = ?
");
$stmt->bind_param("ii", $id, $uid);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) jsonResponse([], 404, "Data tidak ditemukan");
jsonResponse($res->fetch_assoc());
