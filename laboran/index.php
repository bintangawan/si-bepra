<?php
require_once __DIR__ . '/../include/header.php';
require_once BASE_PATH . 'helpers/auth.php';

if (!isLoggedIn() || !hasRole('laboran')) {
  header("Location: " . ROOT_URL . "auth/login");
  exit;
}
?>

<div class="space-y-6">
  <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg shadow">
    <h1 class="text-2xl font-bold mb-2">Dashboard Laboran</h1>
    <p class="text-sm text-gray-600 dark:text-gray-400">
      Selamat datang, <span class="font-semibold"><?= htmlspecialchars(currentUser()['nama']) ?></span>.
    </p>
  </div>

  <div class="grid md:grid-cols-2 gap-6">
    <!-- Pengajuan Surat -->
    <a href="<?= ROOT_URL ?>laboran/pengajuan" class="block bg-white dark:bg-zinc-900 p-6 rounded-lg shadow hover:shadow-md transition">
      <h2 class="text-lg font-semibold mb-2">📑 Pengajuan Surat</h2>
      <p class="text-sm text-gray-600 dark:text-gray-400">Lihat dan verifikasi pengajuan surat bebas praktikum mahasiswa.</p>
    </a>
  </div>
</div>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
