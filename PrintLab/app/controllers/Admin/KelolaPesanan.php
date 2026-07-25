<?php
class KelolaPesanan extends Controller{
    public function index(){
        $data['judul'] = 'PrintLab - Kelola Pesanan';
        $this->view('templates/header', $data);
        $this->view('KelolaPesanan/index', $data);
        $this->js('Admin/JsAdmin.js', $data);
        $this->view('templates/footer', $data);
    }
}