<div class="flex min-h-screen">

    <?php require_once '../app/views/templates/sidebar.php'; ?>
    <div onclick="toggleSidebar()" id="overlay" class="fixed inset-0 bg-black/30 z-30 hidden lg:hidden"></div>

    <div class="flex-1 min-w-0">

      <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-100">
        <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <button onclick="toggleSidebar()" class="lg:hidden text-slate-500"><i data-lucide="menu" class="w-5 h-5"></i></button>
            <h1 id="pageTitle" class="text-lg font-bold text-slate-800 tracking-tight">Kelola Tarif</h1>
          </div>
          <div class="flex items-center gap-3">
            <span class="hidden sm:inline text-sm text-slate-500">Halo, <span class="font-semibold text-slate-800"><?= $_SESSION['nama']; ?></span></span>
          </div>
        </div>
      </header>

      <main class="p-4 sm:p-6 lg:p-8">
        <div class="bg-white rounded-2xl shadow-[0_4px_24px_rgba(30,60,160,0.06)] overflow-hidden">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-5">
              <h2 class="text-xl font-bold tracking-tight">Semua Tarif</h2>
              <div class="flex gap-2">
                <div class="flex items-center gap-2 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2">
                  <i data-lucide="search" class="w-4 h-4 text-slate-400"></i>
                  <input id="searchInput" placeholder="Cari layanan..." class="bg-transparent text-sm outline-none w-40 placeholder:text-slate-400">
                </div>
                <select id="kategoriFilter" class="bg-slate-50 border border-slate-200 rounded-lg px-3 text-sm text-slate-600">
                  <option value="">Semua Kategori</option>
                  <option value="cetak">Cetak</option>
                  <option value="jilid">Jilid</option>
                  <option value="lainnya">Lainnya</option>
                </select>
                <button onclick="openModal()" class="flex items-center gap-2 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
                  <i data-lucide="plus" class="w-4 h-4"></i> Tambah Tarif
                </button>
              </div>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-sm">
                <thead class="bg-brand-50/70 text-slate-500 text-xs uppercase tracking-wide">
                  <tr>
                    <th class="text-left px-5 py-3 font-semibold">Jenis Kertas</th>
                    <th class="text-left px-5 py-3 font-semibold">Harga</th>
                    <th class="text-center px-5 py-3 font-semibold">Aksi</th>
                  </tr>
                </thead>
                <tbody id="tarifTableBody">
                  <?php foreach ($pesanan as $row): ?>
                  <tr class="border-b border-slate-100 hover:bg-brand-50/30?>">
                    <td class="px-5 py-3.5 font-medium text-slate-800"><?= htmlspecialchars($row['jenis_kertas']); ?></td>
                    <td class="px-5 py-3.5 font-medium text-slate-800"><?= htmlspecialchars($row['harga_per_lembar']); ?></td>
                    <td class="px-5 py-3.5">
                      <div class="flex items-center justify-center gap-2">
                        <button onclick='openModal(<?= json_encode($row); ?>)' class="p-1.5 rounded-lg text-slate-400 hover:text-brand-600 hover:bg-brand-50" title="Edit">
                          <i data-lucide="pencil" class="w-4 h-4"></i>
                        </button>
                        <button onclick="confirmDelete(<?= $row['id']; ?>, '<?= htmlspecialchars($row['jenis_kertas'], ENT_QUOTES); ?>')" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50" title="Hapus">
                          <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <div class="flex items-center justify-between px-5 py-3 border-t border-slate-100 text-xs text-slate-500">
              <p>Menampilkan <strong id="visibleRowCount"></strong> dari <strong id="totalRowCount"></strong> tarif</p>
            </div>
        </div>
      </main>
    </div>
</div>

<!-- Modal Tambah/Edit Tarif -->
<div id="tarifModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 px-4">
  <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">
    <div class="flex items-center justify-between mb-4">
      <h3 id="modalTitle" class="text-lg font-bold text-slate-800">Tambah Tarif</h3>
      <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <form id="tarifForm" method="POST" action="tarif/simpan" class="space-y-4">
      <input type="hidden" name="id_tarif" id="id_tarif">
      <div>
        <label class="block text-xs font-semibold text-slate-500 mb-1">Nama Layanan</label>
        <input type="text" name="nama_layanan" id="nama_layanan" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-brand-500">
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-500 mb-1">Kategori</label>
        <select name="kategori" id="kategori" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-brand-500">
          <option value="cetak">Cetak</option>
          <option value="jilid">Jilid</option>
          <option value="lainnya">Lainnya</option>
        </select>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-semibold text-slate-500 mb-1">Satuan</label>
          <input type="text" name="satuan" id="satuan" placeholder="per lembar" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-brand-500">
        </div>
        <div>
          <label class="block text-xs font-semibold text-slate-500 mb-1">Harga (Rp)</label>
          <input type="number" name="harga" id="harga" min="0" required class="w-full border border-slate-200 rounded-lg px-3 py-2 text-sm outline-none focus:border-brand-500">
        </div>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="closeModal()" class="px-4 py-2 text-sm font-semibold text-slate-500 hover:bg-slate-50 rounded-lg">Batal</button>
        <button type="submit" class="px-4 py-2 text-sm font-semibold text-white bg-brand-600 hover:bg-brand-700 rounded-lg">Simpan</button>
      </div>
    </form>
  </div>
</div>

<script>
function openModal(data) {
  document.getElementById('tarifModal').classList.remove('hidden');
  document.getElementById('tarifModal').classList.add('flex');
  const form = document.getElementById('tarifForm');
  if (data) {
    document.getElementById('modalTitle').textContent = 'Edit Tarif';
    document.getElementById('id_tarif').value = data.id_tarif;
    document.getElementById('nama_layanan').value = data.nama_layanan;
    document.getElementById('kategori').value = data.kategori;
    document.getElementById('satuan').value = data.satuan;
    document.getElementById('harga').value = data.harga;
  } else {
    document.getElementById('modalTitle').textContent = 'Tambah Tarif';
    form.reset();
    document.getElementById('id_tarif').value = '';
  }
}

function closeModal() {
  document.getElementById('tarifModal').classList.add('hidden');
  document.getElementById('tarifModal').classList.remove('flex');
}

function confirmDelete(id, nama) {
  if (confirm('Hapus tarif "' + nama + '"?')) {
    window.location.href = 'tarif/hapus/' + id;
  }
}

// Search & filter
const searchInput = document.getElementById('searchInput');
const kategoriFilter = document.getElementById('kategoriFilter');
const rows = document.querySelectorAll('#tarifTableBody tr');
const totalRowCount = document.getElementById('totalRowCount');
const visibleRowCount = document.getElementById('visibleRowCount');

function filterTable() {
  const keyword = searchInput.value.toLowerCase();
  const kategori = kategoriFilter.value;
  let visible = 0;
  rows.forEach(row => {
    const nama = row.children[0].textContent.toLowerCase();
    const matchKeyword = nama.includes(keyword);
    const matchKategori = !kategori || row.dataset.kategori === kategori;
    const show = matchKeyword && matchKategori;
    row.style.display = show ? '' : 'none';
    if (show) visible++;
  });
  visibleRowCount.textContent = visible;
}

searchInput.addEventListener('input', filterTable);
kategoriFilter.addEventListener('change', filterTable);
totalRowCount.textContent = rows.length;
filterTable();
</script>