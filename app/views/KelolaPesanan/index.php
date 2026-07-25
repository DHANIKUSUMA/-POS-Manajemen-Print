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
                  <tr><th class="text-left px-5 py-3 font-semibold">Kode</th><th class="text-left px-5 py-3 font-semibold">User</th><th class="text-left px-5 py-3 font-semibold">Berkas</th><th class="text-left px-5 py-3 font-semibold">Status</th><th class="text-right px-5 py-3 font-semibold">Total</th><th class="px-5 py-3"></th></tr>
                </thead>
                <tbody>
                  <tr class="border-b border-slate-100 hover:bg-brand-50/30">
                    <td class="px-5 py-3.5 font-medium text-slate-800">PR009</td>
                    <td class="px-5 py-3.5 text-slate-500">Fajar Ramadhan</td>
                    <td class="px-5 py-3.5 text-slate-500">tugas_akhir.pdf · 12 hlm</td>
                    <td class="px-5 py-3.5"><span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Menunggu Verifikasi</span></td>
                    <td class="px-5 py-3.5 text-right text-slate-700">Rp12.000</td>
                    <td class="px-5 py-3.5"><button onclick="openModal('orderModal')" class="text-brand-700 text-xs font-semibold hover:underline">Detail</button></td>
                  </tr>
                  <tr class="border-b border-slate-100 hover:bg-brand-50/30">
                    <td class="px-5 py-3.5 font-medium text-slate-800">PR008</td>
                    <td class="px-5 py-3.5 text-slate-500">Nadia Salsabila</td>
                    <td class="px-5 py-3.5 text-slate-500">proposal_kkn.docx · 5 hlm</td>
                    <td class="px-5 py-3.5"><span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>Sedang Dicetak</span></td>
                    <td class="px-5 py-3.5 text-right text-slate-700">Rp8.500</td>
                    <td class="px-5 py-3.5"><button onclick="openModal('orderModal')" class="text-brand-700 text-xs font-semibold hover:underline">Detail</button></td>
                  </tr>
                  <tr class="border-b border-slate-100 hover:bg-brand-50/30">
                    <td class="px-5 py-3.5 font-medium text-slate-800">PR007</td>
                    <td class="px-5 py-3.5 text-slate-500">Irfan Hidayat</td>
                    <td class="px-5 py-3.5 text-slate-500">laporan_pkl.pdf · 20 hlm</td>
                    <td class="px-5 py-3.5"><span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-green-50 text-green-700"><span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Selesai</span></td>
                    <td class="px-5 py-3.5 text-right text-slate-700">Rp15.000</td>
                    <td class="px-5 py-3.5"><button onclick="openModal('orderModal')" class="text-brand-700 text-xs font-semibold hover:underline">Detail</button></td>
                  </tr>
                  <tr class="hover:bg-brand-50/30">
                    <td class="px-5 py-3.5 font-medium text-slate-800">PR006</td>
                    <td class="px-5 py-3.5 text-slate-500">Jefri Ananta</td>
                    <td class="px-5 py-3.5 text-slate-500">poster_lomba.pdf · 1 hlm</td>
                    <td class="px-5 py-3.5"><span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-violet-50 text-violet-700"><span class="w-1.5 h-1.5 rounded-full bg-violet-500"></span>Siap Diambil</span></td>
                    <td class="px-5 py-3.5 text-right text-slate-700">Rp9.750</td>
                    <td class="px-5 py-3.5"><button onclick="openModal('orderModal')" class="text-brand-700 text-xs font-semibold hover:underline">Detail</button></td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div class="flex items-center justify-between px-5 py-3 border-t border-slate-100 text-xs text-slate-500">
              <p>Menampilkan 4 dari 20 order</p>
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