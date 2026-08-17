<?php
class Pemasukan extends Controller{
    public function index(){
        $model = $this->model('Pemasukan_model');
        $data['judul'] = 'Pemasukan';
        $data['saldo_kas'] = $this->model('DashboardAdmin_model')->getSaldoKas();
        $data['pemasukan'] = $model->getSemuaPemasukan();
        $this->view('templates/header', $data);
        $this->view('Pemasukan/index', $data);
        $this->view('templates/footer', $data);
    }
}