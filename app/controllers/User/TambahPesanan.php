<?php
class TambahPesanan extends Controller{
    public function index(){
        $data['judul'] = "Halaman Tambah Pesanan";
 
        // Ambil tarif aktif dari database
        $tarif_model = $this->model('Tarif_model');
        $data['tarifs'] = $tarif_model->getTarifAktif();
 
        $this->view("templates/header", $data);
        $this->view("TambahPesanan/index", $data);
        $this->js('Dashboard/DashboardUser.js', $data);
        $this->view("templates/footer", $data);
}
public function prosesTambah()
    {
        if (!isset($_SESSION['user_id'])) {
            Flasher::setFlash('gagal', 'Data user tidak ditemukan', 'danger');
            header('Location: ' . BASEURL . '/login');
            exit;
        }

        $data['user_id'] = $_SESSION['user_id'];
        $user_id = $_SESSION['user_id'];

        $hasil = $this->model('TambahPesanan_model')->prosesTambah($_POST, $_FILES, $user_id);
        if($hasil > 0){
            
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');

        } else {

            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }

        header('Location: ' . BASEURL . '/user/DashboardUser');
        exit;
    }
    
    
}