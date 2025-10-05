<?php
require_once __DIR__ . '/../include/header.php';
require_once BASE_PATH . 'helpers/auth.php';

if (!isLoggedIn() || !hasRole('laboran')) {
  header("Location: " . ROOT_URL . "auth/login");
  exit;
}
?>

<div class="space-y-6">
  <div class="flex justify-between items-center">
    <h1 class="text-2xl font-bold">Verifikasi Pengajuan Surat Bebas Praktikum</h1>
    <button onclick="loadPengajuan()" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-500 transition">
      🔄 Refresh
    </button>
  </div>

  <div class="overflow-x-auto bg-white dark:bg-zinc-900 shadow rounded-lg">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
      <thead class="bg-gray-50 dark:bg-zinc-800">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Mahasiswa</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Tanggal</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status Laboran</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Status Kalab</th>
          <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
          <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Cetak</th>
        </tr>
      </thead>
      <tbody id="pengajuanTable" class="divide-y divide-gray-200 dark:divide-gray-700"></tbody>
    </table>
  </div>
</div>

<!-- Modal Detail -->
<div id="pengajuanModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
  <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg w-full max-w-md shadow space-y-4">
    <h2 class="text-lg font-semibold">Detail Pengajuan</h2>
    <div id="detailPengajuan" class="text-sm space-y-2"></div>
    <textarea id="catatan" class="w-full border rounded p-2" placeholder="Tambahkan catatan (opsional)"></textarea>
    <div class="flex justify-end gap-2">
      <button id="closeModal" class="px-4 py-2 rounded bg-gray-200 dark:bg-zinc-800">Tutup</button>
      <button id="approveBtn" class="px-4 py-2 rounded bg-green-600 text-white">Setujui</button>
      <button id="rejectBtn" class="px-4 py-2 rounded bg-red-600 text-white">Tolak</button>
    </div>
  </div>
</div>

<script>
let pengajuanData = [];
let currentPengajuanId = null;

async function safeJson(res) {
  const text = await res.text();
  try { return JSON.parse(text); }
  catch (e) {
    console.error("Non-JSON response:", text);
    alert("Gagal memuat data. Cek console (F12) untuk detail error backend.");
    return null;
  }
}

function badge(status) {
  if (status === "disetujui") return 'bg-green-100 text-green-700';
  if (status === "ditolak")   return 'bg-red-100 text-red-700';
  if (status === "pending")   return 'bg-yellow-100 text-yellow-700';
  return 'bg-gray-100 text-gray-700';
}

async function loadPengajuan() {
  const res = await fetch("<?= ROOT_URL ?>laboran/pengajuan_list_logic.php", { credentials: "same-origin" });
  const out = await safeJson(res);
  if (!out) return;
  if (out.status !== 200) { alert(out.message || "Gagal memuat data"); return; }

  pengajuanData = out.data || [];
  const tbody = document.getElementById("pengajuanTable");
  tbody.innerHTML = "";

  if (pengajuanData.length === 0) {
    tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-sm text-gray-500">Belum ada pengajuan.</td></tr>`;
    return;
  }

  pengajuanData.forEach(p => {
    const canPrint = p.status_kalab === "disetujui"; // ✅ hanya bisa cetak jika sudah ACC Kalab
    tbody.innerHTML += `
      <tr class="hover:bg-gray-50 dark:hover:bg-zinc-800 transition">
        <td class="px-6 py-4">${p.nama_mahasiswa}</td>
        <td class="px-6 py-4">${p.tanggal_pengajuan}</td>
        <td class="px-6 py-4">
          <span class="px-2 py-1 text-xs rounded ${badge(p.status_laboran)}">${p.status_laboran}</span>
        </td>
        <td class="px-6 py-4">
          <span class="px-2 py-1 text-xs rounded ${badge(p.status_kalab)}">${p.status_kalab}</span>
        </td>
        <td class="px-6 py-4 text-right">
          <button onclick="showDetail(${p.pengajuan_id})" class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-500">Detail</button>
        </td>
        <td class="px-6 py-4 text-right">
          ${
            canPrint
            ? `<a href="<?= ROOT_URL ?>helpers/cetak_surat_logic.php?pengajuan_id=${p.pengajuan_id}" target="_blank" class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-500">Cetak</a>`
            : `<button type="button" disabled title="Belum ACC Kalab" class="px-3 py-1 rounded bg-gray-200 dark:bg-zinc-800 text-gray-400 cursor-not-allowed">Cetak</button>`
          }
        </td>
      </tr>
    `;
  });
}

function showDetail(id) {
  currentPengajuanId = id;
  const p = pengajuanData.find(x => +x.pengajuan_id === +id);
  if (!p) { alert("Data tidak ditemukan."); return; }
  document.getElementById("detailPengajuan").innerHTML = `
    <p><b>Mahasiswa:</b> ${p.nama_mahasiswa}</p>
    <p><b>Tanggal:</b> ${p.tanggal_pengajuan}</p>
    <p><b>Status Laboran:</b> ${p.status_laboran}</p>
    <p><b>Status Kalab:</b> ${p.status_kalab}</p>
    ${p.file_pendukung ? `<p><b>File:</b> <a href="<?= ROOT_URL ?>storage/uploads/${p.file_pendukung}" target="_blank" class="text-blue-600 underline">Lihat File</a></p>` : ""}
  `;
  document.getElementById("pengajuanModal").classList.remove("hidden");
}

document.getElementById("closeModal").onclick = () => {
  document.getElementById("pengajuanModal").classList.add("hidden");
};

document.getElementById("approveBtn").onclick = async () => {
  const catatan = document.getElementById("catatan").value;
  const res = await fetch("<?= ROOT_URL ?>laboran/pengajuan_approve_logic.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    credentials: "same-origin",
    body: JSON.stringify({ id: currentPengajuanId, catatan })
  });
  const out = await safeJson(res);
  if (!out) return;
  alert(out.message || "Selesai");
  document.getElementById("pengajuanModal").classList.add("hidden");
  loadPengajuan();
};

document.getElementById("rejectBtn").onclick = async () => {
  const catatan = document.getElementById("catatan").value;
  const res = await fetch("<?= ROOT_URL ?>laboran/pengajuan_reject_logic.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    credentials: "same-origin",
    body: JSON.stringify({ id: currentPengajuanId, catatan })
  });
  const out = await safeJson(res);
  if (!out) return;
  alert(out.message || "Selesai");
  document.getElementById("pengajuanModal").classList.add("hidden");
  loadPengajuan();
};

loadPengajuan();
</script>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
