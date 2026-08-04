<?php
class KelolaTarif_model{
    private $table = "tarif_print";
    private $db;

    public function __construct($db){
        $this->db = $db;

    }

    public function getTarif(){
        $this->db->query("SELECT * FROM {$this->table}");
        return $this->db->resultSet();
    }
}
?>