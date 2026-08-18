<?php
class Laporan extends Controller {
    public function index() {
        $data['judul'] = 'Laporan Keuangan';

        $laporanModel = $this->model('Laporan_model');

        // Ambil tanggal dari query string, atau gunakan rentang bulan ini sebagai default
        $tanggal_awal = $_GET['tanggal_awal'] ?? date('Y-m-01');
        $tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-t');
        // Ambil tanggal dari POST request, atau gunakan rentang bulan ini sebagai default
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $tanggal_awal = $_POST['tanggal_awal'];
            $tanggal_akhir = $_POST['tanggal_akhir'];
        } else {
            $tanggal_awal = date('Y-m-01');
            $tanggal_akhir = date('Y-m-t');
        }

        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;

        // Ambil data summary dan detail transaksi
        $data['summary'] = $laporanModel->getSummaryByDateRange($tanggal_awal, $tanggal_akhir);
        $data['transaksi'] = $laporanModel->getTransaksiByDateRange($tanggal_awal, $tanggal_akhir);

        $this->view('templates/header', $data);
        $this->view('Laporan/index', $data);
        $this->view('templates/footer', $data);
    }
        public function cetak_pdf() {
        $laporanModel = $this->model('Laporan_model');

        $tanggal_awal = $_GET['tanggal_awal'] ?? date('Y-m-01');
        $tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-t');

        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        $data['summary']   = $laporanModel->getSummaryByDateRange($tanggal_awal, $tanggal_akhir);
        $data['transaksi'] = $laporanModel->getTransaksiByDateRange($tanggal_awal, $tanggal_akhir);

        require_once '../app/views/Laporan/cetak_pdf.php';
    }

    public function cetak_excel() {
        $laporanModel = $this->model('Laporan_model');

        $tanggal_awal = $_GET['tanggal_awal'] ?? date('Y-m-01');
        $tanggal_akhir = $_GET['tanggal_akhir'] ?? date('Y-m-t');

        $data['tanggal_awal'] = $tanggal_awal;
        $data['tanggal_akhir'] = $tanggal_akhir;
        $data['summary']   = $laporanModel->getSummaryByDateRange($tanggal_awal, $tanggal_akhir);
        $data['transaksi'] = $laporanModel->getTransaksiByDateRange($tanggal_awal, $tanggal_akhir);

        require_once '../app/views/Laporan/cetak_excel.php';
    }
}
