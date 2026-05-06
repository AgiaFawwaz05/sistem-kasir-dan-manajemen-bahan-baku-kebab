<?php
require_once 'Database.php';

class ResepMenu extends Database {
    private $table = 'resep_menu';

    public function __construct() {
        parent::__construct();
    }

    /**
     * Ambil daftar bahan untuk satu menu.
     */
    public function getByMenu($id_menu) {
        $id_menu = $this->escapeString($id_menu);

        $sql = "SELECT r.*, b.nama_bahan, b.stok_perkecil, b.satuan_asli
                FROM {$this->table} r
                INNER JOIN bahan_baku b ON r.id_bahan = b.id_bahan
                WHERE r.id_menu = '{$id_menu}'";

        $result = $this->connection->query($sql);
        $rows   = [];

        while ($row = $result->fetch_assoc()) {
            $row['jumlah_pemakaian'] = floatval($row['jumlah_pemakaian']);
            $rows[] = $row;
        }
        return $rows;
    }

    /**
     * Simpan ulang resep untuk menu.
     */
    public function saveForMenu($id_menu, array $items) {
        $id_menu = $this->escapeString($id_menu);

        // Hapus resep lama
        $this->deleteByMenu($id_menu);

        if (empty($items)) {
            return true;
        }

        $stmt = $this->connection->prepare(
            "INSERT INTO {$this->table} (id_menu, id_bahan, jumlah_pemakaian)
             VALUES (?, ?, ?)"
        );

        if (!$stmt) {
            return false;
        }

        foreach ($items as $item) {
            $id_bahan = intval($item['id_bahan']);
            $qty = floatval($item['jumlah_pemakaian']);

            // Disimpan dalam satuan terkecil (stok_perkecil)
            $stmt->bind_param("iid", $id_menu, $id_bahan, $qty);

            if (!$stmt->execute()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Hapus resep berdasarkan menu.
     */
    public function deleteByMenu($id_menu) {
        $id_menu = $this->escapeString($id_menu);
        $sql = "DELETE FROM {$this->table} WHERE id_menu = '{$id_menu}'";
        return $this->connection->query($sql);
    }

    /**
     * Hapus resep berdasarkan bahan.
     */
    public function deleteByBahan($id_bahan) {
        $id_bahan = $this->escapeString($id_bahan);
        $sql = "DELETE FROM {$this->table} WHERE id_bahan = '{$id_bahan}'";
        return $this->connection->query($sql);
    }
}
