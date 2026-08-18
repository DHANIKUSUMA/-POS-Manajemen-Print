<div class="flex min-h-screen">
  <!-- SIDEBAR -->
  <?php require_once '../app/views/templates/sidebar.php'; ?>
  <div onclick="toggleSidebar()" id="overlay" class="fixed inset-0 bg-black/30 z-30 hidden lg:hidden"></div>
  <div class="flex-1 flex flex-col min-w-0">

    <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-100">
      <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <button onclick="toggleSidebar()" class="lg:hidden text-slate-500"><i data-lucide="menu" class="w-5 h-5"></i></button>
          <h1 id="pageTitle" class="text-lg font-bold text-slate-800 tracking-tight">Laporan Keuangan</h1>
        </div>
        <div class="flex items-center gap-3">
          <span class="hidden sm:inline text-sm text-slate-500">Halo, <span class="font-semibold text-slate-800"><?= $_SESSION['nama']; ?></span></span>
        </div>
      </div>
    </header>

    <main class="flex-1 overflow-y-auto p-6 space-y-6">
      <?php Flasher::flash(); ?>

      <!-- Filter Form -->
      <div class="bg-white rounded-xl border border-slate-100 p-5">
        <form action="<?= BASEURL ?>/admin/Laporan" method="post">
          <div class="grid sm:grid-cols-3 gap-4 items-end">
            <div>
              <label for="tanggal_awal" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Awal</label>
              <input type="date" name="tanggal_awal" id="tanggal_awal" value="<?= htmlspecialchars($data['tanggal_awal']) ?>" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div>
              <label for="tanggal_akhir" class="block text-sm font-medium text-slate-700 mb-1">Tanggal Akhir</label>
              <input type="date" name="tanggal_akhir" id="tanggal_akhir" value="<?= htmlspecialchars($data['tanggal_akhir']) ?>" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
            </div>
            <div class="flex items-center gap-2">
              <button type="submit" class="bg-brand-600 text-white px-4 py-2 rounded-lg hover:bg-brand-700 transition h-fit text-sm font-semibold w-full">Terapkan Filter</button>
              <a href="<?= BASEURL ?>/admin/Laporan/cetak_pdf?tanggal_awal=<?= htmlspecialchars($data['tanggal_awal']) ?>&tanggal_akhir=<?= htmlspecialchars($data['tanggal_akhir']) ?>" target="_blank" class="flex items-center justify-center gap-2 bg-red-600 text-white px-3 py-2 rounded-lg hover:bg-red-700 transition h-fit text-sm font-semibold" title="Export ke PDF">
                <i data-lucide="file-type-2" class="w-4 h-4"></i>
              </a>
              <a href="<?= BASEURL ?>/admin/Laporan/cetak_excel?tanggal_awal=<?= htmlspecialchars($data['tanggal_awal']) ?>&tanggal_akhir=<?= htmlspecialchars($data['tanggal_akhir']) ?>" class="flex items-center justify-center gap-2 bg-emerald-600 text-white px-3 py-2 rounded-lg hover:bg-emerald-700 transition h-fit text-sm font-semibold" title="Export ke Excel">
                <i data-lucide="sheet" class="w-4 h-4"></i>
              </a>
            </div>
          </div>
        </form>
      </div>

      <!-- Summary Cards -->
      <div class="grid sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-xl border border-slate-100 p-6">
          <p class="text-sm text-slate-500 font-medium">Total Pemasukan</p>
          <h2 class="text-3xl font-bold text-emerald-600 mt-2">Rp<?= number_format($data['summary']['total_pemasukan'], 0, ',', '.') ?></h2>
        </div>
        <div class="bg-white rounded-xl border border-slate-100 p-6">
          <p class="text-sm text-slate-500 font-medium">Total Pengeluaran</p>
          <h2 class="text-3xl font-bold text-red-600 mt-2">Rp<?= number_format($data['summary']['total_pengeluaran'], 0, ',', '.') ?></h2>
        </div>
        <div class="bg-white rounded-xl border border-slate-100 p-6">
          <p class="text-sm text-slate-500 font-medium">Laba</p>
          <h2 class="text-3xl font-bold <?= $data['summary']['laba_rugi'] >= 0 ? 'text-slate-800' : 'text-red-600' ?> mt-2">Rp<?= number_format($data['summary']['laba_rugi'], 0, ',', '.') ?></h2>
        </div>
      </div>

      <!-- Transactions Table -->
      <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
          <h3 class="font-bold text-slate-800 text-sm">Detail Transaksi (<?= date('d M Y', strtotime($data['tanggal_awal'])) ?> - <?= date('d M Y', strtotime($data['tanggal_akhir'])) ?>)</h3>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="text-left text-slate-400 text-xs uppercase tracking-wider border-b border-slate-100">
                <th class="px-5 py-3 font-semibold">Tanggal</th>
                <th class="px-5 py-3 font-semibold">Keterangan</th>
                <th class="px-5 py-3 font-semibold">Pemesan/Kategori</th>
                <th class="px-5 py-3 font-semibold">Tipe</th>
                <th class="px-5 py-3 font-semibold text-right">Jumlah</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <?php if (empty($data['transaksi'])) : ?>
                <tr>
                  <td colspan="4" class="text-center py-10 text-slate-500">Tidak ada transaksi pada rentang tanggal ini.</td>
                  <td colspan="5" class="text-center py-10 text-slate-500">Tidak ada transaksi pada rentang tanggal ini.</td>
                </tr>
              <?php else : ?>
                <?php foreach ($data['transaksi'] as $row) : ?>
                  <tr class="hover:bg-slate-50/60 transition">
                    <td class="px-5 py-3.5 text-slate-500"><?= date('d M Y', strtotime($row['tanggal'])) ?></td>
                    <td class="px-5 py-3.5 font-semibold text-slate-800"><?= htmlspecialchars($row['keterangan']) ?></td>
                    <td class="px-5 py-3.5 text-slate-500"><?= htmlspecialchars($row['nama_pemesan'] ?? ($row['kategori'] ?? '-')) ?></td>
                    <td class="px-5 py-3.5">
                      <?php if ($row['tipe'] == 'pemasukan') : ?>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">Pemasukan</span>
                      <?php else : ?>
                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-red-100 text-red-700">Pengeluaran</span>
                      <?php endif; ?>
                    </td>
                    <td class="px-5 py-3.5 font-medium text-right <?= $row['tipe'] == 'pemasukan' ? 'text-emerald-600' : 'text-red-600' ?>">
                      <?= ($row['tipe'] == 'pemasukan' ? '+' : '-') ?> Rp<?= number_format($row['jumlah'], 0, ',', '.') ?>
                    </td>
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
    if (forceClose) { sb.classList.remove('open'); ov.classList.add('hidden'); return; }
    sb.classList.toggle('open');
    ov.classList.toggle('hidden');
  }
</script>
