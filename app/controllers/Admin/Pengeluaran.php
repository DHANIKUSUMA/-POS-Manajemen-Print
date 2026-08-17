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
            $pengeluaranModel = $this->model('Pengeluaran_model');
            if ($pengeluaranModel->tambahPengeluaran($_POST) > 0) {
                Flasher::setFlash('Pengeluaran berhasil', 'ditambahkan', 'success');
            } else {
                Flasher::setFlash('Pengeluaran gagal', 'ditambahkan', 'danger');
            }
            header('Location: ' . BASEURL . '/admin/Pengeluaran');
            exit;
        } else {
            // Jika diakses langsung tanpa POST, redirect kembali ke halaman index
            header('Location: ' . BASEURL . '/admin/Pengeluaran');
            exit;
        }
    }

}