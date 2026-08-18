<?php
class Profile extends Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!isset($_SESSION['user_id'])) {
            Flasher::setFlash('Akses ditolak', 'Silakan login terlebih dahulu.', 'danger');
            header('Location: ' . BASEURL . '/login');
            exit;
        }
    }

    public function index()
    {
        $data['judul'] = 'Profil Saya';
        $profileModel = $this->model('Profile_model');
        $data['user'] = $profileModel->getUserById($_SESSION['user_id']);

        $this->view('templates/header', $data);
        $this->view('Profile/index', $data);
        $this->view('templates/footer', $data);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $profileModel = $this->model('Profile_model');
            $userId = $_SESSION['user_id'];

            $result = $profileModel->updateUser($_POST, $userId);

            if ($result['status'] === 'success') {
                Flasher::setFlash('Profil berhasil', 'diperbarui', 'success');
                // Perbarui session nama jika ada perubahan
                $_SESSION['nama'] = $_POST['nama'];
            } else {
                Flasher::setFlash('Gagal', $result['message'], 'danger');
            }
        }
        header('Location: ' . BASEURL . '/profile');
        exit;
    }
}