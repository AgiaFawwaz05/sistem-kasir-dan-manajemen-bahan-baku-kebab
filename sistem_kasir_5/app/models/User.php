<?php
require_once 'Database.php';

class User extends Database {
    private $table = 'user';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Method untuk login
    // ⚠ PENTING: Metode ini memeriksa password secara langsung (plaintext)
    public function login($username, $password) {
        $username = $this->escapeString($username);
        $password_plain = $this->escapeString($password); // Escape password input
        
        // Query mencari user berdasarkan username DAN password (plaintext)
        $sql = "SELECT * FROM {$this->table} 
                WHERE username = '{$username}' AND password = '{$password_plain}'";
                
        $result = $this->connection->query($sql);
        
        if ($result->num_rows == 1) {
            // Login berhasil
            return $result->fetch_assoc();
        }
        return false;
    }
    
    // CRUD Methods
  public function getAll($search = null) {
        $sql = "SELECT id_user, username, password, role FROM " . $this->table;
        
        if ($search) { 
            // Escape string untuk pencarian
            $search_term = $this->escapeString("%" . $search . "%");
            $sql .= " WHERE username LIKE '{$search_term}'"; 
        }
        
        $sql .= " ORDER BY id_user ASC";
        
        // Eksekusi Query menggunakan koneksi mysqli
        $result = $this->connection->query($sql);
        
        $users = [];
        // Menggunakan method fetch_assoc() yang kompatibel dengan mysqli
        if ($result && $result->num_rows > 0) { 
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
        }
        return $users; // Mengembalikan array user
    }
    
    public function getById($id) {
        $id = $this->escapeString($id);

        $sql = "SELECT * FROM {$this->table} WHERE id_user = '{$id}'";
        $result = $this->connection->query($sql);

        return $result->fetch_assoc();
    }


    
    // ⚠ PENTING: Password disimpan dalam bentuk PLAINTEXT
    public function createUser($data) {
        $username = $this->escapeString($data['username']);
        $password = $this->escapeString($data['password']); // Simpan password TANPA hashing
        // Menggunakan 'role' sesuai dengan data yang dikirim dari Controller
        $role = $this->escapeString($data['role'] ?? 'user'); 

        // Query INSERT yang hanya menggunakan 3 kolom utama
        $sql = "INSERT INTO {$this->table} (username, password, role) 
                 VALUES ('{$username}', '{$password}', '{$role}')";
        
        return $this->connection->query($sql);
    }
    
    // ⚠ PENTING: Password diupdate dalam bentuk PLAINTEXT
    public function updateUser($id, $data) {
        $id = $this->escapeString($id);
        $username = $this->escapeString($data['username']);
        
        $set_parts = ["username = '{$username}'"];

        // Tambahkan role jika ada di data
        if (isset($data['role'])) {
            $role = $this->escapeString($data['role']);
            $set_parts[] = "role = '{$role}'";
        }

        // Cek jika ada password baru, simpan sebagai PLAINTEXT
        if (!empty($data['password'])) {
            $password_plain = $this->escapeString($data['password']);
            $set_parts[] = "password = '{$password_plain}'";
        }

        $set_clause = implode(', ', $set_parts);
        
        $sql = "UPDATE {$this->table} SET 
                {$set_clause}
                WHERE id_user = '{$id}'";
        
        return $this->connection->query($sql);
    }
    
    public function deleteUser($id) {
        $id = $this->escapeString($id);
        $sql = "DELETE FROM {$this->table} WHERE id_user = '{$id}'";
        return $this->connection->query($sql);
    }

    public function updateUsername($id, $usernameBaru) {
        $stmt = $this->connection->prepare("UPDATE user SET username = ? WHERE id_user = ?");
        $stmt->bind_param("si", $usernameBaru, $id);
        return $stmt->execute();
    }


    public function updatePassword($id, $passwordBaru) {
        $stmt = $this->connection->prepare("UPDATE user SET password = ? WHERE id_user = ?");
        $stmt->bind_param("si", $passwordBaru, $id);
        return $stmt->execute();
    }


}