<?php
class Verifikasi extends Controller{
    public function index(){

        $model = $this->model('Verifikasi_model');
        $data['judul'] = 'Verifikasi';
        $data['pesanan'] = $model->getSemuaPesanan();
        $data['pesanan_selesai'] = $model->getPesananSelesai();
        $data['pesanan_ditolak'] = $model->getPesananDitolak();

        $this->view('templates/header', $data);
        $this->view('Verifikasi/index', $data);
        $this->view('templates/footer', $data);

    }

    public function ubahStatus() { 
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['kode_order'], $_POST['status'])) {
            $kode_order = $_POST['kode_order'];
            $status = $_POST['status'];

            // Validasi status untuk keamanan
            $model = $this->model('Verifikasi_model');
            if ($model->ubahStatus($kode_order, $status) > 0) { 
                Flasher::setFlash('Status pesanan berhasil', 'diubah', 'success');
            } else { 
                Flasher::setFlash('Status pesanan gagal', 'diubah', 'danger');
            }
        }
        header('Location: ' . BASEURL . '/admin/Verifikasi');
        exit;
    }
}