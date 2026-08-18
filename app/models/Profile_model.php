<?php
class Profile_model
{
    private $table = 'users';
    private $db;

    public function __construct($db)
    {
        $this->db = $db;
    }

    public function getUserById($id)
    {
        $this->db->query("SELECT id, nama, email, role FROM {$this->table} WHERE id = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function updateUser($data, $userId)
    {
        try {
            // 1. Update informasi dasar (nama, email)
            $query = "UPDATE {$this->table} SET nama = :nama, email = :email WHERE id = :id";
            $this->db->query($query);
            $this->db->bind('nama', $data['nama']);
            $this->db->bind('email', $data['email']);
            $this->db->bind('id', $userId);
            $this->db->execute();

            // 2. Update password jika diisi
            if (!empty($data['password_baru']) && !empty($data['konfirmasi_password'])) {
                if (strlen($data['password_baru']) < 8) {
                    return ['status' => 'error', 'message' => 'Password baru harus minimal 8 karakter.'];
                }
                if ($data['password_baru'] !== $data['konfirmasi_password']) {
                    return ['status' => 'error', 'message' => 'Konfirmasi password tidak cocok.'];
                }

                $hashedPassword = password_hash($data['password_baru'], PASSWORD_DEFAULT);
                $queryPass = "UPDATE {$this->table} SET password = :password WHERE id = :id";
                $this->db->query($queryPass);
                $this->db->bind('password', $hashedPassword);
                $this->db->bind('id', $userId);
                $this->db->execute();
            }

            return ['status' => 'success'];
        } catch (PDOException $e) {
            // Cek jika error karena email duplikat (kode error 23505 untuk PostgreSQL)
            if ($e->getCode() == '23505') {
                return ['status' => 'error', 'message' => 'Email tersebut sudah digunakan oleh akun lain.'];
            }
            // Log error lain untuk debugging
            error_log('Update Profile Error: ' . $e->getMessage());
            return ['status' => 'error', 'message' => 'Terjadi kesalahan pada database.'];
        }
    }
}