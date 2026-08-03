<?php
class DashboardUser_model
{
    private $table = 'pesanan';
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function getPesananByUserId($user_id)
    {
        $this->db->query("SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY status asc");
        $this->db->bind('user_id', $user_id);
        return $this->db->resultSet();
    }

    public function getJumlahSelesaiByUserId($user_id)
    {
        $this->db->query("SELECT COUNT(*) as jumlah FROM {$this->table} WHERE user_id = :user_id AND status = 'selesai'");
        $this->db->bind('user_id', $user_id);
        $result = $this->db->single();
        return $result['jumlah'] ?? 0;
    }
}