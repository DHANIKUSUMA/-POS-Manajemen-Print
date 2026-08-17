<?php
class Pengeluaran_model {
    private $table = 'transaksi_kas';
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function tambahPengeluaran($data){
        $query = "INSERT INTO {$this->table} (tipe, kategori, keterangan, jumlah, tanggal) VALUES ('pengeluaran', :kategori, :keterangan, :jumlah, :tanggal)";
        $this->db->query($query);
        $this->db->bind('kategori', $data['kategori']);
        $this->db->bind('keterangan', $data['deskripsi']);
        $this->db->bind('jumlah', $data['jumlah']);
        $this->db->bind('tanggal', $data['tanggal']);
        $this->db->execute();
        return $this->db->rowCount();
    }


    public function getSemuaPengeluaran(){
        $this->db->query("SELECT * FROM {$this->table} WHERE tipe = 'pengeluaran' ORDER BY tanggal DESC, created_at DESC");
        return $this->db->resultSet();
    }

    public function getTotalPengeluaran(){
        $this->db->query("SELECT SUM(jumlah) as total FROM {$this->table} WHERE tipe = 'pengeluaran'");
        $result = $this->db->single();
        return $result['total'] ?? 0;
    }
}