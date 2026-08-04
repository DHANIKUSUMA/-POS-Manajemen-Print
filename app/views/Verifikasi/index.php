<div class="flex min-h-screen">
  <!-- SIDEBAR -->
  <?php require_once '../app/views/templates/sidebar.php'; ?>
  <div onclick="toggleSidebar()" id="overlay" class="fixed inset-0 bg-black/30 z-30 hidden lg:hidden"></div>
  <div class="flex-1 flex flex-col min-w-0">

    <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-100">
        <div class="px-4 sm:px-6 h-16 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <button onclick="toggleSidebar()" class="lg:hidden text-slate-500"><i data-lucide="menu" class="w-5 h-5"></i></button>
            <h1 id="pageTitle" class="text-lg font-bold text-slate-800 tracking-tight">Verifikasi Pesanan</h1>
          </div>
          <div class="flex items-center gap-3">
            <span class="hidden sm:inline text-sm text-slate-500">Halo, <span class="font-semibold text-slate-800"><?= $_SESSION['nama']; ?></span></span>
          </div>
        </div>
      </header>

    <main class="flex-1 overflow-y-auto p-6 space-y-6">
      <?php Flasher::flash(); ?>
      <!-- STAT CARDS -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-slate-100 p-4 flex items-center gap-3">
          <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <i data-lucide="clock" class="w-5 h-5"></i>
          </div>
          <div>
            <?php $jumlah_verifikasi = count($pesanan); 
                  $jumlah_selesai = count($pesanan_selesai);
                  $jumlah_ditolak = count($pesanan_ditolak);
            ?>
            <p class="text-xs text-slate-400 font-medium">Menunggu Verifikasi</p>
            <p class="text-xl font-bold text-slate-800"><?= $jumlah_verifikasi; ?></p>
          </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-100 p-4 flex items-center gap-3">
          <div class="w-10 h-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
          </div>
          <div>
            <p class="text-xs text-slate-400 font-medium">Disetujui hari Ini</p>
            <p class="text-xl font-bold text-slate-800"><?= $jumlah_selesai ?></p>
          </div>
        </div>
        <div class="bg-white rounded-xl border border-slate-100 p-4 flex items-center gap-3">
          <div class="w-10 h-10 rounded-lg bg-red-50 text-red-600 flex items-center justify-center shrink-0">
            <i data-lucide="x-circle" class="w-5 h-5"></i>
          </div>
          <div>
            <p class="text-xs text-slate-400 font-medium">Ditolak hari Ini</p>
            <p class="text-xl font-bold text-slate-800"><?= $jumlah_ditolak ?></p>
          </div>
        </div>
      </div>

      <!-- TABLE -->
      <div class="bg-white rounded-xl border border-slate-100 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between gap-3">
          <h3 class="font-bold text-slate-800 text-sm">Daftar Pengajuan</h3>
          <div class="relative">
            <i data-lucide="search" class="w-4 h-4 text-slate-300 absolute left-3 top-1/2 -translate-y-1/2"></i>
            <input type="text" placeholder="Cari nama / email..." class="text-sm pl-9 pr-3 py-2 rounded-lg border border-slate-200 focus:outline-none focus:ring-2 focus:ring-brand-100 focus:border-brand-600 w-56">
          </div>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead>
              <tr class="text-left text-slate-400 text-xs uppercase tracking-wider border-b border-slate-100">
                <th class="px-5 py-3 font-semibold">Nama</th>
                <th class="px-5 py-3 font-semibold">Kode Order</th>
                <th class="px-5 py-3 font-semibold">jenis kertas</th>
                <th class="px-5 py-3 font-semibold">jumlah lembar</th>
                <th class="px-5 py-3 font-semibold">total</th>
                <th class="px-5 py-3 font-semibold">pembayaran</th>
                <th class="px-5 py-3 font-semibold">Bukti</th>
                <th class="px-5 py-3 font-semibold">status</th>
                <th class="px-5 py-3 font-semibold">ubah status</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
            <?php foreach($pesanan as $row):?>
              <tr class="hover:bg-slate-50/60 transition">
                
                <td class="px-5 py-3.5">
                  <p class="font-semibold text-slate-800"><?= $row['nama'] ?></p>
                </td>

                <td class="px-5 py-3.5 text-slate-500"><?= $row['kode_order'] ?></td>

                <td class="px-5 py-3.5 text-slate-500"><?= $row['jenis_kertas'] ?></td>

                <td class="px-5 py-3.5 text-slate-500"><?= $row['jumlah_lembar'] ?></td>

                <td class="px-5 py-3.5 text-slate-500"><?= number_format($row['total_biaya'],0,'.','.')?></td>

                <td class="px-5 py-3.5 text-slate-500"><?= $row['metode_pembayaran'] ?></td>

                <td class="px-5 py-3.5 text">
                  <?php if (!empty($row['bukti_pembayaran'])): ?>
                    <button onclick="openModal('<?= htmlspecialchars($row['bukti_pembayaran']) ?>', '<?= basename('Bukti Pembayaran') ?>')" class="text-brand-600 font-semibold hover:underline flex items-center gap-1">
                      <i data-lucide="file-text" class="w-3.5 h-3.5"></i>Lihat Bukti
                    </button>
                  <?php else: ?>
                    <span class="text-slate-400 text-xs">Tidak ada</span>
                  <?php endif; ?>
                </td>       
                
                <td class="px-5 py-3.5">
                  <?php
                    $status = $row['status'];
                    $badgeClass = '';
                    if ($status == 'diproses') {
                      $badgeClass = 'bg-amber-100 text-amber-700';
                    } elseif ($status == 'selesai') {
                      $badgeClass = 'bg-emerald-100 text-emerald-700';
                    } elseif ($status == 'ditolak') {
                      $badgeClass = 'bg-red-100 text-red-700';
                    }
                  ?>
                  <span class="<?= $badgeClass ?> text-xs font-semibold px-2.5 py-1 rounded-full"><?= htmlspecialchars(ucfirst($status)) ?></span>
                </td>
                <td class="px-5 py-3.5">
                  <form action="<?= BASEURL ?>/admin/Verifikasi/ubahStatus" method="post" class="flex items-center justify-end gap-2">
                      <input type="hidden" name="kode_order" value="<?= htmlspecialchars($row['kode_order']) ?>">
                      <button type="submit" name="status" value="selesai" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 hover:bg-emerald-100 flex items-center justify-center transition" title="Setujui">
                          <i data-lucide="check" class="w-4 h-4"></i>
                      </button>
                      <button type="submit" name="status" value="ditolak" class="w-8 h-8 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 flex items-center justify-center transition" title="Tolak">
                          <i data-lucide="x" class="w-4 h-4"></i>
                      </button>
                  </form>
                </td>
              </tr>
            <?php endforeach ?>
            </tbody>
          </table>
        </div>
      </div>

    </main>
  </div>
</div>

<!-- MODAL: PREVIEW DOKUMEN -->
<div id="docModal" class="hidden fixed inset-0 z-50 items-center justify-center bg-slate-900/50 px-4">
  <div class="bg-white rounded-xl w-full max-w-md overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
      <h3 id="modalTitle" class="font-bold text-slate-800 text-sm">Pratinjau Dokumen</h3>
      <button onclick="closeModal('docModal')" class="text-slate-400 hover:text-slate-600"><i data-lucide="x" class="w-5 h-5"></i></button>
    </div>
    <div class="p-5">
      <img id="docPreviewImage" src="" alt="Pratinjau Bukti Pembayaran" class="w-full h-auto aspect-[4/3] object-contain bg-slate-100 rounded-lg">
      <p class="text-xs text-slate-400 mt-3 text-center">Pratinjau dokumen yang diunggah pengguna</p>
    </div>
    <div class="px-5 py-4 border-t border-slate-100 flex gap-2">
      <button onclick="closeModal('docModal')" class="flex-1 py-2 rounded-lg border border-slate-200 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition">Tutup</button>
      <a id="docDownloadLink" href="#" target="_blank" class="flex-1 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700 transition text-center">Lihat</a>
    </div>
  </div>
</div>

<script>
  lucide.createIcons();
  
  const sb = document.getElementById('sidebar');
  const ov = document.getElementById('overlay');
  function toggleSidebar(forceClose){
    if(forceClose){ sb.classList.remove('open'); ov.classList.add('hidden'); return; }
    sb.classList.toggle('open');
    ov.classList.toggle('hidden');
  }

  function openModal(imageUrl, fileName) {
    const modal = document.getElementById('docModal');
    const imgElement = document.getElementById('docPreviewImage');
    const downloadLink = document.getElementById('docDownloadLink');
    const modalTitle = document.getElementById('modalTitle');

    imgElement.src = imageUrl;
    downloadLink.href = imageUrl;
    // downloadLink.setAttribute('download', fileName); // Dihapus agar file dibuka di tab baru
    modalTitle.innerText = 'Pratinjau: ' + fileName;

    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeModal(id) {
    const modal = document.getElementById(id);
    modal.classList.add('hidden');
    modal.classList.remove('flex');

    // Reset image src to prevent showing old image briefly
    if (id === 'docModal') {
      document.getElementById('docPreviewImage').src = '';
    }
  }
</script>
