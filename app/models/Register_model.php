<?php
class Register_model{
        private $table = 'users';
        private $db;

    public function __construct($db){
        $this->db = $db;
    }

public function tambahDataUsers($data){

        if($this->cekEmail($data['email']) !== false){
            return -1;
        }

        if (strlen($data['password']) < 8) {
            return -3;
        }

        $query = "INSERT INTO " . $this->table . " (nama, email, password, role, status)
                VALUES
                (:nama, :email, :password, :role, :status)";

        $this->db->query($query);

        $this->db->bind('nama', $data['nama']);
        $this->db->bind('email', $data['email']);
        $password = password_hash($data['password'], PASSWORD_DEFAULT);
        $this->db->bind('password', $password);
        $this->db->bind('role', "user");
        $this->db->bind('status', 'aktif'); // Secara eksplisit mengatur status
        $this->db->execute();

        return $this->db->rowCount();
    }
    public function cekEmail($email)
    {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email";
        $this->db->query($query);
        $this->db->bind('email', $email);
        return $this->db->single();
    }
}