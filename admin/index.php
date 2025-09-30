<?php
require_once __DIR__ . '/../include/header.php';
require_once BASE_PATH . 'helpers/auth.php';

if (!isLoggedIn() || !hasRole('admin')) {
  header("Location: " . ROOT_URL . "auth/login");
  exit;
}
?>

<div class="space-y-6">
  <!-- Header Dashboard -->
  <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-2">Admin Dashboard</h1>
    <p class="text-sm text-gray-600 dark:text-gray-400">
      Selamat datang, <span class="font-semibold"><?= htmlspecialchars(currentUser()['nama']) ?></span>.
    </p>
  </div>

  <!-- Menu Cards -->
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    <!-- Manajemen User -->
    <a href="<?= ROOT_URL ?>admin/users" class="block bg-white dark:bg-zinc-900 p-6 rounded-lg shadow hover:shadow-md transition">
      <h2 class="text-lg font-semibold mb-2">👥 Manajemen User</h2>
      <p class="text-sm text-gray-600 dark:text-gray-400">Tambah, ubah, atau hapus akun mahasiswa, dosen, dan admin.</p>
    </a>

    <!-- Laporan -->
    <a href="<?= ROOT_URL ?>admin/laporan" class="block bg-white dark:bg-zinc-900 p-6 rounded-lg shadow hover:shadow-md transition">
      <h2 class="text-lg font-semibold mb-2">📊 Laporan</h2>
      <p class="text-sm text-gray-600 dark:text-gray-400">Lihat statistik pengajuan surat bebas praktikum.</p>
    </a>

  </div>
</div>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
