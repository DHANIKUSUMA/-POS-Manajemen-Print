<?php 
class DashboardAdmin_model{
    private $table = 'pesanan';
    private $db;
    

    public function __construct($db){
        $this->db = $db;
    }

    public function getPesananHarian(){
        $this->db->query("SELECT COUNT(*) as jumlah_print FROM {$this->table} WHERE status ='selesai' AND created_at >= CURRENT_DATE AND created_at < CURRENT_DATE + INTERVAL '1 day'");
        $result = $this->db->single();
        return $result['jumlah_print'] ?? 0;
    }

    
    public function getPendapatanHarian(){
        $this->db->query("SELECT SUM(total_biaya) as pendapatan_harian FROM {$this->table} WHERE status ='selesai' AND created_at >= CURRENT_DATE AND created_at < CURRENT_DATE + INTERVAL '1 day'");
        $result = $this->db->single();
        return $result['pendapatan_harian'] ?? 0;
        }

    public function getSaldoKas() {
        // Hitung total pemasukan dari pesanan yang selesai
        $this->db->query("SELECT SUM(total_biaya) as total_pemasukan FROM {$this->table} WHERE status = 'selesai'");
        $pemasukan = $this->db->single();
        $total_pemasukan = $pemasukan['total_pemasukan'] ?? 0;

            // Hitung total pengeluaran dari transaksi_kas dengan tipe 'pengeluaran'
        $this->db->query("SELECT SUM(jumlah) as total_pengeluaran FROM transaksi_kas WHERE tipe = 'pengeluaran'");
        $pengeluaran = $this->db->single();
        $total_pengeluaran = $pengeluaran['total_pengeluaran'] ?? 0;

        // Saldo kas adalah pemasukan dikurangi pengeluaran
        return $total_pemasukan - $total_pengeluaran;
    }
    public function getPesanan()
    {
        $this->db->query("SELECT pesanan.*, users.nama FROM {$this->table} inner join users on users.id = pesanan.user_id where pesanan.status = 'diproses' ORDER BY pesanan.created_at DESC LIMIT 10");
        return $this->db->resultSet();
    }
}