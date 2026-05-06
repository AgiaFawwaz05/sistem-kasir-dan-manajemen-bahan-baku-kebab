<?php
require_once 'Database.php';

class Menu extends Database {
    private $table = 'menu';

    public function __construct() {
        parent::__construct();
    }

    // CRUD Methods
    public function getAllMenu($search = '') { // Diubah dari getAllBarang
        $sql = "SELECT * FROM {$this->table} WHERE is_archived = 0";

        if (!empty($search)) {
            $search = $this->escapeString($search);
            // Menyesuaikan pencarian ke kolom nama_menu
            $sql .= " AND (nama_menu LIKE '%{$search}%' OR kategori LIKE '%{$search}%')";
        }

        // Menggunakan kolom PRIMARY KEY yang benar: id_menu
        $sql .= " ORDER BY id_menu DESC";
        $result = $this->connection->query($sql);

        $menu = []; // Diubah dari $barang
        while ($row = $result->fetch_assoc()) {
            $menu[] = $row;
        }
        return $menu;
    }

    public function getMenuById($id) { // Diubah dari getBarangById
        $id = $this->escapeString($id);
        // Menggunakan kolom PRIMARY KEY yang benar: id_menu
        $sql = "SELECT * FROM {$this->table} WHERE id_menu = '{$id}' AND is_archived = 0";
        $result = $this->connection->query($sql);
        return $result->fetch_assoc();
    }

    public function createMenu($data) { // Diubah dari createBarang
        // Menyesuaikan kolom-kolom input data
        $nama_menu = $this->escapeString($data['nama_menu']);
        $kategori = $this->escapeString($data['kategori']);
        $harga = $this->escapeString($data['harga']);
        // Kolom yang ditambahkan: status dan gambar_menu
        $status = $this->escapeString($data['status'] ?? 'Tersedia'); // Beri nilai default jika tidak ada
        $gambar_menu = $this->escapeString($data['gambar_menu'] ?? ''); // Beri nilai default jika tidak ada

        // Menyesuaikan kolom-kolom di INSERT query
        $sql = "INSERT INTO {$this->table} (nama_menu, kategori, harga, status, gambar_menu)
                VALUES ('{$nama_menu}', '{$kategori}', '{$harga}', '{$status}', '{$gambar_menu}')";

        if ($this->connection->query($sql)) {
            return $this->connection->insert_id;
        }
        return false;
    }

    public function updateMenu($id, $data) { // Diubah dari updateBarang
        $id = $this->escapeString($id);
        // Menyesuaikan kolom-kolom input data
        $nama_menu = $this->escapeString($data['nama_menu']);
        $kategori = $this->escapeString($data['kategori']);
        $harga = $this->escapeString($data['harga']);
        $status = $this->escapeString($data['status'] ?? 'Tersedia');
        $gambar_menu = $this->escapeString($data['gambar_menu'] ?? '');

        // Menyesuaikan kolom-kolom di UPDATE query
        $sql = "UPDATE {$this->table} SET
                nama_menu = '{$nama_menu}',
                kategori = '{$kategori}',
                harga = '{$harga}',
                status = '{$status}',
                gambar_menu = '{$gambar_menu}'
                WHERE id_menu = '{$id}'";

        return $this->connection->query($sql);
    }

    public function archiveMenu($id) {
        $id = $this->escapeString($id);
        $sql = "UPDATE {$this->table} SET is_archived = 1 WHERE id_menu = '{$id}'";
        return $this->connection->query($sql);
    }

    /**
     * Get all unique categories from menu table
     * @return array
     */
    // Get menu by kategori
    public function getMenuByKategori($kategori = '') {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'Tersedia' AND is_archived = 0";

        if (!empty($kategori)) {
            $kategori = $this->escapeString($kategori);
            $sql .= " AND kategori = '{$kategori}'";
        }

        $sql .= " ORDER BY nama_menu ASC";
        $result = $this->connection->query($sql);

        $menu = [];
        while ($row = $result->fetch_assoc()) {
            $menu[] = $row;
        }
        return $menu;
    }

    // Get all unique kategori
    public function getAllKategori() {
        $sql = "SELECT DISTINCT kategori FROM {$this->table} WHERE kategori IS NOT NULL AND kategori != '' AND is_archived = 0 ORDER BY kategori ASC";
        $result = $this->connection->query($sql);

        $kategori = [];
        while ($row = $result->fetch_assoc()) {
            $kategori[] = $row['kategori'];
        }
        return $kategori;
    }

    // Get menu Tersedia untuk kasir (hanya yang status Tersedia dan stok bahan cukup)
    public function getMenuTersedia($search = '', $kategori = '') {
        $sql = "SELECT m.*, 
                       CASE 
                           WHEN MIN(b.stok_perkecil - r.jumlah_pemakaian) <= 0 THEN 1
                           ELSE 0
                       END AS out_of_stock
                FROM {$this->table} m
                LEFT JOIN resep_menu r ON m.id_menu = r.id_menu
                LEFT JOIN bahan_baku b ON r.id_bahan = b.id_bahan
                WHERE m.status = 'Tersedia' AND m.is_archived = 0";

        if (!empty($search)) {
            $search = $this->escapeString($search);
            $sql .= " AND (m.nama_menu LIKE '%{$search}%' OR m.kategori LIKE '%{$search}%')";
        }

        if (!empty($kategori)) {
            $kategori = $this->escapeString($kategori);
            $sql .= " AND m.kategori = '{$kategori}'";
        }

        $sql .= " GROUP BY m.id_menu
                  ORDER BY m.kategori ASC, m.nama_menu ASC";
        $result = $this->connection->query($sql);

        $menu = [];
        while ($row = $result->fetch_assoc()) {
            $menu[] = $row;
        }
        return $menu;
    }
    public function allWithResep($search = '', $kategori = '', $status = '')
        {
            $search = $this->escapeString($search);
            $sql = "
                SELECT m.*,
                GROUP_CONCAT(CONCAT(b.nama_bahan, ':', r.jumlah_pemakaian, ':', b.satuan_asli) SEPARATOR '|') AS resep
                FROM menu m
                LEFT JOIN resep_menu r ON m.id_menu = r.id_menu
                LEFT JOIN bahan_baku b ON r.id_bahan = b.id_bahan
                WHERE m.is_archived = 0
            ";

            if (!empty($search)) {
                $sql .= " AND (m.nama_menu LIKE '%{$search}%' OR m.kategori LIKE '%{$search}%')";
            }

            if (!empty($kategori)) {
                $kategori = $this->escapeString($kategori);
                $sql .= " AND m.kategori = '{$kategori}'";
            }

            if (!empty($status)) {
                $status = $this->escapeString($status);
                $sql .= " AND m.status = '{$status}'";
            }

            $sql .= " GROUP BY m.id_menu ORDER BY m.id_menu DESC";

            $result = $this->connection->query($sql);
            $menus = [];
            while ($row = $result->fetch_assoc()) {
                $menus[] = $row;
            }
            return $menus;
        }


}
?>
