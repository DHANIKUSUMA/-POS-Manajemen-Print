<div class="flex min-h-screen">
  <!-- SIDEBAR -->
  <?php require_once '../app/views/templates/sidebar.php'; ?>
  <div onclick="toggleSidebar()" id="overlay" class="fixed inset-0 bg-black/30 z-30 hidden lg:hidden"></div>
  <div class="flex-1 flex flex-col min-w-0">

    <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-100">
      <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <button onclick="toggleSidebar()" class="lg:hidden text-slate-500"><i data-lucide="menu" class="w-5 h-5"></i></button>
          <h1 id="pageTitle" class="text-lg font-bold text-slate-800 tracking-tight">Profil Saya</h1>
        </div>
        <div class="flex items-center gap-3">
          <span class="hidden sm:inline text-sm text-slate-500">Halo, <span class="font-semibold text-slate-800"><?= $_SESSION['nama']; ?></span></span>
        </div>
      </div>
    </header>

    <main class="flex-1 overflow-y-auto p-6 space-y-6">
      <?php Flasher::flash(); ?>

      <div class="bg-white rounded-xl border border-slate-100 p-5">
        <h3 class="font-bold text-slate-800 text-sm mb-4">Informasi Akun</h3>
        <form action="<?= BASEURL ?>/admin/profile/update" method="post">
          <div class="space-y-4">
            <div class="grid sm:grid-cols-3 gap-4 items-center">
              <label for="nama" class="text-sm font-medium text-slate-700">Nama Lengkap</label>
              <div class="sm:col-span-2">
                <input type="text" name="nama" id="nama" value="<?= htmlspecialchars($data['user']['nama']) ?>" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm" required>
              </div>
            </div>
            <div class="grid sm:grid-cols-3 gap-4 items-center">
              <label for="email" class="text-sm font-medium text-slate-700">Alamat Email</label>
              <div class="sm:col-span-2">
                <input type="email" name="email" id="email" value="<?= htmlspecialchars($data['user']['email']) ?>" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm" required>
              </div>
            </div>
          </div>

          <hr class="my-6">

          <h3 class="font-bold text-slate-800 text-sm mb-4">Ubah Password</h3>
          <p class="text-xs text-slate-500 mb-4">Kosongkan jika Anda tidak ingin mengubah password.</p>

          <div class="space-y-4">
            <div class="grid sm:grid-cols-3 gap-4 items-center">
              <label for="password_baru" class="text-sm font-medium text-slate-700">Password Baru</label>
              <div class="sm:col-span-2">
                <input type="password" name="password_baru" id="password_baru" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
              </div>
            </div>
            <div class="grid sm:grid-cols-3 gap-4 items-center">
              <label for="konfirmasi_password" class="text-sm font-medium text-slate-700">Konfirmasi Password</label>
              <div class="sm:col-span-2">
                <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
              </div>
            </div>
          </div>

          <div class="mt-6 flex justify-end">
            <button type="submit" class="bg-brand-600 text-white px-5 py-2 rounded-lg hover:bg-brand-700 transition text-sm font-semibold">Simpan Perubahan</button>
          </div>
        </form>
      </div>
    </main>
  </div>
</div>

<script>
  lucide.createIcons();
</script>