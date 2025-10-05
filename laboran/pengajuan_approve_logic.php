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

  $input = json_decode(file_get_contents("php://input"), true);
  $id = intval($input['id'] ?? 0);
  $catatan = trim($input['catatan'] ?? '');

  if ($id <= 0) {
    jsonResponse([], 400, "ID tidak valid");
    exit;
  }

  $laboran_id = currentUser()['id'];
  $stmt = $conn->prepare("
    UPDATE pengajuan 
    SET status_laboran = 'disetujui',
        laboran_id = ?,
        catatan = ?,
        approved_laboran_at = NOW(),
        updated_at = NOW()
    WHERE id = ?
  ");
  $stmt->bind_param("isi", $laboran_id, $catatan, $id);
  $stmt->execute();

  jsonResponse([], 200, "Pengajuan berhasil disetujui oleh Laboran");
} catch (Throwable $e) {
  jsonResponse([], 500, "Server error: ".$e->getMessage());
}
