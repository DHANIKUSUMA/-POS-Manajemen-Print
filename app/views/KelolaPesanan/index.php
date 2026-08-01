<div class="flex min-h-screen">

    <?php require_once '../app/views/templates/sidebar.php'; ?>
    <div onclick="toggleSidebar()" id="overlay" class="fixed inset-0 bg-black/30 z-30 hidden lg:hidden"></div>

    <div class="flex-1 min-w-0">
    
      <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-100">
        <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <button onclick="toggleSidebar()" class="lg:hidden text-slate-500"><i data-lucide="menu" class="w-5 h-5"></i></button>
            <h1 id="pageTitle" class="text-lg font-bold text-slate-800 tracking-tight">Kelola Pesanan</h1>
          </div>
          <div class="flex items-center gap-3">
            <span class="hidden sm:inline text-sm text-slate-500">Halo, <span class="font-semibold text-slate-800"><?= $_SESSION['nama']; ?></span></span>
          </div>
        </div>
      </header>

      <main class="p-4 sm:p-6 lg:p-8">
        <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(30,60,160,0.06)] overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5">
              <h2 class="text-xl font-bold tracking-tight">Semua Pesanan</h2>
              <div class="flex gap-2">
                <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
                  <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                  <input placeholder="Cari order..." class="bg-transparent text-sm outline-none w-40 placeholder:text-slate-400">
                </div>
                <select class="bg-slate-50 border border-slate-200 rounded-lg px-3 text-sm text-slate-600">
                  <option>Semua Status</option><option>Menunggu Verifikasi</option><option>Lunas</option><option>Sedang Dicetak</option><option>Siap Diambil</option><option>Selesai</option>
                </select>
              </div>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead class="bg-brand-50/70 text-slate-500 text-xs uppercase tracking-wide">
                  <tr>
                    <th class="text-left px-5 py-3 font-semibold">Kode</th>
                    <th class="text-left px-5 py-3 font-semibold">Nama</th>
                    <th class="text-left px-5 py-3 font-semibold">Status</th>
                    <th class="text-right px-5 py-3 font-semibold">Total</th>
                  <th class="px-5 py-3"></th></tr>
                </thead>
                <tbody>
                  <?php foreach($pesanan as $row):?>
                  <tr class="border-b border-slate-100 hover:bg-brand-50/30">
                    <td class="px-5 py-3.5 font-medium text-slate-800"><?= htmlspecialchars($row['kode_order']); ?></td>
                    <td class="px-5 py-3.5 text-slate-500"><?= htmlspecialchars($row['nama']); ?></td>
                    <td class="px-5 py-3.5"><span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span><?= htmlspecialchars(ucfirst($row['status'])); ?></span></td>
                    <td class="px-5 py-3.5 text-right text-slate-700"><?= 'Rp' . number_format($row['total_biaya'],0,',','.'); ?></td>
                    <td class="px-5 py-3.5"><button onclick="openModal('orderModal')" class="text-brand-700 text-xs font-semibold hover:underline">Detail</button></td>
                  </tr>
                  <?php endforeach;?>
                </tbody>
              </table>
            </div>
            <div class="flex items-center justify-between px-5 py-3 border-t border-slate-100 text-xs text-slate-500">
              <?php $totalPesanan = count($pesanan); ?>
              <p>Menampilkan <strong><?= $totalPesanan; ?></strong> dari <strong><?= $totalPesanan; ?></strong> order</p>
              <div class="flex gap-1">
                <button class="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center"><i data-lucide="chevron-left" class="w-3.5 h-3.5"></i></button>
                <button class="w-7 h-7 rounded-lg bg-brand-600 text-white flex items-center justify-center">1</button>
                <button class="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center">2</button>
                <button class="w-7 h-7 rounded-lg border border-slate-200 flex items-center justify-center"><i data-lucide="chevron-right" class="w-3.5 h-3.5"></i></button>
              </div>
            </div>
        </div>
      </main>
    </div>
</div>