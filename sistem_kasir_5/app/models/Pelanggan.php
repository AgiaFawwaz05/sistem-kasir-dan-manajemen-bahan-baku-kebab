<?php
require_once 'Database.php';

class Pelanggan extends Database {
    private $table = 'pelanggan';
    
    public function __construct() {
        parent::__construct();
    }
    
    // CRUD Methods
    public function getAllPelanggan($search = '') {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        
        if (!empty($search)) {
            $search = $this->escapeString($search);
            $sql .= " AND (nama_pelanggan LIKE '%{$search}%' OR alamat LIKE '%{$search}%')";
        }
        
        $sql .= " ORDER BY id DESC";
        $result = $this->connection->query($sql);
        
        $pelanggan = [];
        while ($row = $result->fetch_assoc()) {
            $pelanggan[] = $row;
        }
        return $pelanggan;
    }
    
    public function getPelangganById($id) {
        $id = $this->escapeString($id);
        $sql = "SELECT * FROM {$this->table} WHERE id = '{$id}'";
        $result = $this->connection->query($sql);
        return $result->fetch_assoc();
    }
    
    public function createPelanggan($data) {
        $nama_pelanggan = $this->escapeString($data['nama_pelanggan']);
        $alamat = $this->escapeString($data['alamat']);
        $telepon = $this->escapeString($data['telepon']);
        
        $sql = "INSERT INTO {$this->table} (nama_pelanggan, alamat, telepon) 
                VALUES ('{$nama_pelanggan}', '{$alamat}', '{$telepon}')";
        
        return $this->connection->query($sql);
    }
    
    public function updatePelanggan($id, $data) {
        $nama_pelanggan = $this->escapeString($data['nama_pelanggan']);
        $alamat = $this->escapeString($data['alamat']);
        $telepon = $this->escapeString($data['telepon']);
        
        $sql = "UPDATE {$this->table} SET 
                nama_pelanggan = '{$nama_pelanggan}',
                alamat = '{$alamat}',
                telepon = '{$telepon}'
                WHERE id = '{$id}'";
        
        return $this->connection->query($sql);
    }
    
    public function deletePelanggan($id) {
        $id = $this->escapeString($id);
        $sql = "DELETE FROM {$this->table} WHERE id = '{$id}'";
        return $this->connection->query($sql);
    }
}
?>