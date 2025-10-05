<?php
require_once __DIR__ . '/../include/header.php';
require_once BASE_PATH . 'helpers/auth.php';

if (!isLoggedIn() || !hasRole('mahasiswa')) {
  header("Location: " . ROOT_URL . "auth/login");
  exit;
}

$currentUser = currentUser();
?>

<div class="container mx-auto px-4 py-8 space-y-8">
  <!-- Header -->
  <div class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white p-6 rounded-xl shadow-md flex justify-between items-center">
    <div>
      <h1 class="text-2xl font-bold flex items-center gap-2">
        <i class="fas fa-user-graduate text-white"></i>
        Dashboard Mahasiswa
      </h1>
      <p class="text-blue-100 text-sm">
        Selamat datang, <span class="font-semibold"><?= htmlspecialchars($currentUser['nama']) ?></span>
      </p>
    </div>
    <button onclick="loadPengajuan()" 
      class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-lg text-sm font-medium flex items-center gap-2 transition">
      <i class="fas fa-sync-alt"></i> Refresh
    </button>
  </div>

  <!-- Statistik -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="p-6 bg-gradient-to-br from-yellow-400 to-yellow-500 text-white rounded-xl shadow-md flex justify-between">
      <div>
        <p class="text-yellow-100 text-sm">Pending</p>
        <h2 id="stat-pending" class="text-3xl font-bold">0</h2>
      </div>
      <i class="fas fa-clock text-4xl opacity-80"></i>
    </div>
    <div class="p-6 bg-gradient-to-br from-green-400 to-green-500 text-white rounded-xl shadow-md flex justify-between">
      <div>
        <p class="text-green-100 text-sm">Disetujui</p>
        <h2 id="stat-disetujui" class="text-3xl font-bold">0</h2>
      </div>
      <i class="fas fa-check-circle text-4xl opacity-80"></i>
    </div>
    <div class="p-6 bg-gradient-to-br from-red-400 to-red-500 text-white rounded-xl shadow-md flex justify-between">
      <div>
        <p class="text-red-100 text-sm">Ditolak</p>
        <h2 id="stat-ditolak" class="text-3xl font-bold">0</h2>
      </div>
      <i class="fas fa-times-circle text-4xl opacity-80"></i>
    </div>
  </div>

  <!-- Form Pengajuan -->
  <div class="bg-white dark:bg-zinc-900 rounded-xl shadow-md p-6 space-y-4">
    <h2 class="text-lg font-semibold flex items-center gap-2">
      <i class="fas fa-file-upload text-blue-600"></i> Buat Pengajuan Baru
    </h2>
    <form id="pengajuanForm" enctype="multipart/form-data" class="space-y-4">
      <div>
        <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Upload Dokumen Pendukung (Opsional)</label>
        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden mt-1">
          <span class="bg-gray-100 px-3 py-2 text-gray-500">
            <i class="fas fa-paperclip"></i>
          </span>
          <input type="file" id="file" name="file" class="flex-1 p-2 text-sm focus:outline-none">
        </div>
      </div>
      <button type="submit"
        class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-medium transition">
        <i class="fas fa-paper-plane"></i> Ajukan Sekarang
      </button>
    </form>
    <div id="pengajuanResult" class="text-sm mt-2"></div>
  </div>

  <!-- Riwayat Pengajuan -->
  <div class="bg-white dark:bg-zinc-900 rounded-xl shadow-md p-6">
    <h2 class="text-lg font-semibold flex items-center gap-2 mb-4">
      <i class="fas fa-history text-indigo-600"></i> Riwayat Pengajuan
    </h2>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm divide-y divide-gray-200 dark:divide-gray-700">
        <thead class="bg-gray-50 dark:bg-zinc-800">
          <tr>
            <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Tanggal</th>
            <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Status Laboran</th>
            <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">Status Kalab</th>
            <th class="px-6 py-3 text-left font-semibold text-gray-600 uppercase">File</th>
            <th class="px-6 py-3 text-center font-semibold text-gray-600 uppercase">Aksi</th>
          </tr>
        </thead>
        <tbody id="pengajuanTable" class="divide-y divide-gray-200 dark:divide-gray-700"></tbody>
      </table>
    </div>
  </div>
</div>

<!-- Modal Detail -->
<div id="pengajuanModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
  <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg w-full max-w-lg shadow-lg">
    <div class="flex justify-between items-center border-b pb-2 mb-4">
      <h2 class="text-lg font-semibold flex items-center gap-2">
        <i class="fas fa-file-alt text-blue-600"></i> Detail Pengajuan
      </h2>
      <button id="closeModal" class="text-gray-400 hover:text-red-500 transition" title="Tutup">
        <i class="fas fa-times text-xl"></i>
      </button>
    </div>
    <div id="detailPengajuan" class="text-sm space-y-3"></div>
    <div class="mt-6 flex justify-end">
      <button onclick="closeModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2">
        <i class="fas fa-times-circle"></i> Tutup
      </button>
    </div>
  </div>
</div>

<script>
async function loadPengajuan() {
  const res = await fetch("<?= ROOT_URL ?>mahasiswa/pengajuan_list_logic.php");
  const out = await res.json();
  const tbody = document.getElementById("pengajuanTable");
  tbody.innerHTML = "";

  let pending = 0, disetujui = 0, ditolak = 0;

  if (!out.success || out.data.length === 0) {
    tbody.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-gray-500">Belum ada pengajuan.</td></tr>`;
  } else {
    out.data.forEach(p => {
      if (p.status_laboran === "pending" && p.status_kalab === "pending") pending++;
      else if (p.status_kalab === "disetujui") disetujui++;
      else if (p.status_kalab === "ditolak") ditolak++;

      const canDelete = p.status_laboran === 'pending' && p.status_kalab === 'pending';
      tbody.innerHTML += `
        <tr class="hover:bg-gray-50 transition">
          <td class="px-6 py-3">${p.tanggal_pengajuan}</td>
          <td class="px-6 py-3">${statusBadge(p.status_laboran)}</td>
          <td class="px-6 py-3">${statusBadge(p.status_kalab)}</td>
          <td class="px-6 py-3 text-center">
            ${p.file_pendukung 
              ? `<a href="<?= ROOT_URL ?>storage/uploads/${p.file_pendukung}" target="_blank" 
                  class="inline-flex items-center gap-2 text-blue-600 hover:underline">
                  <i class='fas fa-download'></i> Unduh
                </a>`
              : '<span class="text-gray-400 italic">-</span>'}
          </td>
          <td class="px-6 py-3 text-center flex justify-center gap-2">
            <button onclick="showDetail(${p.id})"
              class="px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg flex items-center gap-1 text-sm">
              <i class="fas fa-eye"></i> Detail
            </button>
            ${canDelete ? `
              <button onclick="hapusPengajuan(${p.id})"
                class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg flex items-center gap-1 text-sm">
                <i class="fas fa-trash"></i> Hapus
              </button>` : ""}
          </td>
        </tr>`;
    });
  }

  document.getElementById("stat-pending").textContent = pending;
  document.getElementById("stat-disetujui").textContent = disetujui;
  document.getElementById("stat-ditolak").textContent = ditolak;
}

function statusBadge(s) {
  if (s === 'disetujui') return `<span class="text-green-600 font-semibold"><i class="fas fa-check-circle"></i> Disetujui</span>`;
  if (s === 'ditolak') return `<span class="text-red-600 font-semibold"><i class="fas fa-times-circle"></i> Ditolak</span>`;
  return `<span class="text-yellow-600 font-semibold"><i class="fas fa-clock"></i> Pending</span>`;
}

async function showDetail(id) {
  const res = await fetch("<?= ROOT_URL ?>mahasiswa/pengajuan_view_logic.php?id=" + id);
  const out = await res.json();
  if (!out.success) return alert(out.message);
  const p = out.data;
  document.getElementById("detailPengajuan").innerHTML = `
    <p><b>Tanggal Pengajuan:</b> ${p.tanggal_pengajuan}</p>
    <p><b>Status Laboran:</b> ${statusBadge(p.status_laboran)}</p>
    <p><b>Status Kalab:</b> ${statusBadge(p.status_kalab)}</p>
    <p><b>Catatan:</b> ${p.catatan ?? '-'}</p>
    ${p.file_pendukung ? `<p><b>File Pendukung:</b> <a href="<?= ROOT_URL ?>storage/uploads/${p.file_pendukung}" target="_blank" class="text-blue-600 hover:underline">Download File</a></p>` : ""}
  `;
  document.getElementById("pengajuanModal").classList.remove("hidden");
}

function closeModal() {
  document.getElementById("pengajuanModal").classList.add("hidden");
}

async function hapusPengajuan(id) {
  if (!confirm("Yakin ingin menghapus pengajuan ini?")) return;
  const res = await fetch("<?= ROOT_URL ?>mahasiswa/pengajuan_delete_logic.php", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id })
  });
  const out = await res.json();
  alert(out.message);
  if (out.success) loadPengajuan();
}

document.getElementById("pengajuanForm").onsubmit = async e => {
  e.preventDefault();
  const formData = new FormData(e.target);
  const res = await fetch("<?= ROOT_URL ?>mahasiswa/pengajuan_add_logic.php", { method: "POST", body: formData });
  const out = await res.json();
  const box = document.getElementById("pengajuanResult");
  box.textContent = out.message;
  box.className = "mt-2 text-sm " + (out.success ? "text-green-600" : "text-red-600");
  if (out.success) e.target.reset(), loadPengajuan();
};

loadPengajuan();
</script>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
