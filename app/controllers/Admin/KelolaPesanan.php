<?php
class KelolaPesanan extends Controller{
    public function index(){
        
        $model = $this->model('KelolaPesanan_model');

        $data['pesanan'] = $model->getSemuaPesanan(); // Mengambil semua pesanan
        $data['judul'] = 'PrintLab - Kelola Pesanan';

        $this->view('templates/header', $data);
        $this->view('KelolaPesanan/index', $data);
        $this->js('Admin/KelolaPesanan.js', $data); // Memuat JS spesifik untuk halaman ini
        $this->view('templates/footer', $data);

    }
}