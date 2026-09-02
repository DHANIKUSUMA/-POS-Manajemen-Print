<?php
class DashboardAdmin extends Controller{
    public function index(){

        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }
        $dashboard_model = $this->model('DashboardAdmin_model');

        $data['jumlah_print'] = $dashboard_model->getPesananHarian();
        $data['saldo_kas'] = $dashboard_model->getSaldoKas();
        $data['pendapatan_harian'] = $dashboard_model->getPendapatanHarian();
        $data['pesanan'] = $dashboard_model->getPesanan(); // Ini mungkin perlu disesuaikan jika Anda ingin menampilkan daftar pengeluaran di dashboard
        $data['total_pengeluaran'] = $this->model('Pengeluaran_model')->getTotalPengeluaran();


        $data['judul'] = "Print Lab - Dashboard Admin";
        $this->view("templates/header", $data);
        $this->view('Dashboard/admin/index', $data);
        $this->js('Admin/JsAdmin.js', $data);
        $this->view("templates/footer", $data);
    }

}