<?php 
class Pengeluaran extends Controller{
    public function index(){
        $data['judul'] = 'Tambah Pengeluaran';
        $pengeluaranModel = $this->model('Pengeluaran_model');
        $data['pengeluaran'] = $pengeluaranModel->getSemuaPengeluaran();
        $this->view('templates/header', $data);
        $this->view('Pengeluaran/index', $data);
        $this->view('templates/footer', $data);
    }

    public function tambah(){
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Ambil model untuk cek saldo dan tambah pengeluaran
            $dashboardModel = $this->model('DashboardAdmin_model');
            $pengeluaranModel = $this->model('Pengeluaran_model');

            // Cek saldo kas saat ini
            $saldoKas = $dashboardModel->getSaldoKas();
            $jumlahPengeluaran = (float) $_POST['jumlah'];

            // Validasi: jangan izinkan pengeluaran jika melebihi saldo
            if ($jumlahPengeluaran > $saldoKas) {
                Flasher::setFlash('Gagal, jumlah pengeluaran melebihi saldo kas yang tersedia (Rp' . number_format($saldoKas, 0, ',', '.') . ')', 'ditambahkan', 'danger');
            } elseif ($pengeluaranModel->tambahPengeluaran($_POST) > 0) {
                Flasher::setFlash('Pengeluaran berhasil', 'ditambahkan', 'success');
            } else {
                Flasher::setFlash('Pengeluaran gagal', 'ditambahkan', 'danger');
            }
            header('Location: ' . BASEURL . '/admin/Pengeluaran');
            exit;
        } else {
            header('Location: ' . BASEURL . '/admin/Pengeluaran');
            exit;
        }
    }

}