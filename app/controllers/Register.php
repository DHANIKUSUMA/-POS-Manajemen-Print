<?php
class Register extends Controller{
    public function index(){

        $data['judul'] = "Halaman Pendaftaran";
        $this->view('templates/header', $data);
        $this->view('Register/index', $data);
        $this->view('templates/footer', $data);
        

    }

public function tambah()
    {
        $hasil = $this->model('Register_model')->tambahDataUsers($_POST);
        if($hasil > 0){
            Flasher::setFlash('Registrasi berhasil', 'Silakan login', 'success');
            header('Location: ' . BASEURL . '/Login');
            exit;
        } elseif($hasil == -1){
            Flasher::setFlash('Email sudah terdaftar', '', 'danger');
        } elseif($hasil == -3){
            Flasher::setFlash('Password harus minimal 8 karakter', '', 'danger');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }

        header('Location: ' . BASEURL . '/Register');
        exit;
    }
    

}
