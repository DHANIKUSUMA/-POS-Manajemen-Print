<?php
class Login_model{
        private $table = 'users';
        private $db;

    public function __construct($db){
        $this->db = $db;
    }

    public function cekLogin($email, $password)
    {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE email = :email AND status = 'aktif'";

        $this->db->query($query);

        $this->db->bind('email', $email);

        $user = $this->db->single();

        if($user){

            if(password_verify($password, $user['password'])){

                return $user;

            } else {

                return false;
            }

        } else {

            return false;
        }
    }

}