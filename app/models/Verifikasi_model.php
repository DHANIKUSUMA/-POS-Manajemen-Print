<?php
class Verifikasi_model{
    private $table = 'pesanan';
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function getSemuaPesanan(){
        $this->db->query("SELECT users.nama, pesanan.kode_order, pesanan.jenis_kertas, pesanan.jumlah_lembar,
        pesanan.total_biaya, pesanan.status, pesanan.metode_pembayaran, pesanan.bukti_pembayaran
        FROM {$this->table} 
        INNER JOIN users ON pesanan.user_id = users.id 
        WHERE pesanan.status = 'diproses' 
        ORDER BY pesanan.id DESC");
        return $this->db->resultSet();
    }

    public function getPesananSelesai(){
        $this->db->query("SELECT users.nama, pesanan.kode_order, pesanan.jenis_kertas, pesanan.jumlah_lembar,
        pesanan.total_biaya, pesanan.status, pesanan.metode_pembayaran, pesanan.bukti_pembayaran
        FROM {$this->table} 
        INNER JOIN users ON pesanan.user_id = users.id 
        WHERE pesanan.status = 'selesai' and pesanan.created_at >= CURRENT_DATE AND pesanan.created_at < CURRENT_DATE + INTERVAL '1 day'");
        return $this->db->resultSet();
    }

    
    public function getPesananDitolak(){
        $this->db->query("SELECT users.nama, pesanan.kode_order, pesanan.jenis_kertas, pesanan.jumlah_lembar,
        pesanan.total_biaya, pesanan.status, pesanan.metode_pembayaran, pesanan.bukti_pembayaran
        FROM {$this->table} 
        INNER JOIN users ON pesanan.user_id = users.id 
        WHERE pesanan.status = 'ditolak' and pesanan.created_at >= CURRENT_DATE AND pesanan.created_at < CURRENT_DATE + INTERVAL '1 day'");
        return $this->db->resultSet();
    }

    public function ubahStatus($kode_order, $status_baru){
        $query = "UPDATE {$this->table} SET status = :status::status_pesanan_enum WHERE kode_order = :kode_order";
        $this->db->query($query);
        $this->db->bind('status', $status_baru);
        $this->db->bind('kode_order', $kode_order);
        $this->db->execute();
        return $this->db->rowCount();
    }
}