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
        <h1 class="text-2xl font-semibold tracking-tight text-zinc-900">Create an account</h1>
        <p class="text-sm text-zinc-600 mt-1">Fill the form to get started</p>
      </div>
    </div>

    <!-- Form -->
    <form id="registerForm" class="space-y-4">
      <div class="space-y-2">
        <label for="nama" class="text-sm font-medium text-zinc-900">Full Name</label>
        <input type="text" id="nama" name="nama" placeholder="Your full name"
          class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950"
          required />
      </div>

      <div class="space-y-2">
        <label for="email" class="text-sm font-medium text-zinc-900">Email</label>
        <input type="email" id="email" name="email" placeholder="name@example.com"
          class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950"
          required />
      </div>

      <div class="space-y-2">
        <label for="password" class="text-sm font-medium text-zinc-900">Password</label>
        <div class="relative">
          <input type="password" id="password" name="password" placeholder="Enter a password"
            class="flex h-10 w-full rounded-md border border-zinc-200 bg-white px-3 py-2 pr-10 text-sm shadow-sm placeholder:text-zinc-400 focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-zinc-950"
            required minlength="6" />
          <button type="button" id="togglePassword"
            class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-zinc-700">
            <!-- Eye icon default -->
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
        Sign Up
      </button>
    </form>

    <div id="registerResult" class="mt-2 text-sm text-center"></div>

    <!-- Links -->
    <div class="text-center space-y-2">
      <p class="text-sm text-zinc-600">
        Already have an account?
        <a href="<?= ROOT_URL ?>auth/login" class="font-medium text-zinc-900 underline underline-offset-4 hover:text-zinc-700">
          Sign in
        </a>
      </p>
    </div>
  </div>
</div>

<script>
  // Toggle password visibility
  const togglePassword = document.getElementById("togglePassword");
  const passwordInput = document.getElementById("password");
  togglePassword.addEventListener("click", () => {
    const isText = passwordInput.type === "text";
    passwordInput.type = isText ? "password" : "text";
    togglePassword.innerHTML = isText
      ? `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
          stroke="currentColor" stroke-width="2">
          <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
          <circle cx="12" cy="12" r="3" />
        </svg>`
      : `<svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
          stroke="currentColor" stroke-width="2">
          <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24" />
          <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68" />
          <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61" />
          <line x1="2" x2="22" y1="2" y2="22" />
        </svg>`;
  });

  // Submit register form
  document.getElementById("registerForm").addEventListener("submit", async (e) => {
    e.preventDefault();
    const nama = e.target.nama.value;
    const email = e.target.email.value;
    const password = e.target.password.value;

    const res = await fetch("<?= ROOT_URL ?>auth/register_logic", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ nama, email, password })
    });

    const data = await res.json();
    const box = document.getElementById("registerResult");

    box.textContent = data.message;
    box.className = "mt-2 text-sm text-center " + (data.status === 200 ? "text-green-600" : "text-red-600");

    if (data.status === 200) {
      window.location.href = "<?= ROOT_URL ?>auth/login";
    }
  });
</script>
<?php require_once __DIR__ . '/../include/footer.php'; ?>
