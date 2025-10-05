<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/response.php';
require_once __DIR__ . '/auth.php';

if (!isLoggedIn()) {
    jsonResponse([], 403, "Akses ditolak, login terlebih dahulu");
    exit;
}

$id = intval($_GET['pengajuan_id'] ?? 0);
if ($id <= 0) {
    jsonResponse([], 400, "ID pengajuan tidak valid");
    exit;
}

// Ambil data pengajuan + nama laboran/kalab
$stmt = $conn->prepare("
    SELECT 
        p.id, p.tanggal_pengajuan,
        p.status_laboran, p.status_kalab,
        p.approved_laboran_at, p.approved_kalab_at,
        u.nama AS nama_mahasiswa, u.email, u.id AS mahasiswa_id,
        l.nama AS nama_laboran, k.nama AS nama_kalab
    FROM pengajuan p
    JOIN users u ON p.mahasiswa_id = u.id
    LEFT JOIN users l ON p.laboran_id = l.id
    LEFT JOIN users k ON p.kalab_id = k.id
    WHERE p.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$pengajuan = $res->fetch_assoc();

if (!$pengajuan) {
    jsonResponse([], 404, "Data pengajuan tidak ditemukan");
    exit;
}
if ($pengajuan['status_laboran'] !== 'disetujui') {
    jsonResponse([], 403, "Belum disetujui oleh Laboran");
    exit;
}
if ($pengajuan['status_kalab'] !== 'disetujui') {
    jsonResponse([], 403, "Belum diverifikasi oleh Kalab");
    exit;
}

/* -----------------------------
   Robust autoloader untuk Dompdf
   ----------------------------- */
$projectRoot = dirname(__DIR__) . DIRECTORY_SEPARATOR; // .../si-bepra.com/
$autoloadCandidates = [
  // via Composer (direkomendasikan)
  $projectRoot . 'vendor/autoload.php',
  __DIR__ . '/../vendor/autoload.php',
  // manual drop-in (folder dompdf ditaruh sendiri)
  __DIR__ . '/dompdf/autoload.inc.php',
  $projectRoot . 'libs/dompdf/autoload.inc.php',
];

$autoloadFound = false;
foreach ($autoloadCandidates as $path) {
    if (is_file($path)) {
        require_once $path;
        $autoloadFound = true;
        break;
    }
}

if (!$autoloadFound) {
    // Kasih error JSON yang jelas biar frontend nggak crash
    jsonResponse([], 500,
        "Dompdf tidak ditemukan. Install via Composer: `composer require dompdf/dompdf` ".
        "atau letakkan folder Dompdf di salah satu path: \n" .
        implode("\n", $autoloadCandidates)
    );
    exit;
}

use Dompdf\Dompdf;
use Dompdf\Options;

// Generate PDF
$options = new Options();
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);

$today = date('d F Y');

$html = '
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
<style>
body { font-family: DejaVu Sans, sans-serif; line-height: 1.6; margin: 50px; }
.header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
h2,h3 { margin: 0; }
.content { font-size: 14px; margin-top: 20px; }
.signature { margin-top: 50px; text-align: right; }
table { font-size: 14px; }
</style></head><body>
<div class="header">
  <h2>KEMENTERIAN AGAMA REPUBLIK INDONESIA</h2>
  <h2>UNIVERSITAS ISLAM NEGERI SUMATERA UTARA</h2>
  <h3>FAKULTAS SAINS DAN TEKNOLOGI — LABORATORIUM TERPADU</h3>
  <p>Jl. IAIN No. 1 Medan, Sumatera Utara</p>
  <hr>
  <h3><u>SURAT BEBAS PRAKTIKUM</u></h3>
  <p>Nomor: LAB/FST/'.date('Y').'/'.str_pad($pengajuan['id'], 3, '0', STR_PAD_LEFT).'</p>
</div>

<div class="content">
  <p>Yang bertanda tangan di bawah ini menerangkan bahwa:</p>
  <table style="margin-left: 20px;">
    <tr><td>Nama Mahasiswa</td><td>:</td><td>'.htmlspecialchars($pengajuan['nama_mahasiswa']).'</td></tr>
    <tr><td>Email</td><td>:</td><td>'.htmlspecialchars($pengajuan['email']).'</td></tr>
    <tr><td>ID Mahasiswa</td><td>:</td><td>'.htmlspecialchars($pengajuan['mahasiswa_id']).'</td></tr>
    <tr><td>Tanggal Pengajuan</td><td>:</td><td>'.htmlspecialchars($pengajuan['tanggal_pengajuan']).'</td></tr>
  </table>
  <p>Telah menyelesaikan seluruh kewajiban praktikum di Laboratorium Terpadu Fakultas Sains dan Teknologi.</p>
  <p>Dengan demikian, yang bersangkutan dinyatakan <strong>BEBAS PRAKTIKUM</strong>.</p>
  <p>Surat ini diterbitkan setelah disetujui oleh Laboran dan diverifikasi oleh Kepala Laboratorium.</p>
</div>

<div class="signature">
  <p>Medan, '.$today.'</p>
  <p><strong>Kepala Laboratorium Terpadu</strong></p>
  <br><br><br>
  <p><u>'.htmlspecialchars($pengajuan['nama_kalab'] ?? 'Kepala Laboratorium').'</u></p>
</div>

<div class="signature" style="margin-top:80px; text-align:left;">
  <p><strong>Disetujui oleh:</strong></p>
  <p><u>'.htmlspecialchars($pengajuan['nama_laboran'] ?? 'Laboran').'</u></p>
  <p>Laboran Laboratorium Terpadu</p>
</div>
</body></html>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("Surat_Bebas_Praktikum_".$pengajuan['nama_mahasiswa'].".pdf", ["Attachment" => false]);
exit;
