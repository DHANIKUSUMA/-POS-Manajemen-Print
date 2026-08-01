<?php
class KelolaPesanan extends Controller{
    public function index(){
        
        $model = $this->model('KelolaPesanan_model');

        $data['pesanan'] = $model->getSemuaPesanan(); // Mengambil semua pesanan
        $data['semua'] = $data['pesanan']; // Variabel 'semua' disamakan dengan 'pesanan'
        $data['judul'] = 'PrintLab - Kelola Pesanan';
        $this->view('templates/header', $data);
        $this->view('KelolaPesanan/index', $data);
        $this->js('Admin/JsAdmin.js', $data);
        $this->view('templates/footer', $data);

    }
}