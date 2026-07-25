<?php
class Login extends Controller{
    public function index(){

        $data['judul'] = "Halaman Login";
        $this->view('templates/header', $data);
        $this->view('login/index', $data);
        $this->view('templates/footer', $data);
        
    }
    public function ProsesLogin()
    {
        $email = $_POST['email'];
        $password = $_POST['password'];

        $user = $this->model('Login_model')->cekLogin($email, $password);

        if($user){
            // session login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];
            
            Flasher::setFlash(
                'berhasil',
                'login',
                'success'
            );

            if($user['role'] == 'admin'){

                header('Location: ' . BASEURL . '/admin/DashboardAdmin');

            } else {

                header('Location: ' . BASEURL . '/user/DashboardUser');
            }
            exit;

        } else {

            Flasher::setFlash(
                'email atau password salah',
                '',
                'danger'
            );

            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function logout()
    {
        session_destroy();

        header('Location: ' . BASEURL . '/login');
        exit;
    }
}