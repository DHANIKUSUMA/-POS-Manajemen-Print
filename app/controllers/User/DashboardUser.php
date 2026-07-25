<?php
class DashboardUser extends Controller{
    public function index(){
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASEURL . '/login');
            exit;
        }

        $user_id = $_SESSION['user_id'];
        $dashboard_model = $this->model('DashboardUser_model');

        $data['judul'] = "Dashboard User";
        $data['jumlah_selesai'] = $dashboard_model->getJumlahSelesaiByUserId($user_id);
        $data['pesanan'] = $dashboard_model->getPesananByUserId($user_id);

        $this->view("templates/header", $data);
        $this->view('Dashboard/user/index', $data);
        $this->view("templates/footer", $data);
    }
}