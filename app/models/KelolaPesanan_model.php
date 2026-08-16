<?php
class KelolaPesanan_model{
    private $table = 'pesanan';
    private $db;


    public function __construct($db){
        $this->db = $db;
    }

    public function getSepuluhPesanan(){
        $this->db->query("SELECT users.nama, pesanan.kode_order, pesanan.status, pesanan.total_biaya 
        FROM {$this->table} as pesanan inner join users on pesanan.user_id = users.id order by pesanan.status desc limit 10");
        return $this->db->resultSet();
    }

    public function getSemuaPesanan(){
        $this->db->query("SELECT users.nama, pesanan.kode_order, pesanan.status, pesanan.total_biaya 
        FROM {$this->table} as pesanan 
        INNER JOIN users ON pesanan.user_id = users.id 
        ORDER BY pesanan.status asc ");
        return $this->db->resultSet();
    }
}