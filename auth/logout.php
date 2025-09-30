<?php require_once __DIR__ . '/../include/header.php'; ?>
<section class="max-w-md mx-auto">
  <div class="bg-white p-6 rounded-lg shadow text-center">
    <h1 class="text-xl font-bold mb-2">Logout</h1>
    <p class="text-sm text-gray-600">Yakin ingin keluar dari sesi?</p>
    <button id="btnLogout" class="mt-4 inline-flex items-center px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
      Logout
    </button>
    <div id="logoutResult" class="mt-3 text-sm"></div>
  </div>
</section>

<script>
document.getElementById('btnLogout').addEventListener('click', async () => {
  const res = await fetch('<?= ROOT_URL ?>auth/logout_logic', { method: 'POST' });
  const json = await res.json();
  const box = document.getElementById('logoutResult');
  box.textContent = json.message;
  box.className = 'mt-3 text-sm ' + (json.status === 200 ? 'text-green-600' : 'text-red-600');
  if (json.status === 200) {
    window.location.href = '<?= ROOT_URL ?>auth/login';
  }
});
</script>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
