const hargaSendiri = 150;
const hargaLab = 250;

document.getElementById('jumlah_lembar').addEventListener('input', hitung);
document.querySelectorAll('input[name="jenis_kertas"]').forEach(el => el.addEventListener('change', hitung));

function hitung() {
  const jumlahLembar = parseInt(document.getElementById('jumlah_lembar').value) || 0;
  const jenis = document.querySelector('input[name="jenis_kertas"]:checked').value;

  const harga = (jenis === 'kertas_sendiri') ? hargaSendiri : hargaLab;
  const totalBiaya = jumlahLembar * harga;

  document.getElementById('total_biaya').innerHTML = 'Rp' + totalBiaya.toLocaleString('id-ID');
}