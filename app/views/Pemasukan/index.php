<div class="flex min-h-screen">
  <!-- SIDEBAR -->
  <?php require_once '../app/views/templates/sidebar.php'; ?>
  <div onclick="toggleSidebar()" id="overlay" class="fixed inset-0 bg-black/30 z-30 hidden lg:hidden"></div>
  <div class="flex-1 flex flex-col min-w-0">

    <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-100">
      <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <button onclick="toggleSidebar()" class="lg:hidden text-slate-500"><i data-lucide="menu" class="w-5 h-5"></i></button>
          <h1 id="pageTitle" class="text-lg font-bold text-slate-800 tracking-tight">Pemasukan</h1>
        </div>
        <div class="flex items-center gap-3">
          <span class="hidden sm:inline text-sm text-slate-500">Halo, <span class="font-semibold text-slate-800"><?= $_SESSION['nama']; ?></span></span>
        </div>
      </div>
    </header>

    <main class="flex-1 overflow-y-auto p-6 space-y-6">
      <?php Flasher::flash(); ?>

        <div class="bg-brand-600 rounded-2xl shadow-lg shadow-brand-600/20 p-6 sm:p-7">
            <p class="text-sm text-brand-100 font-medium">Saldo Kas</p>
            <h1 class="text-4xl font-bold text-white mt-2"><?= number_format($saldo_kas , 0, ',', '.') ?></h1>
        </div>

      <!-- TABLE -->
      <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
          <h3 class="font-bold text-slate-800 text-sm">Daftar Pemasukan</h3>
          <div class="relative">
            <i data-lucide="search" class="w-4 h-4 text-slate-300 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="text" placeholder="Cari kode order / nama..." class="text-sm pl-9 pr-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-100 focus:border-brand-600 w-56">
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="text-left text-slate-400 text-xs uppercase tracking-wider border-b border-slate-100">
                <th class="px-5 py-3 font-semibold">Keterangan</th>
                <th class="px-5 py-3 font-semibold">Nama Pemesan</th>
                <th class="px-5 py-3 font-semibold">Tanggal</th>
                <th class="px-5 py-3 font-semibold text-right">Jumlah</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <?php if (empty($pemasukan)) : ?>
                <tr>
                  <td colspan="4" class="text-center py-10 text-slate-500">Belum ada data pemasukan.</td>
                </tr>
              <?php else : ?>
                <?php foreach ($pemasukan as $row) : ?>
                  <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-5 py-3.5 font-semibold text-slate-800"><?= htmlspecialchars($row['keterangan']) ?></td>
                    <td class="px-5 py-3.5 text-slate-500"><?= htmlspecialchars($row['nama'] ?? 'N/A') ?></td>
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
