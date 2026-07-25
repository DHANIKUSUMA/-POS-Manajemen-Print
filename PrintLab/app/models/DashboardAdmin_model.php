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

    public function getSaldoKas(){
        $this->db->query("SELECT SUM(total_biaya) as saldo_kas FROM {$this->table} where status ='selesai'");
        $result = $this->db->single();
        return $result['saldo_kas'] ?? 0;
    }

    public function getPesanan()
    {
        // Mengurutkan berdasarkan ID (integer) lebih cepat daripada kode_order (string)
        $this->db->query("SELECT pesanan.*, users.nama FROM {$this->table} inner join users on users.id = pesanan.user_id ORDER BY pesanan.id DESC LIMIT 5");
        return $this->db->resultSet();
    }
}