<?php
class Pemasukan extends Controller{
    public function index(){
        $model = $this->model('Pemasukan_model');
        $data['judul'] = 'Pemasukan';
        $data['pemasukan'] = $model->getSemuaPemasukan();
        $this->view('templates/header', $data);
        $this->view('Pemasukan/index', $data);
        $this->view('templates/footer', $data);
    }
}