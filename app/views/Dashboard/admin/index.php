<div class="flex min-h-screen">

    <?php require_once '../app/views/templates/sidebar.php'; ?>
    <div onclick="toggleSidebar()" id="overlay" class="fixed inset-0 bg-black/30 z-30 hidden lg:hidden"></div>

  
    <div class="flex-1 min-w-0">
    
    <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-100">
      <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <button onclick="toggleSidebar()" class="lg:hidden text-slate-500"><i data-lucide="menu" class="w-5 h-5"></i></button>
          <h1 id="pageTitle" class="text-lg font-bold text-slate-800 tracking-tight">Dashboard</h1>
        </div>
        <div class="flex items-center gap-3">
          <div class="hidden md:flex items-center gap-2 bg-brand-50 rounded-lg px-3 py-2 w-60">
            <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
            <input placeholder="Cari order, user..." class="bg-transparent text-sm outline-none w-full placeholder:text-slate-400">
          </div>
          <span class="hidden sm:inline text-sm text-slate-500">Halo, <span class="font-semibold text-slate-800"><?= $_SESSION['nama'] ?></span></span>
        </div>
      </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 py-8 sm:py-10">

      <!-- ============ DASHBOARD ============ -->
      <section id="dashboard" class="page active">
        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight mb-8">Halo, Admin 👋</h2>

        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(30,60,160,0.06)] p-6 sm:p-7">
            <p class="text-sm text-slate-500 font-medium">Order Hari Ini</p>
            <h1 class="text-4xl font-bold text-slate-800 mt-2"><?= $jumlah_print ?></h1>
          </div>
          <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(30,60,160,0.06)] p-6 sm:p-7">
            <p class="text-sm text-slate-500 font-medium">Pendapatan</p>
            <h1 class="text-4xl font-bold text-green-600 mt-2"><?= number_format($pendapatan_harian , 0, ',', '.') ?></h1>
          </div>
          <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(30,60,160,0.06)] p-6 sm:p-7">
            <p class="text-sm text-slate-500 font-medium">Pengeluaran</p>
            <h1 class="text-4xl font-bold text-red-500 mt-2"><?= number_format($total_pengeluaran , 0, ',', '.') ?> </h1>
          </div>
          <div class="bg-brand-600 rounded-2xl shadow-lg shadow-brand-600/20 p-6 sm:p-7">
            <p class="text-sm text-brand-100 font-medium">Saldo Kas</p>
            <h1 class="text-4xl font-bold text-white mt-2"><?= number_format($saldo_kas , 0, ',', '.') ?></h1>
          </div>
        </div>

        <div class="grid lg:grid-cols-3 gap-5 mt-6">
          <div class="lg:col-span-2 bg-white rounded-2xl shadow-[0_4px_24px_rgba(30,60,160,0.06)] p-6 sm:p-7">
            <div class="flex items-center justify-between mb-5">
              <h3 class="text-lg sm:text-xl font-bold">Order Terbaru</h3>
              <a href="<?= BASEURL ?>/admin/KelolaPesanan" class="text-sm font-semibold text-brand-700 hover:underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <tbody>
                  <?php foreach($pesanan as $row): ?>
                    <tr class="border-b border-slate-100 last:border-0">
                      <td class="p-3 font-medium text-slate-800"><?= htmlspecialchars($row['kode_order']) ?></td>
                      <td class="p-3 text-slate-500"><?= htmlspecialchars($row['nama']) ?></td>
                      <td class="p-3"><span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span><?= htmlspecialchars(ucfirst($row['status'])) ?></span></td>
                      <td class="p-3 text-right text-slate-700">Rp<?= number_format($row['total_biaya'], 0, ',', '.') ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </section>
