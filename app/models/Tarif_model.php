<?php
class Tarif_model {
    private $table = 'tarif_print';
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * Mengambil semua tarif yang aktif dari database.
     * @return array Associative array dengan format [ 'jenis_kertas' => harga ]
     */
    public function getTarifAktif() {
        $this->db->query("SELECT jenis_kertas, harga_perlembar FROM {$this->table} WHERE is_active = true");
        $results = $this->db->resultSet();

        $tarifs = [];
        foreach ($results as $row) {
            $tarifs[$row['jenis_kertas']] = (int)$row['harga_perlembar'];
        }
        return $tarifs;
    }
}