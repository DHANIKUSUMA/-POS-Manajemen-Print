<?php
class KelolaUser extends controller{
    public function index(){
        $data['judul'] = 'Kelola User';
        $data['users'] = $this->model('KelolaUser_model')->getSemuaUsers();
        $this->view('templates/header', $data);
        $this->view('KelolaUser/index', $data);
        $this->view('templates/footer', $data);

    }

    public function ubahStatus() { 
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'], $_POST['status'])) {
            $id = $_POST['id'];
            $status = $_POST['status'];

            $model = $this->model('KelolaUser_model');
            if ($model->ubahStatus($id, $status) > 0) { 
                Flasher::setFlash('Status user berhasil', 'diubah', 'success');
            } else { 
                Flasher::setFlash('Status user gagal', 'diubah', 'danger');
            }
        }
        header('Location: ' . BASEURL . '/admin/KelolaUser');
        exit;
    }
}