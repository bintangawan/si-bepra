<?php
require_once __DIR__ . '/../include/header.php';
require_once BASE_PATH . 'helpers/auth.php';

if (!isLoggedIn() || !hasRole('admin')) {
  header("Location: " . ROOT_URL . "auth/login");
  exit;
}
?>

<div class="space-y-6">
  <h1 class="text-xl font-semibold">Laporan Pengajuan</h1>

  <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg shadow">
    <canvas id="chart"></canvas>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
async function loadLaporan() {
  const res = await fetch("<?= ROOT_URL ?>admin/laporan_logic");
  const data = await res.json();

  const ctx = document.getElementById("chart").getContext("2d");
  new Chart(ctx, {
    type: "pie",
    data: {
      labels: ["Pending", "Disetujui", "Ditolak"],
      datasets: [{
        label: "Jumlah Pengajuan",
        data: [data.data.pending, data.data.disetujui, data.data.ditolak],
        backgroundColor: ["#facc15", "#22c55e", "#ef4444"]
      }]
    }
  });
}
loadLaporan();
</script>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
