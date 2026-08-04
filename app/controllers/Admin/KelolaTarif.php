<?php 
class KelolaTarif extends controller{

    public function index(){
        $data['judul'] ='Print Lab - kelola Tarif';

        $model = $this->model('KelolaTarif_model');
        $data['pesanan'] = $model->getTarif();
        

        $this->view('templates/header', $data);
        $this->view('KelolaTarif/index', $data);
        $this->js('Admin/KelolaPesanan.js', $data);
        $this->view('templates/footer', $data);
        }
}