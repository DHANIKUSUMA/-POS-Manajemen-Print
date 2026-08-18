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

    public function getPesananByKodeOrder($kode_order) {
        $this->db->query("SELECT id, total_biaya, kode_order, created_at, user_id FROM {$this->table} WHERE kode_order = :kode_order");
        $this->db->bind('kode_order', $kode_order);
        return $this->db->single();
    }

    public function ubahStatus($kode_order, $status_baru){
        // Ambil detail pesanan sebelum mengubah status
        $pesanan_data = $this->getPesananByKodeOrder($kode_order);

        if (!$pesanan_data) {
            return 0; // Pesanan tidak ditemukan
        }

        $query = "UPDATE {$this->table} SET status = :status::status_pesanan_enum WHERE kode_order = :kode_order";
        $this->db->query($query);
        $this->db->bind('status', $status_baru);
        $this->db->bind('kode_order', $kode_order);
        $this->db->execute();
        $rowCount = $this->db->rowCount();

        // Jika status berhasil diubah menjadi 'selesai', tambahkan entri ke transaksi_kas
        if ($rowCount > 0 && $status_baru === 'selesai') {
            $this->db->query("INSERT INTO transaksi_kas (tipe, kategori, keterangan, jumlah, tanggal, pesanan_id) VALUES (:tipe, :kategori, :keterangan, :jumlah, :tanggal, :pesanan_id)");
            $this->db->bind('tipe', 'pemasukan');
            $this->db->bind('kategori', 'Penjualan'); // Menambahkan nilai default untuk kolom kategori
            $this->db->bind('keterangan', 'Pemasukan dari pesanan ' . $pesanan_data['kode_order']);
            $this->db->bind('jumlah', $pesanan_data['total_biaya']);
            $this->db->bind('tanggal', date('Y-m-d', strtotime($pesanan_data['created_at']))); // Menggunakan tanggal pembuatan pesanan
            $this->db->bind('pesanan_id', $pesanan_data['id']);
            $this->db->execute();
        }

        return $rowCount;
    }
}