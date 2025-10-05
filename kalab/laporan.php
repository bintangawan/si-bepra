<?php
require_once __DIR__ . '/../include/header.php';
require_once BASE_PATH . 'helpers/auth.php';

if (!isLoggedIn() || !hasRole('kalab')) {
  header("Location: " . ROOT_URL . "auth/login");
  exit;
}
$currentUser = currentUser();
?>

<div class="container mx-auto px-4 py-8">
  <!-- Header -->
  <div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">
      <i class="fas fa-file-alt text-blue-600 mr-3"></i>Laporan Pengajuan Mahasiswa
    </h1>
    <p class="text-gray-600">Kelola dan review semua pengajuan mahasiswa</p>
  </div>

  <!-- Stats -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-xl shadow-lg p-6 text-white">
      <div class="flex justify-between items-center">
        <div>
          <p class="text-yellow-100 text-sm font-medium mb-1">Pending</p>
          <p class="text-3xl font-bold" id="stat-pending">0</p>
        </div>
        <div class="bg-yellow-600 bg-opacity-30 rounded-full p-4">
          <i class="fas fa-clock text-3xl"></i>
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-green-400 to-green-500 rounded-xl shadow-lg p-6 text-white">
      <div class="flex justify-between items-center">
        <div>
          <p class="text-green-100 text-sm font-medium mb-1">Disetujui</p>
          <p class="text-3xl font-bold" id="stat-disetujui">0</p>
        </div>
        <div class="bg-green-600 bg-opacity-30 rounded-full p-4">
          <i class="fas fa-check-circle text-3xl"></i>
        </div>
      </div>
    </div>
    <div class="bg-gradient-to-br from-red-400 to-red-500 rounded-xl shadow-lg p-6 text-white">
      <div class="flex justify-between items-center">
        <div>
          <p class="text-red-100 text-sm font-medium mb-1">Ditolak</p>
          <p class="text-3xl font-bold" id="stat-ditolak">0</p>
        </div>
        <div class="bg-red-600 bg-opacity-30 rounded-full p-4">
          <i class="fas fa-times-circle text-3xl"></i>
        </div>
      </div>
    </div>
  </div>

  <!-- Search -->
  <div class="bg-white rounded-xl shadow-md p-6 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
      <div class="flex-1 relative">
        <input id="search-input" type="text" placeholder="Cari nama mahasiswa atau tanggal..."
          class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
        <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
      </div>
      <button onclick="loadData()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition">
        <i class="fas fa-sync-alt mr-2"></i>Refresh
      </button>
    </div>
  </div>

  <!-- Table -->
  <div class="bg-white rounded-xl shadow-md overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full">
        <thead class="bg-gray-100 border-b border-gray-200">
          <tr>
            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">No</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Mahasiswa</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Tanggal</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Status Laboran</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">Status Kalab</th>
            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase">File</th>
            <th class="px-6 py-4 text-center text-xs font-semibold text-gray-700 uppercase">Aksi</th>
          </tr>
        </thead>
        <tbody id="table-body" class="divide-y divide-gray-200"></tbody>
      </table>
    </div>

    <div id="loading-state" class="text-center py-12">
      <i class="fas fa-spinner fa-spin text-4xl text-blue-600 mb-4"></i>
      <p class="text-gray-600">Memuat data...</p>
    </div>
    <div id="empty-state" class="text-center py-12 hidden">
      <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
      <p class="text-gray-600 text-lg">Tidak ada data pengajuan</p>
    </div>

    <!-- Pagination -->
    <div id="pagination" class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex items-center justify-between">
      <div class="text-sm text-gray-600">
        Menampilkan <span id="showing-info" class="font-medium">0</span> dari <span id="total-info" class="font-medium">0</span> data
      </div>
      <div class="flex gap-2" id="pagination-buttons"></div>
    </div>
  </div>
</div>

<!-- Modal Detail -->
<div id="detail-modal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
  <div class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4 flex justify-between items-center">
      <h3 class="text-xl font-bold text-white flex items-center">
        <i class="fas fa-info-circle mr-2"></i>Detail Pengajuan
      </h3>
      <!-- <button onclick="closeModal()" class="bg-red-500 hover:bg-red-600 text-white w-8 h-8 rounded-full flex items-center justify-center" title="Tutup">
        <i class="fas fa-times"></i>
      </button> -->
    </div>
    <div id="modal-content" class="p-6"></div>
  </div>
</div>

<script>
let currentPage = 1;
let currentSearch = '';

async function loadData(page = 1, search = '') {
  currentPage = page;
  currentSearch = search;
  const params = new URLSearchParams({ page, per_page: 10, q: search });
  const res = await fetch(`laporan_logic.php?${params}`);
  const out = await res.json();
  if (out.success) {
    updateStats(out.data.stats);
    updateTable(out.data.data, out.data.pagination);
    updatePagination(out.data.pagination);
  }
}

function updateStats(s) {
  document.getElementById('stat-pending').textContent = s.pending;
  document.getElementById('stat-disetujui').textContent = s.disetujui;
  document.getElementById('stat-ditolak').textContent = s.ditolak;
}

function updateTable(data, pag) {
  const tbody = document.getElementById('table-body');
  const loading = document.getElementById('loading-state');
  const empty = document.getElementById('empty-state');
  loading.classList.add('hidden');
  if (data.length === 0) {
    tbody.innerHTML = '';
    empty.classList.remove('hidden');
    return;
  }
  empty.classList.add('hidden');
  const start = (pag.page - 1) * pag.perPage;
  tbody.innerHTML = data.map((r, i) => {
    const canPrint = r.status_kalab === 'disetujui' && r.status_laboran === 'disetujui';
    return `
      <tr class="hover:bg-gray-50 transition">
        <td class="px-6 py-4 text-sm">${start + i + 1}</td>
        <td class="px-6 py-4 text-sm font-medium">${escapeHtml(r.nama_mahasiswa)}</td>
        <td class="px-6 py-4 text-sm">${formatDate(r.tanggal_pengajuan)}</td>
        <td class="px-6 py-4 text-sm">${getStatusBadge(r.status_laboran)}</td>
        <td class="px-6 py-4 text-sm">${getStatusBadge(r.status_kalab)}</td>
        <td class="px-6 py-4 text-center">
          ${r.file_pendukung 
            ? `<a href="../storage/uploads/${r.file_pendukung}" target="_blank" class="inline-flex items-center gap-2 px-3 py-1 text-xs font-medium text-white bg-blue-600 rounded hover:bg-blue-700 transition">
                 <i class='fas fa-download'></i> Download
               </a>`
            : `<span class="text-gray-400 italic">Tidak ada file</span>`}
        </td>
        <td class="px-6 py-4 text-center space-x-1">
          <button onclick="showDetail(${r.pengajuan_id})" class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded">
            <i class="fas fa-eye"></i> Detail
          </button>
          ${canPrint
            ? `<a href="<?= ROOT_URL ?>helpers/cetak_surat_logic.php?pengajuan_id=${r.pengajuan_id}" target="_blank"
                class="px-3 py-1 bg-green-600 hover:bg-green-500 text-white rounded">
                <i class="fas fa-print"></i> Cetak
              </a>`
            : `<button disabled class="px-3 py-1 bg-gray-200 text-gray-400 rounded cursor-not-allowed">
                <i class="fas fa-print"></i> Cetak
              </button>`}
        </td>
      </tr>`;
  }).join('');

  // ✅ perbaikan hitungan tampil data
  const startIdx = (pag.page - 1) * pag.perPage + 1;
  const endIdx = startIdx + data.length - 1;
  document.getElementById('showing-info').textContent = `${startIdx} - ${endIdx}`;
  document.getElementById('total-info').textContent = pag.total;
}


async function showDetail(id) {
  const res = await fetch(`laporan_logic.php?page=${currentPage}&per_page=10&q=${currentSearch}`);
  const out = await res.json();
  if (!out.success) return;
  const r = out.data.data.find(d => d.pengajuan_id === id);
  if (!r) return;
  document.getElementById('modal-content').innerHTML = `
    <div class="space-y-4">
      <div class="flex justify-end">
        <button onclick="closeModal()" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-full text-sm font-medium">
          <i class="fas fa-times"></i> Tutup
        </button>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div><p class="text-sm text-gray-600">Mahasiswa</p><p class="font-semibold">${escapeHtml(r.nama_mahasiswa)}</p></div>
        <div><p class="text-sm text-gray-600">Tanggal</p><p class="font-semibold">${formatDate(r.tanggal_pengajuan)}</p></div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div><p class="text-sm text-gray-600">Status Laboran</p>${getStatusBadge(r.status_laboran)}</div>
        <div><p class="text-sm text-gray-600">Status Kalab</p>${getStatusBadge(r.status_kalab)}</div>
      </div>
      ${r.catatan ? `<div><p class="text-sm text-gray-600">Catatan</p><p class="bg-gray-50 p-3 rounded">${escapeHtml(r.catatan)}</p></div>` : ''}
      ${r.file_pendukung ? `<div><p class="text-sm text-gray-600 mb-1">File Pendukung</p>
        <a href="../storage/uploads/${r.file_pendukung}" target="_blank" class="text-blue-600 hover:underline">Download File</a></div>` : ''}
    </div>`;
  document.getElementById('detail-modal').classList.remove('hidden');
}

function closeModal() { document.getElementById('detail-modal').classList.add('hidden'); }

function getStatusBadge(s) {
  const b = {
    pending: '<span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800"><i class="fas fa-clock mr-1"></i>Pending</span>',
    disetujui: '<span class="px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800"><i class="fas fa-check-circle mr-1"></i>Disetujui</span>',
    ditolak: '<span class="px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800"><i class="fas fa-times-circle mr-1"></i>Ditolak</span>'
  };
  return b[s] || s;
}

function formatDate(d) {
  const date = new Date(d);
  return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
}

function escapeHtml(t) { const div = document.createElement('div'); div.textContent = t; return div.innerHTML; }

let searchTimeout;
document.getElementById('search-input').addEventListener('input', e => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => loadData(1, e.target.value), 400);
});

loadData();
</script>
</body>
</html>
