<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/response.php';
require_once __DIR__ . '/../helpers/auth.php';

header('Content-Type: application/json; charset=UTF-8');

try {
  if (!isLoggedIn() || !hasRole('kalab')) {
    jsonResponse([], 403, "Akses ditolak");
    exit;
  }

  $method = $_SERVER['REQUEST_METHOD'];

  if ($method === 'GET') {
    $page     = max(1, (int)($_GET['page'] ?? 1));
    $perPage  = max(1, (int)($_GET['per_page'] ?? 10));
    $offset   = ($page - 1) * $perPage;
    $q        = trim($_GET['q'] ?? '');

    // === Stats global (tidak terpengaruh filter) ===
    $stats = [
      "pending"   => (int)$conn->query("SELECT COUNT(*) AS c FROM pengajuan WHERE status_kalab='pending'")->fetch_assoc()['c'],
      "disetujui" => (int)$conn->query("SELECT COUNT(*) AS c FROM pengajuan WHERE status_kalab='disetujui'")->fetch_assoc()['c'],
      "ditolak"   => (int)$conn->query("SELECT COUNT(*) AS c FROM pengajuan WHERE status_kalab='ditolak'")->fetch_assoc()['c'],
    ];

    // === Filter untuk list (optional) ===
    $whereSql = "";
    $binds = [];
    $types = "";

    if ($q !== "") {
      // cari nama_mahasiswa atau tanggal_pengajuan (LIKE)
      $whereSql = "WHERE nama_mahasiswa LIKE ? OR tanggal_pengajuan LIKE ?";
      $like = "%{$q}%";
      $binds[] = $like; $types .= "s";
      $binds[] = $like; $types .= "s";
    }

    // === Total filtered ===
    $sqlCount = "SELECT COUNT(*) AS c FROM v_pengajuan_lengkap {$whereSql}";
    $stmt = $conn->prepare($sqlCount);
    if ($whereSql !== "") {
      $stmt->bind_param($types, ...$binds);
    }
    $stmt->execute();
    $totalFiltered = (int)$stmt->get_result()->fetch_assoc()['c'];
    $stmt->close();

    $totalPages = max(1, (int)ceil($totalFiltered / $perPage));

    // === Data page ===
    $cols = "pengajuan_id, nama_mahasiswa, tanggal_pengajuan, status_laboran, status_kalab, 
             nama_laboran, nama_kalab, approved_laboran_at, approved_kalab_at, file_pendukung, catatan, created_at";
    $sqlData = "SELECT {$cols} FROM v_pengajuan_lengkap {$whereSql} ORDER BY created_at DESC LIMIT ? OFFSET ?";
    $stmt = $conn->prepare($sqlData);

    if ($whereSql !== "") {
      $types2 = $types . "ii";
      $binds2 = array_merge($binds, [$perPage, $offset]);
      $stmt->bind_param($types2, ...$binds2);
    } else {
      $stmt->bind_param("ii", $perPage, $offset);
    }

    $stmt->execute();
    $res = $stmt->get_result();
    $rows = $res->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    jsonResponse([
      "data" => $rows,
      "stats" => $stats,
      "pagination" => [
        "page"       => $page,
        "perPage"    => $perPage,
        "total"      => $totalFiltered,
        "totalPages" => $totalPages,
      ]
    ], 200, "OK");
    exit;
  }

  if ($method === 'POST') {
    $input  = json_decode(file_get_contents("php://input"), true);
    $id     = (int)($input['id'] ?? 0);
    $status = $input['status'] ?? '';

    if ($id <= 0 || !in_array($status, ['disetujui','ditolak'], true)) {
      jsonResponse([], 400, "Input tidak valid");
      exit;
    }

    $kalab_id = currentUser()['id'];
    $stmt = $conn->prepare("
      UPDATE pengajuan
      SET status_kalab = ?, kalab_id = ?, approved_kalab_at = NOW(), updated_at = NOW()
      WHERE id = ?
    ");
    $stmt->bind_param("sii", $status, $kalab_id, $id);
    $stmt->execute();
    $stmt->close();

    jsonResponse([], 200, "Status pengajuan berhasil diperbarui");
    exit;
  }

  jsonResponse([], 405, "Metode tidak didukung");
} catch (Throwable $e) {
  jsonResponse([], 500, "Server error: ".$e->getMessage());
}