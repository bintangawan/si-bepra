<?php
require_once __DIR__ . '/../include/header.php';
require_once BASE_PATH . 'helpers/auth.php';

if (!isLoggedIn() || !hasRole('kalab')) {
  header("Location: " . ROOT_URL . "auth/login");
  exit;
}
?>

<div class="space-y-6">
  <div class="flex items-center justify-between">
    <h1 class="text-xl font-semibold">Manajemen User</h1>
    <button id="addUserBtn" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-500">+ Tambah User</button>
  </div>

  <!-- Table -->
  <div class="overflow-x-auto bg-white dark:bg-zinc-900 shadow rounded-lg">
    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
      <thead class="bg-gray-50 dark:bg-zinc-800">
        <tr>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Email</th>
          <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Role</th>
          <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
        </tr>
      </thead>
      <tbody id="userTable" class="divide-y divide-gray-200 dark:divide-gray-700"></tbody>
    </table>
  </div>
</div>

<!-- Modal -->
<div id="userModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
  <div class="bg-white dark:bg-zinc-900 p-6 rounded-lg w-full max-w-md shadow">
    <h2 id="modalTitle" class="text-lg font-semibold mb-4">Tambah User</h2>
    <form id="userForm" class="space-y-4">
      <input type="hidden" id="userId" />
      <div>
        <label class="text-sm">Nama</label>
        <input type="text" id="nama" class="w-full border rounded px-3 py-2" required />
      </div>
      <div>
        <label class="text-sm">Email</label>
        <input type="email" id="email" class="w-full border rounded px-3 py-2" required />
      </div>
      <div>
        <label class="text-sm">Password</label>
        <input type="password" id="password" class="w-full border rounded px-3 py-2" />
        <p class="text-xs text-gray-500">Kosongkan jika tidak ingin mengubah password</p>
      </div>
      <div>
        <label class="text-sm">Role</label>
        <select id="role" class="w-full border rounded px-3 py-2" required>
          <option value="mahasiswa">Mahasiswa</option>
          <option value="laboran">Laboran</option>
          <option value="kalab">Kepala Laboratorium</option>
        </select>
      </div>
      <div class="flex justify-end gap-2">
        <button type="button" id="closeModal" class="px-4 py-2 rounded bg-gray-200">Batal</button>
        <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
async function loadUsers() {
  const res = await fetch("<?= ROOT_URL ?>kalab/users_list_logic");
  const data = await res.json();
  const tbody = document.getElementById("userTable");
  tbody.innerHTML = "";
  data.data.forEach(user => {
    tbody.innerHTML += `
      <tr>
        <td class="px-6 py-4">${user.nama}</td>
        <td class="px-6 py-4">${user.email}</td>
        <td class="px-6 py-4 capitalize">${user.role}</td>
        <td class="px-6 py-4 text-right space-x-2">
          <button onclick="editUser(${user.id})" class="px-3 py-1 bg-yellow-500 text-white rounded">Edit</button>
          <button onclick="deleteUser(${user.id})" class="px-3 py-1 bg-red-600 text-white rounded">Hapus</button>
        </td>
      </tr>
    `;
  });
}

document.getElementById("addUserBtn").onclick = () => {
  document.getElementById("userForm").reset();
  document.getElementById("userId").value = "";
  document.getElementById("modalTitle").textContent = "Tambah User";
  document.getElementById("userModal").classList.remove("hidden");
};

document.getElementById("closeModal").onclick = () => {
  document.getElementById("userModal").classList.add("hidden");
};

document.getElementById("userForm").onsubmit = async (e) => {
  e.preventDefault();
  const id = document.getElementById("userId").value;
  const payload = {
    id,
    nama: document.getElementById("nama").value,
    email: document.getElementById("email").value,
    password: document.getElementById("password").value,
    role: document.getElementById("role").value
  };
  const endpoint = id ? "users_edit_logic" : "users_add_logic";
  const res = await fetch(`<?= ROOT_URL ?>kalab/${endpoint}`, {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(payload)
  });
  const result = await res.json();
  alert(result.message);
  if (result.status === 200) {
    document.getElementById("userModal").classList.add("hidden");
    loadUsers();
  }
};

async function editUser(id) {
  const res = await fetch("<?= ROOT_URL ?>kalab/users_list_logic");
  const data = await res.json();
  const user = data.data.find(u => u.id == id);
  document.getElementById("userId").value = user.id;
  document.getElementById("nama").value = user.nama;
  document.getElementById("email").value = user.email;
  document.getElementById("role").value = user.role;
  document.getElementById("modalTitle").textContent = "Edit User";
  document.getElementById("userModal").classList.remove("hidden");
}

async function deleteUser(id) {
  if (!confirm("Yakin ingin menghapus user ini?")) return;
  const res = await fetch("<?= ROOT_URL ?>kalab/users_delete_logic", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ id })
  });
  const result = await res.json();
  alert(result.message);
  if (result.status === 200) loadUsers();
}

loadUsers();
</script>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
