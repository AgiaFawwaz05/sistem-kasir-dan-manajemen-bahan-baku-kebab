<?php
require_once 'Database.php';

class Pembayaran extends Database {
    private $table = 'pembayaran';
    
    public function __construct() {
        parent::__construct();
    }
    
    // Generate kode numerik (kompatibel dengan kolom INT)
    private function generateKodePembayaran() {
        $sql = "SELECT MAX(id_pembayaran) AS max_id FROM {$this->table}";
        $result = $this->connection->query($sql);
        $row = $result ? $result->fetch_assoc() : null;
        $max = isset($row['max_id']) ? intval($row['max_id']) : 0;
        return $max + 1;
    }
    
    /**
     * Pastikan kolom total_transaksi ada (untuk instalasi lama).
     */
    private function ensureTotalTransaksiColumn() {
        $checkSql = "SHOW COLUMNS FROM {$this->table} LIKE 'total_transaksi'";
        $result = $this->connection->query($checkSql);
        if ($result && $result->num_rows === 0) {
            $alterSql = "ALTER TABLE {$this->table} 
                         ADD COLUMN total_transaksi INT(11) NOT NULL DEFAULT 0 AFTER id_pesanan";
            $this->connection->query($alterSql);
        }
    }
    
    // Create pembayaran baru
    public function createPembayaran($id_pesanan, $metode_pembayaran, $status = 'belum', $total_transaksi = 0) {
        // Safeguard jika kolom belum ada
        $this->ensureTotalTransaksiColumn();

        $id_pesanan = $this->escapeString($id_pesanan);
        $metode_pembayaran = $this->escapeString($metode_pembayaran);
        $status = $this->escapeString($status);
        $total_transaksi = max(0, intval($total_transaksi)); // hindari nilai minus
        
        // Generate kode unik
        $kode_pembayaran = $this->generateKodePembayaran();
        
        $sql = "INSERT INTO {$this->table} (id_pembayaran, id_pesanan, metode_pembayaran, status, total_transaksi) 
                VALUES ('{$kode_pembayaran}', '{$id_pesanan}', '{$metode_pembayaran}', '{$status}', '{$total_transaksi}')";
        
        if ($this->connection->query($sql)) {
            return $kode_pembayaran;
        }
        
        // Log error untuk debugging bila insert gagal
        error_log("Gagal insert pembayaran: " . ($this->connection->error ?? 'unknown error'));
        return false;
    }
    
    // Get all pembayaran dengan join pesanan (opsional filter id_pesanan / nama pemesan)
    public function getAllPembayaran($search = '') {
        $sql = "SELECT p.*, 
                (SELECT COUNT(*) FROM data_pesanan dp WHERE dp.id_pesanan = p.id_pesanan) as item_count,
                (SELECT MIN(date_time) FROM data_pesanan dp WHERE dp.id_pesanan = p.id_pesanan) as pesanan_date,
                (SELECT detail FROM data_pesanan dp WHERE dp.id_pesanan = p.id_pesanan ORDER BY dp.date_time ASC LIMIT 1) as nama_pemesan
                FROM {$this->table} p";
        
        if (!empty($search)) {
            $search = $this->escapeString($search);
            $sql .= " WHERE (
                p.id_pesanan LIKE '%{$search}%' OR
                EXISTS (
                    SELECT 1 FROM data_pesanan dp2 
                    WHERE dp2.id_pesanan = p.id_pesanan 
                    AND dp2.detail LIKE '%{$search}%'
                )
            )";
        }
        
        $sql .= " ORDER BY p.date_time DESC";
        $result = $this->connection->query($sql);
        
        $pembayaran = [];
        while ($row = $result->fetch_assoc()) {
            $pembayaran[] = $row;
        }
        return $pembayaran;
    }
    
    // Get pembayaran by id (support both int and string kode)
    public function getPembayaranById($id_pembayaran) {
        $id_pembayaran = $this->escapeString($id_pembayaran);
        $sql = "SELECT p.*, 
                (SELECT detail FROM data_pesanan dp WHERE dp.id_pesanan = p.id_pesanan ORDER BY dp.date_time ASC LIMIT 1) as nama_pemesan
                FROM {$this->table} p
                WHERE p.id_pembayaran = '{$id_pembayaran}'";
        $result = $this->connection->query($sql);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    // Update status pembayaran
    public function updateStatus($id_pembayaran, $status) {
        $id_pembayaran = $this->escapeString($id_pembayaran);
        $status = $this->escapeString($status);
        
        $sql = "UPDATE {$this->table} SET status = '{$status}' 
                WHERE id_pembayaran = '{$id_pembayaran}'";
        
        return $this->connection->query($sql);
    }
    
    // Get pembayaran by id_pesanan
    public function getPembayaranByPesanan($id_pesanan) {
        $id_pesanan = $this->escapeString($id_pesanan);
        $sql = "SELECT * FROM {$this->table} WHERE id_pesanan = '{$id_pesanan}'";
        $result = $this->connection->query($sql);
        return $result->fetch_assoc();
    }
}
?>

