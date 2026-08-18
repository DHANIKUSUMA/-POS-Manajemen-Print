<?php
class Laporan_model {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Mengambil ringkasan keuangan (pemasukan, pengeluaran, laba) berdasarkan rentang tanggal.
     */
    public function getSummaryByDateRange($tanggal_awal, $tanggal_akhir) {
        // Menggabungkan query untuk efisiensi
        $query = "
            SELECT 
                (SELECT SUM(total_biaya) FROM pesanan WHERE status = 'selesai' AND DATE(created_at) BETWEEN :tgl_awal_pemasukan AND :tgl_akhir_pemasukan) as total_pemasukan,
                (SELECT SUM(jumlah) FROM transaksi_kas WHERE tipe = 'pengeluaran' AND tanggal BETWEEN :tgl_awal_pengeluaran AND :tgl_akhir_pengeluaran) as total_pengeluaran
        ";
        $this->db->query($query);
        $this->db->bind('tgl_awal_pemasukan', $tanggal_awal);
        $this->db->bind('tgl_akhir_pemasukan', $tanggal_akhir);
        $this->db->bind('tgl_awal_pengeluaran', $tanggal_awal);
        $this->db->bind('tgl_akhir_pengeluaran', $tanggal_akhir);
        $summary = $this->db->single();
        $total_pemasukan = $summary['total_pemasukan'] ?? 0;
        $total_pengeluaran = $summary['total_pengeluaran'] ?? 0;
        return [
            'total_pemasukan' => $total_pemasukan,
            'total_pengeluaran' => $total_pengeluaran,
            'laba_rugi' => $total_pemasukan - $total_pengeluaran
        ];
    }

    /**
     * Mengambil daftar semua transaksi (pemasukan dan pengeluaran) dalam rentang tanggal.
     */
    public function getTransaksiByDateRange($tanggal_awal, $tanggal_akhir) {
        $query = "
            (SELECT created_at as tanggal, kode_order as keterangan, total_biaya as jumlah, 'pemasukan' as tipe
             FROM pesanan
             WHERE status = 'selesai' AND DATE(created_at) BETWEEN :tgl_awal_pemasukan AND :tgl_akhir_pemasukan)
            UNION ALL
            (SELECT tanggal, keterangan, jumlah, 'pengeluaran' as tipe
             FROM transaksi_kas
             WHERE tipe = 'pengeluaran' AND tanggal BETWEEN :tgl_awal_pengeluaran AND :tgl_akhir_pengeluaran)
            ORDER BY tanggal DESC";

        $this->db->query($query);
        $this->db->bind('tgl_awal_pemasukan', $tanggal_awal);
        $this->db->bind('tgl_akhir_pemasukan', $tanggal_akhir);
        $this->db->bind('tgl_awal_pengeluaran', $tanggal_awal);
        $this->db->bind('tgl_akhir_pengeluaran', $tanggal_akhir);

        return $this->db->resultSet();
    }
}
