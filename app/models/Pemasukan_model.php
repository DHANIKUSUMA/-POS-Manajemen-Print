<?php 
class Pemasukan_model {
    private $table = 'pesanan';
    private $db;
    
    public function __construct($db){
        $this->db = $db;
    }

    public function getSemuaPemasukan(){
        $this->db->query("SELECT tk.*, u.nama
                          FROM transaksi_kas tk
                          LEFT JOIN pesanan p ON tk.pesanan_id = p.id
                          LEFT JOIN users u ON p.user_id = u.id
                          WHERE tk.tipe = 'pemasukan'
                          ORDER BY tk.created_at DESC");
        return $this->db->resultSet();
    }
}