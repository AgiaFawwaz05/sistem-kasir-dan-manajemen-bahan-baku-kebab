<?php
require_once 'Database.php';

class Pesanan extends Database {
    private $table = 'data_pesanan';

    public function __construct() {
        parent::__construct();
    }

    // Generate kode unik untuk pesanan (CS001, CS002, dll)
    private function generateKodePesanan() {
        // Gunakan integer autoincrement manual (kompatibel dengan kolom INT)
        $sql = "SELECT MAX(id_pesanan) AS max_id FROM {$this->table}";
        $result = $this->connection->query($sql);
        $row = $result ? $result->fetch_assoc() : null;
        $max = isset($row['max_id']) ? intval($row['max_id']) : 0;
        return $max + 1;
    }

    // Create pesanan baru dan return id_pesanan (kode unik)
    // Create pesanan baru dan return id_pesanan (kode unik)
    public function createPesanan($items, $nama_pemesan = '') {
        // Generate kode numerik
        $kode_pesanan = $this->generateKodePesanan();
        $detailPemesan = $this->escapeString($nama_pemesan);

        // Insert item pertama
        $firstItem = $items[0];
        $id_menu = $this->escapeString($firstItem['id_menu']);
        $jumlah = intval($firstItem['qty']);
        $diskon = intval($firstItem['diskon'] ?? 0);

        $sql = "INSERT INTO {$this->table} (id_pesanan, id_menu, jumlah, detail, diskon)
                VALUES ('{$kode_pesanan}', '{$id_menu}', '{$jumlah}', '{$detailPemesan}', '{$diskon}')";

        if ($this->connection->query($sql)) {

            // Insert item lainnya dengan id_pesanan yang sama
            for ($i = 1; $i < count($items); $i++) {
                $item = $items[$i];
                $id_menu = $this->escapeString($item['id_menu']);
                $jumlah = intval($item['qty']);
                $diskon = intval($item['diskon'] ?? 0);

                $sql = "INSERT INTO {$this->table} (id_pesanan, id_menu, jumlah, detail, diskon)
                        VALUES ('{$kode_pesanan}', '{$id_menu}', '{$jumlah}', '', '{$diskon}')";
                $this->connection->query($sql);
            }

            // =============================
            //   PENGURANGAN STOK BAHAN BAKU
            // =============================
            require_once 'app/models/ResepMenu.php';
            require_once 'app/models/BahanBaku.php';

            $resepModel = new ResepMenu();
            $bahanModel = new BahanBaku();

            // Loop item yang dipesan
            foreach ($items as $item) {

                $id_menu = intval($item['id_menu']);
                $qty     = intval($item['qty']);

                // Ambil resep menu ini
                $resepList = $resepModel->getByMenu($id_menu);

                foreach ($resepList as $r) {
                    $id_bahan = intval($r['id_bahan']);
                    $pakai_per_porsi = floatval($r['jumlah_pemakaian']);

                    // Hitung total pemakaian bahan
                    $total_pakai = $pakai_per_porsi * $qty;

                    // Kurangi stok bahan
                    $bahanModel->reduceStock($id_bahan, $total_pakai);
                }
            }

            return $kode_pesanan;
        }

        return false;
    }


    // Get nama pemesan disimpan di kolom detail (baris pertama)
    public function getNamaPemesan($id_pesanan) {
        $id_pesanan = $this->escapeString($id_pesanan);
        $sql = "SELECT detail FROM {$this->table} WHERE id_pesanan = '{$id_pesanan}' ORDER BY date_time ASC LIMIT 1";
        $result = $this->connection->query($sql);
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['detail'] ?? '';
        }
        return '';
    }

    // Get pesanan by id
    public function getPesananById($id_pesanan) {
        $id_pesanan = $this->escapeString($id_pesanan);
        $sql = "SELECT * FROM {$this->table} WHERE id_pesanan = '{$id_pesanan}'";
        $result = $this->connection->query($sql);

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
        return $items;
    }

    // Get all pesanan
    public function getAllPesanan() {
        $sql = "SELECT id_pesanan, COUNT(*) as item_count, SUM(jumlah) as total_qty,
                SUM(diskon) as total_diskon, MIN(date_time) as date_time
                FROM {$this->table}
                GROUP BY id_pesanan
                ORDER BY date_time DESC";
        $result = $this->connection->query($sql);

        $pesanan = [];
        while ($row = $result->fetch_assoc()) {
            $pesanan[] = $row;
        }
        return $pesanan;
    }

    // Get produk terlaris berdasarkan jumlah pembelian
    public function getProdukTerlaris($limit = 3) {
        $limit = intval($limit);
        $sql = "SELECT dp.id_menu, m.nama_menu, m.gambar_menu, SUM(dp.jumlah) as total_terjual
                FROM {$this->table} dp
                INNER JOIN menu m ON dp.id_menu = m.id_menu
                GROUP BY dp.id_menu, m.nama_menu, m.gambar_menu
                ORDER BY total_terjual DESC
                LIMIT {$limit}";
        $result = $this->connection->query($sql);

        $produk = [];
        while ($row = $result->fetch_assoc()) {
            $produk[] = $row;
        }
        return $produk;
    }

    /**
     * Ambil penjualan per rentang tanggal lengkap dengan menu & pembayaran.
     */
    public function getPenjualanRange($startDate, $endDate) {
        $sql = "SELECT 
                    dp.*,
                    m.id_menu,
                    m.nama_menu,
                    m.harga AS harga_menu,
                    (dp.jumlah * m.harga - IFNULL(dp.diskon,0)) AS total_item,
                    pb.id_pembayaran,
                    pb.metode_pembayaran,
                    pb.status AS status_bayar,
                    pb.date_time AS tgl_bayar,
                    (
                        SELECT SUM(dp2.jumlah * m2.harga - IFNULL(dp2.diskon,0))
                        FROM {$this->table} dp2
                        INNER JOIN menu m2 ON dp2.id_menu = m2.id_menu
                        WHERE dp2.id_pesanan = dp.id_pesanan
                    ) AS total_transaksi
                FROM {$this->table} dp
                INNER JOIN menu m ON dp.id_menu = m.id_menu
                LEFT JOIN pembayaran pb ON pb.id_pesanan = dp.id_pesanan
                WHERE dp.date_time BETWEEN ? AND ?
                ORDER BY dp.date_time DESC, dp.id_pesanan DESC";
        $stmt = $this->connection->prepare($sql);
        $stmt->bind_param("ss", $startDate, $endDate);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
