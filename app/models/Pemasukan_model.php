<?php 
class Pemasukan_model {
    private $table = 'pesanan'; // Mengambil data dari tabel pesanan
    private $db;
    
    public function __construct($db){
        $this->db = $db;
    }

    public function getSemuaPemasukan(){
        // Mengambil data pemasukan langsung dari tabel pesanan yang statusnya 'selesai'
        $this->db->query("SELECT p.kode_order as keterangan, p.total_biaya as jumlah, p.created_at as tanggal, u.nama 
        FROM {$this->table} p
        INNER JOIN users u ON p.user_id = u.id
        WHERE p.status = 'selesai' 
        ORDER BY p.created_at DESC");
        return $this->db->resultSet();
    }
}