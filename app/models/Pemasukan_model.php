<?php 
class Pemasukan_model {
    private $table = 'pesanan';
    private $db;
    
    public function __construct($db){
        $this->db = $db;
    }

    public function getSemuaPemasukan(){
        $this->db->query("SELECT pesanan.kode_order, users.nama, pesanan.total_biaya, pesanan.created_at 
        FROM {$this->table} 
        INNER JOIN users ON pesanan.user_id = users.id 
        WHERE pesanan.status = 'selesai' 
        ORDER BY pesanan.created_at DESC");
        return $this->db->resultSet();
    }
}