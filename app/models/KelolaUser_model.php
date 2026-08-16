<?php
class KelolaUser_model{
    private $table = 'users';
    private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function getSemuaUsers(){
        $this->db->query("SELECT * from {$this->table} where role = 'user'");
        return $this->db->resultSet();
    }

    public function ubahStatus($id, $status){
        $query = "UPDATE {$this->table} SET status = :status WHERE id = :id";
        $this->db->query($query);
        $this->db->bind('status', $status);
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
         
}