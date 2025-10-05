<?php require_once __DIR__ . '/../include/header.php'; ?>
<div class="relative w-full flex items-center justify-center font-sans overflow-hidden min-h-[80vh]">

  <div class="relative w-full max-w-sm p-6 space-y-6 bg-white rounded-lg border border-zinc-200 shadow-lg">

    <!-- Icon -->
    <div class="text-center space-y-3">
      <div class="inline-flex p-2 bg-zinc-100 rounded-md border border-zinc-200">
        <!-- User Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-zinc-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
          <circle cx="12" cy="7" r="4" />
        </svg>
      </div>
      <div>
        <h1 class="text-2xl font-semibold tracking-tight text-zinc-900">Welcome back</h1>
        <p class="text-sm text-zinc-600 mt-1">Enter your credentials to sign in</p>
      </div>
    </div>

    <!-- Form -->
    <form id="loginForm" class="space-y-4">
      <div class="space-y-2">
        <label for="email" class="text-sm font-medium text-zinc-900">Email</label>
        <input type="email" id="email" name="email" placeholder="name@example.com"
          class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950" required />
      </div>

      <div class="space-y-2">
        <label for="password" class="text-sm font-medium text-zinc-900">Password</label>
        <div class="relative">
          <input type="password" id="password" name="password" placeholder="Enter your password"
            class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 pr-10 text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950" required />
          <button type="button" id="togglePassword"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-zinc-700">
            <!-- Eye Icon (default) -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
              stroke="currentColor" stroke-width="2">
              <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
              <circle cx="12" cy="12" r="3" />
            </svg>
          </button>
        </div>
      </div>

      <button type="submit"
        class="inline-flex items-center justify-center rounded-md text-sm font-medium bg-zinc-900 text-white shadow hover:bg-zinc-800 h-10 px-4 w-full">
        Sign In
      </button>
    </form>

    <div id="loginResult" class="mt-2 text-sm text-center"></div>

    <!-- Links -->
    <div class="text-center space-y-2">
      <p class="text-sm text-zinc-600">
        Don’t have an account?
        <a href="<?= ROOT_URL ?>auth/register" class="font-medium text-zinc-900 underline underline-offset-4 hover:text-zinc-700">
          Sign up
        </a>
      </p>
      <a href="#" class="text-sm font-medium text-zinc-900 underline underline-offset-4 hover:text-zinc-700">
        Forgot your password?
      </a>
    </div>
  </div>
</div>

<script>
document.getElementById("loginForm").addEventListener("submit", async (e) => {
  e.preventDefault();
  const email = e.target.email.value;
  const password = e.target.password.value;

  const res = await fetch("<?= ROOT_URL ?>auth/login_logic", {
    method: "POST",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify({ email, password })
  });

  const data = await res.json();
  const box = document.getElementById("loginResult");

  box.textContent = data.message;
  box.className = "mt-2 text-sm text-center " + (data.status === 200 ? "text-green-600" : "text-red-600");

  if (data.status === 200) {
    // Arahkan sesuai role
    const role = data.data.role;
    if (role === "kalab") {
      window.location.href = "<?= ROOT_URL ?>kalab";
    } else if (role === "laboran") {
      window.location.href = "<?= ROOT_URL ?>laboran";
    } else {
      window.location.href = "<?= ROOT_URL ?>mahasiswa";
    }
  }
});
</script>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
