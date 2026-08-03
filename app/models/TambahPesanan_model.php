<?php

class TambahPesanan_model{
    private $table = 'pesanan';
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function prosesTambah($data, $files, $user_id){
    $buktiPembayaranUrl = null;

    if (isset($files['bukti_pembayaran']) && $files['bukti_pembayaran']['error'] === UPLOAD_ERR_OK) {
        $tmpFilePath = $files['bukti_pembayaran']['tmp_name'];
        $fileName = 'bukti_' . $user_id . '_' . time() . '_' . basename($files['bukti_pembayaran']['name']);

        $storage = new SupabaseStorage();
        $buktiPembayaranUrl = $storage->upload($tmpFilePath, $fileName, 'bukti-pembayaran');

        // ===== DEBUG 1: cek apakah upload berhasil =====
        var_dump('HASIL UPLOAD:', $buktiPembayaranUrl);

        if ($buktiPembayaranUrl === null) {
            die('BERHENTI DI SINI: upload ke storage gagal (lihat HASIL UPLOAD di atas)');
        }
    } else {
        var_dump('TIDAK ADA FILE DIUPLOAD, error code:', $files['bukti_pembayaran']['error'] ?? 'tidak ada input file');
    }

    // Ambil tarif dari database untuk memastikan konsistensi
    $tarif_model = new Tarif_model($this->db);
    $tarifs = $tarif_model->getTarifAktif();
    $harga_per_lembar = $tarifs[$data['jenis_kertas']] ?? 0; // Gunakan harga dari DB, default 0 jika tidak ditemukan

    $total_biaya = $data['jumlah_lembar'] * $harga_per_lembar;
    $data['status'] = 'diproses';

    $query = "INSERT INTO " . $this->table . "
    (
        user_id, kode_order, jumlah_lembar, jenis_kertas, harga_per_lembar,
        total_biaya, status, metode_pembayaran, bukti_pembayaran
    )
    VALUES
    (
        :user_id, :kode_order, :jumlah_lembar, :jenis_kertas, :harga_per_lembar,
        :total_biaya, :status, :metode_pembayaran, :bukti_pembayaran
    )";

    $kode_order = 'PL - ' . date('Ymd') . ' - ' . strtoupper(uniqid());
    $this->db->query($query);
    $this->db->bind('user_id', $user_id);
    $this->db->bind('kode_order', $kode_order);
    $this->db->bind('jumlah_lembar', $data['jumlah_lembar']);
    $this->db->bind('jenis_kertas', $data['jenis_kertas']);
    $this->db->bind('harga_per_lembar', $harga_per_lembar);
    $this->db->bind('total_biaya', $total_biaya);
    $this->db->bind('status', $data['status']);
    $this->db->bind('metode_pembayaran', $data['metode_pembayaran']);
    $this->db->bind('bukti_pembayaran', $buktiPembayaranUrl);

    try {
        $this->db->execute();
        var_dump('INSERT SUKSES, rowCount:', $this->db->rowCount());
    } catch (\PDOException $e) {
        die('ERROR PDO SAAT INSERT: ' . $e->getMessage());
    }

    return $this->db->rowCount();
}
}