  <!-- SIDEBAR -->
  <aside id="sidebar" class="z-40 inset-y-0 left-0 w-64 bg-white border-r border-slate-100 flex flex-col">
    <div class="h-16 flex items-center gap-2.5 px-5 border-b border-slate-100 shrink-0">
      <div class="w-9 h-9 rounded-[9px] bg-brand-600 flex items-center justify-center shrink-0">
        <svg viewBox="0 0 24 24" class="w-5 h-5 fill-white">
          <path d="M20 4H4C2.9 4 2 4.9 2 6V18C2 19.1 2.9 20 4 20H20C21.1 20 22 19.1 22 18V6C22 4.9 21.1 4 20 4ZM20 18H4V6H20V18ZM6 10H8V14H6V10ZM9.5 8H11.5V16H9.5V8ZM13 11H15V14H13V11Z"/>
        </svg>
      </div>
      <div>
        <span class="text-base font-bold text-slate-800 tracking-tight leading-none block">PrintLab</span>
        <span class="text-xs text-slate-400 leading-none">Panel Admin</span>
      </div>
      <button onclick="toggleSidebar()" class="ml-auto lg:hidden text-slate-400"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>

    <nav class="flex-1 overflow-y-auto py-4 px-3 space-y-1 text-sm">
      <p class="px-3 pb-1 pt-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Operasional</p>
      <a href="<?= BASEURL?>/admin/DashboardAdmin" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-slate-500 hover:text-brand-700 hover:bg-brand-50 transition"><i data-lucide="layout-dashboard" class="w-4 h-4"></i>Dashboard</a>
      <a href="<?= BASEURL ?>/admin/KelolaPesanan" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-slate-500 hover:text-brand-700 hover:bg-brand-50 transition"><i data-lucide="clipboard-list" class="w-4 h-4"></i>Kelola Pesanan</a>
      <a href="<?= BASEURL ?>/admin/Verifikasi" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-slate-500 hover:text-brand-700 hover:bg-brand-50 transition"><i data-lucide="badge-check" class="w-4 h-4"></i>Verifikasi<span class="ml-auto bg-amber-100 text-amber-700 text-[10px] font-bold px-1.5 py-0.5 rounded-full">3</span></a>
      <a href="<?= BASEURL ?>/admin/ProsesPrint" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-slate-500 hover:text-brand-700 hover:bg-brand-50 transition"><i data-lucide="printer" class="w-4 h-4"></i>Proses Print</a>
      <a href="<?= BASEURL ?>/admin/KelolaTarif" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-slate-500 hover:text-brand-700 hover:bg-brand-50 transition"><i data-lucide="tags" class="w-4 h-4"></i>Kelola Tarif</a>
      <a href="<?= BASEURL ?>/admin/ManajemenUser" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-slate-500 hover:text-brand-700 hover:bg-brand-50 transition"><i data-lucide="users" class="w-4 h-4"></i>Manajemen User</a>

      <p class="px-3 pb-1 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Keuangan</p>
      <a href="<?= BASEURL ?>/admin/Pemasukan" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-slate-500 hover:text-brand-700 hover:bg-brand-50 transition"><i data-lucide="arrow-down-circle" class="w-4 h-4"></i>Pemasukan</a>
      <a href="<?= BASEURL ?>/admin/Pengeluaran" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-slate-500 hover:text-brand-700 hover:bg-brand-50 transition"><i data-lucide="arrow-up-circle" class="w-4 h-4"></i>Pengeluaran</a>
      <a href="<?= BASEURL ?>/admin/SaldoKas" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-slate-500 hover:text-brand-700 hover:bg-brand-50 transition"><i data-lucide="wallet" class="w-4 h-4"></i>Saldo Kas</a>
      <a href="<?= BASEURL ?>/admin/Laporan" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-slate-500 hover:text-brand-700 hover:bg-brand-50 transition"><i data-lucide="file-bar-chart" class="w-4 h-4"></i>Laporan</a>

      <p class="px-3 pb-1 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Sistem</p>
      <a href="<?= BASEURL ?>/admin/Pengaturan" class="nav-item flex items-center gap-3 px-3 py-2 rounded-lg font-semibold text-slate-500 hover:text-brand-700 hover:bg-brand-50 transition"><i data-lucide="settings" class="w-4 h-4"></i>Pengaturan</a>
    </nav>

    <div class="p-3 border-t border-slate-100">
      <a href="<?= BASEURL?>/logout" class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-semibold text-slate-500 hover:text-red-600 hover:bg-red-50 transition">
        <i data-lucide="log-out" class="w-4 h-4"></i>Keluar
      </a>
    </div>
  </aside>