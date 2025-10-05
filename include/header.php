<?php
require_once __DIR__ . '/../config/constants.php';
require_once BASE_PATH . 'helpers/auth.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>SIBEPRA</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-900 dark:bg-black dark:text-white">

<header class="bg-white/80 dark:bg-black/80 backdrop-blur-sm sticky top-0 z-50 w-full border-b border-gray-200 dark:border-gray-700">
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">

      <!-- Logo -->
      <div class="flex-shrink-0">
        <a href="<?= ROOT_URL ?>" class="flex items-center gap-2">
          <img src="<?= ROOT_URL ?>assets/images/logouinsu.png" alt="SIBEPRA" class="h-10 w-auto">
        </a>
      </div>

      <!-- Desktop Nav -->
      <nav class="hidden md:flex items-center gap-6">
        <?php if (!isLoggedIn()): ?>
          <a href="<?= ROOT_URL ?>" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">Home</a>
          <a href="<?= ROOT_URL ?>about" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">About</a>
          <a href="<?= ROOT_URL ?>contact" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">Contact</a>
        <?php else: ?>
          <?php
            $role = currentUser()['role'];
            if ($role === 'kalab'): ?>
              <a href="<?= ROOT_URL ?>kalab" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">Dashboard</a>
              <a href="<?= ROOT_URL ?>kalab/users" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">Users</a>
              <a href="<?= ROOT_URL ?>kalab/laporan" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">Laporan</a>
            <?php elseif ($role === 'laboran' || $role === 'laboran'): ?>
              <a href="<?= ROOT_URL ?>laboran" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">Dashboard</a>
              <a href="<?= ROOT_URL ?>laboran/pengajuan" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">Verifikasi</a>
            <?php elseif ($role === 'mahasiswa'): ?>
              <a href="<?= ROOT_URL ?>mahasiswa" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition">Dashboard</a>
            <?php endif; ?>
        <?php endif; ?>
      </nav>

      <!-- Right Section -->
      <div class="flex items-center gap-4">
        <?php if (!isLoggedIn()): ?>
          <a href="<?= ROOT_URL ?>auth/login" class="hidden sm:inline-flex items-center justify-center rounded-md text-sm font-medium h-9 px-4 bg-gray-900 text-white hover:bg-gray-800 dark:bg-white dark:text-gray-900 dark:hover:bg-gray-100 transition">
            Login
          </a>
          <a href="<?= ROOT_URL ?>auth/register" class="hidden sm:inline-flex items-center justify-center rounded-md text-sm font-medium h-9 px-4 bg-blue-600 text-white hover:bg-blue-500 transition">
            Register
          </a>
        <?php else: ?>
          <span class="text-sm hidden sm:inline">Hi, <strong><?= htmlspecialchars(currentUser()['nama']) ?></strong></span>
          <a href="<?= ROOT_URL ?>auth/logout" class="inline-flex items-center justify-center rounded-md text-sm font-medium h-9 px-4 bg-red-600 text-white hover:bg-red-500 transition">
            Logout
          </a>
        <?php endif; ?>

        <!-- Mobile Menu Toggle -->
        <button id="menuToggle" class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-800 transition">
          <svg id="menuIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <line x1="4" y1="6" x2="20" y2="6" />
            <line x1="4" y1="12" x2="20" y2="12" />
            <line x1="4" y1="18" x2="20" y2="18" />
          </svg>
          <svg id="closeIcon" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>
  </div>

  <!-- Mobile Nav -->
  <div id="mobileMenu" class="hidden md:hidden border-t border-gray-200 dark:border-gray-700">
    <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
      <?php if (!isLoggedIn()): ?>
        <a href="<?= ROOT_URL ?>" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">Home</a>
        <a href="<?= ROOT_URL ?>about" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">About</a>
        <a href="<?= ROOT_URL ?>contact" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">Contact</a>
      <?php else: ?>
        <?php if ($role === 'kalab'): ?>
          <a href="<?= ROOT_URL ?>kalab" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">Dashboard</a>
          <a href="<?= ROOT_URL ?>kalab/users" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">Users</a>
          <a href="<?= ROOT_URL ?>kalab/laporan" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">Laporan</a>
        <?php elseif ($role === 'laboran' || $role === 'laboran'): ?>
          <a href="<?= ROOT_URL ?>laboran" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">Dashboard</a>
          <a href="<?= ROOT_URL ?>laboran/pengajuan" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">Verifikasi</a>
        <?php elseif ($role === 'mahasiswa'): ?>
          <a href="<?= ROOT_URL ?>mahasiswa" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">Dashboard</a>
          <a href="<?= ROOT_URL ?>mahasiswa/pengajuan" class="block px-3 py-2 rounded-md text-base font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800">Pengajuan</a>
        <?php endif; ?>
      <?php endif; ?>

      <?php if (!isLoggedIn()): ?>
        <a href="<?= ROOT_URL ?>auth/login" class="block mt-2 text-center rounded-md text-sm font-medium h-9 px-4 py-2 bg-gray-900 text-white hover:bg-gray-800">Login</a>
        <a href="<?= ROOT_URL ?>auth/register" class="block mt-2 text-center rounded-md text-sm font-medium h-9 px-4 py-2 bg-blue-600 text-white hover:bg-blue-500">Register</a>
      <?php else: ?>
        <a href="<?= ROOT_URL ?>auth/logout" class="block mt-2 text-center rounded-md text-sm font-medium h-9 px-4 py-2 bg-red-600 text-white hover:bg-red-500">Logout</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="max-w-6xl mx-auto px-4 py-6">

<script>
  const menuToggle = document.getElementById('menuToggle');
  const menuIcon = document.getElementById('menuIcon');
  const closeIcon = document.getElementById('closeIcon');
  const mobileMenu = document.getElementById('mobileMenu');
  if (menuToggle) {
    menuToggle.addEventListener('click', () => {
      mobileMenu.classList.toggle('hidden');
      menuIcon.classList.toggle('hidden');
      closeIcon.classList.toggle('hidden');
    });
  }
</script>
