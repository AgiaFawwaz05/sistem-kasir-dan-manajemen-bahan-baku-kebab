<?php
require_once 'Database.php';

class BahanBaku extends Database {

    private $table = 'bahan_baku';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ambil semua data bahan baku
     */

    // models/BahanBaku.php

// ...

public function getAllBahanBaku($search = '') {
        // Subquery untuk mendapatkan ID pembelian terbaru untuk setiap id_bahan
        $subquery = "
            SELECT
                p1.id_pembelian, p1.id_bahan, p1.jumlah_beli, p1.harga as harga_satuan,
                p1.total_harga, p1.tgl_beli
            FROM pembelian_bahanbaku p1
            INNER JOIN (
                SELECT id_bahan, MAX(id_pembelian) as max_id
                FROM pembelian_bahanbaku
                GROUP BY id_bahan
            ) p2 ON p1.id_bahan = p2.id_bahan AND p1.id_pembelian = p2.max_id
        ";


        $sql = "
            SELECT
                b.*,
                p.jumlah_beli, p.harga_satuan, p.total_harga, p.tgl_beli
            FROM $this->table b
            LEFT JOIN ($subquery) p ON b.id_bahan = p.id_bahan
        ";

        // Bagian WHERE dan ORDER BY
        if ($search != '') {
            $sql .= " WHERE b.nama_bahan LIKE ? ";
        }
        // Urutkan ASC agar data baru tampil di bagian bawah
        $sql .= " ORDER BY b.id_bahan ASC";

        $stmt = $this->connection->prepare($sql);

        if ($search != '') {
            $search_param = "%$search%";
            $stmt->bind_param("s", $search_param);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Tambah data bahan baku
     */
    public function createBahanBaku($data) {

        $sql = "
            INSERT INTO $this->table
            (nama_bahan, stok_satuan_asli, satuan_asli, stok_perkecil, tgl_masuk)
            VALUES (?, ?, ?, ?, ?)
        ";

        $stmt = $this->connection->prepare($sql);

        $stmt->bind_param(
            "sssss",
            $data['nama_bahan'],
            $data['stok_satuan_asli'],
            $data['satuan_asli'],
            $data['stok_perkecil'],
            $data['tgl_masuk']
        );

        $stmt->execute();

        return $this->connection->insert_id;
    }

    /**
     * Ambil bahan baku berdasarkan ID
     */
    public function getBahanBakuById($id) {

        $sql = "SELECT * FROM $this->table WHERE id_bahan = ?";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function getBahanBakuByName($name) {
        $sql = "SELECT * FROM $this->table WHERE nama_bahan = ? LIMIT 1";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("s", $name);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    /**
     * Update data bahan baku
     */
    public function updateBahanBaku($id, $data) {

        $sql = "
            UPDATE $this->table SET
                nama_bahan = ?,
                stok_satuan_asli = ?,
                satuan_asli = ?,
                stok_perkecil = ?
            WHERE id_bahan = ?
        ";

        $stmt = $this->connection->prepare($sql);

        $stmt->bind_param(
            "sisis",
            $data['nama_bahan'],
            $data['stok_satuan_asli'],
            $data['satuan_asli'],
            $data['stok_perkecil'],
            $id
        );

          if (!$stmt->execute()) {
            die("Update gagal: " . $stmt->error);
        }

        return true;
    }

    /**
     * Kurangi stok konversi dan hitung ulang stok satuan asli (jika mungkin).
     */
    public function reduceStock($id_bahan, $qty_konversi) {
        $id_bahan = intval($id_bahan);
        $qty_konversi = floatval($qty_konversi);
        if ($qty_konversi <= 0) {
            return true;
        }

        $current = $this->getBahanBakuById($id_bahan);
        if (!$current) {
            return false;
        }

        $stok_perkecil = max(($current['stok_perkecil'] ?? 0) - $qty_konversi, 0);
        $factor = 1;
        if (!empty($current['stok_satuan_asli']) && floatval($current['stok_satuan_asli']) > 0) {
            $factor = floatval($current['stok_perkecil']) / floatval($current['stok_satuan_asli']);
        }
        $stok_satuan_asli = $factor > 0 ? $stok_perkecil / $factor : ($current['stok_satuan_asli'] ?? 0);

        $stmt = $this->connection->prepare(
            "UPDATE {$this->table} SET stok_perkecil = ?, stok_satuan_asli = ? WHERE id_bahan = ?"
        );
        $stmt->bind_param("ddi", $stok_perkecil, $stok_satuan_asli, $id_bahan);
        return $stmt->execute();
    }

    /**
     * Tambah stok berdasarkan kuantitas satuan terkecil.
     */
    public function addStock($id_bahan, $qty_konversi) {
        $id_bahan = intval($id_bahan);
        $qty_konversi = floatval($qty_konversi);
        if ($qty_konversi <= 0) {
            return true;
        }

        $current = $this->getBahanBakuById($id_bahan);
        if (!$current) {
            return false;
        }

        // Hitung stok baru dalam satuan terkecil
        $stok_perkecil = ($current['stok_perkecil'] ?? 0) + $qty_konversi;

        // Hitung faktor konversi
        $factor = 1;
        if (!empty($current['stok_satuan_asli']) && floatval($current['stok_satuan_asli']) > 0 && floatval($current['stok_perkecil']) > 0) {
            // Gunakan rasio yang ada jika memungkinkan, untuk menangani konversi non-standar (misal: 1 box = 15 pcs)
            $factor = floatval($current['stok_perkecil']) / floatval($current['stok_satuan_asli']);
        } elseif (!empty($current['stok_satuan_asli'])) {
            // Jika stok perkecil 0, coba tebak faktor dari satuan
            $satuan = strtolower($current['satuan_asli']);
            if ($satuan === 'kg') $factor = 1000;
            elseif ($satuan === 'l' || $satuan === 'liter') $factor = 1000;
            // Untuk 'box', faktornya dinamis, jadi jika tidak ada rasio, kita tidak bisa menebak dengan akurat. default 1.
        }

        // Hitung stok satuan asli baru dari stok perkecil yang baru
        $stok_satuan_asli = $factor > 0 ? $stok_perkecil / $factor : ($current['stok_satuan_asli'] ?? 0);

        $stmt = $this->connection->prepare(
            "UPDATE {$this->table} SET stok_perkecil = ?, stok_satuan_asli = ? WHERE id_bahan = ?"
        );
        $stmt->bind_param("ddi", $stok_perkecil, $stok_satuan_asli, $id_bahan);
        return $stmt->execute();
    }

    /**
     * Cek apakah stok bahan kritis (habis / hampir habis).
     */
    public function isOutOfStock($id_bahan, $thresholdPerkecil = 0) {
        $bahan = $this->getBahanBakuById($id_bahan);
        if (!$bahan) {
            return false;
        }
        return floatval($bahan['stok_perkecil']) <= floatval($thresholdPerkecil);
    }

    public function deleteBahanBaku($id_bahan) {
        $stmt = $this->connection->prepare("DELETE FROM $this->table WHERE id_bahan = ?");
        // ...
        $stmt->bind_param("i", $id_bahan);
        return $stmt->execute();
    }
}
?>
