<div class="flex min-h-screen">
  <!-- SIDEBAR -->
  <?php require_once '../app/views/templates/sidebar.php'; ?>
  <div onclick="toggleSidebar()" id="overlay" class="fixed inset-0 bg-black/30 z-30 hidden lg:hidden"></div>
  <div class="flex-1 flex flex-col min-w-0">

    <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-100">
      <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <button onclick="toggleSidebar()" class="lg:hidden text-slate-500"><i data-lucide="menu" class="w-5 h-5"></i></button>
          <h1 id="pageTitle" class="text-lg font-bold text-slate-800 tracking-tight">Kelola Pengeluaran</h1>
        </div>
        <div class="flex items-center gap-3">
          <span class="hidden sm:inline text-sm text-slate-500">Halo, <span class="font-semibold text-slate-800"><?= $_SESSION['nama']; ?></span></span>
        </div>
      </div>
    </header>

    <main class="flex-1 overflow-y-auto p-6 space-y-6">
      <?php Flasher::flash(); ?>

      <!-- Form Tambah Pengeluaran -->
      <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
          <h3 class="font-bold text-slate-800 text-sm">Tambah Pengeluaran Baru</h3>
        </div>
        <form action="<?= BASEURL ?>/admin/Pengeluaran/tambah" method="post" class="p-5">
          <div class="mb-4">
            <label for="deskripsi" class="block text-sm font-medium text-slate-700 mb-1">Deskripsi Pengeluaran</label>
            <input type="text" id="deskripsi" name="deskripsi" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-100 focus:border-brand-600" placeholder="Contoh: Beli tinta printer" required>
          </div>
          <div class="mb-4">
            <label for="kategori" class="block text-sm font-medium text-slate-700 mb-1">Kategori</label>
            <input type="text" id="kategori" name="kategori" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-100 focus:border-brand-600" placeholder="Contoh: Kebutuhan Print, Biaya Operasional" required>
          </div>
          <div class="mb-4">
            <label for="jumlah" class="block text-sm font-medium text-slate-700 mb-1">Jumlah (Rp)</label>
            <input type="number" id="jumlah" name="jumlah" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-100 focus:border-brand-600" placeholder="Contoh: 50000" min="0" required>
          </div>
          <div class="mb-4">
            <label for="tanggal" class="block text-sm font-medium text-slate-700 mb-1">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-100 focus:border-brand-600" value="<?= date('Y-m-d') ?>" required>
          </div>
          <div class="flex justify-end">
            <button type="submit" class="bg-brand-600 text-white px-4 py-2 rounded-lg hover:bg-brand-700 transition">Tambah Pengeluaran</button>
          </div>
        </form>
      </div>

      <!-- TABLE Daftar Pengeluaran -->
      <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
          <h3 class="font-bold text-slate-800 text-sm">Daftar Pengeluaran</h3>
          <div class="relative">
            <i data-lucide="search" class="w-4 h-4 text-slate-300 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="text" placeholder="Cari deskripsi..." class="text-sm pl-9 pr-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-100 focus:border-brand-600 w-56">
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="text-left text-slate-400 text-xs uppercase tracking-wider border-b border-slate-100">
                <th class="px-5 py-3 font-semibold">Deskripsi</th>
                <th class="px-5 py-3 font-semibold">Kategori</th>
                <th class="px-5 py-3 font-semibold">Tanggal</th>
                <th class="px-5 py-3 font-semibold text-right">Jumlah</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <?php if (empty($data['pengeluaran'])) : ?>
                <tr>
                  <td colspan="4" class="text-center py-10 text-slate-500">Belum ada data pengeluaran.</td>
                </tr>
              <?php else : ?>
                <?php foreach ($data['pengeluaran'] as $row) : ?>
                  <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-5 py-3.5 font-semibold text-slate-800"><?= htmlspecialchars($row['keterangan']) ?></td>
                    <td class="px-5 py-3.5 text-slate-500"><?= htmlspecialchars($row['kategori'] ?? '-') ?></td>
                    <td class="px-5 py-3.5 text-slate-500"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                    <td class="px-5 py-3.5 text-slate-600 font-medium text-right"><?= 'Rp' . number_format($row['jumlah'], 0, ',', '.') ?></td>
                  </tr>
                <?php endforeach ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>
</div>

<script>
  lucide.createIcons();

  const sb = document.getElementById('sidebar');
  const ov = document.getElementById('overlay');

  function toggleSidebar(forceClose) {
    if (forceClose) {
      sb.classList.remove('open');
      ov.classList.add('hidden');
      return;
    }
    sb.classList.toggle('open');
    ov.classList.toggle('hidden');
  }
</script>
