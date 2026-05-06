<?php
require_once 'Controller.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/Pesanan.php';
require_once __DIR__ . '/../models/Pembayaran.php';
require_once __DIR__ . '/../models/ResepMenu.php';
require_once __DIR__ . '/../models/BahanBaku.php';

class KasirController extends Controller {

    private $menuModel;
    private $pesananModel;
    private $pembayaranModel;
    private $resepModel;
    private $bahanModel;

    public function __construct() {
        $this->checkLogin();
        if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'kasir') {
            // bukan kasir → redirect ke login atau halaman lain
            $_SESSION['error'] = "Anda tidak punya akses ke halaman kasir!";
            $this->redirect('index.php?page=login');
        }
        $this->menuModel = new Menu();
        $this->pesananModel = new Pesanan();
        $this->pembayaranModel = new Pembayaran();
        $this->resepModel = new ResepMenu();
        $this->bahanModel = new BahanBaku();

        // Initialize cart jika belum ada
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    public function index() {
        // tampilan dashboard kasir
        $this->view('menu/kasir/index');
    }

    public function pemesanan() {
        $search = $_GET['search'] ?? '';
        $kategori = $_GET['kategori'] ?? '';

        $menus = $this->menuModel->getMenuTersedia($search, $kategori);
        $kategoris = $this->menuModel->getAllKategori();
        $cart = $_SESSION['cart'] ?? [];

        $this->view('menu/kasir/pemesanan', [
            'menus' => $menus,
            'kategoris' => $kategoris,
            'cart' => $cart,
            'search' => $search,
            'kategori' => $kategori
        ]);
    }

    public function pembayaran() {
        $cart = $_SESSION['cart'] ?? [];

        // Calculate totals
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += ($item['harga'] * $item['qty']);
        }
        $diskon = intval($_GET['diskon'] ?? 0);
        $total = $subtotal - $diskon;

        // Check if there's a pending payment to process
        $id_pembayaran = $_GET['id_pembayaran'] ?? null;
        $pembayaran = null;
        if ($id_pembayaran) {
            $pembayaran = $this->pembayaranModel->getPembayaranById($id_pembayaran);
            if ($pembayaran && $pembayaran['status'] === 'belum') {
                // Load pesanan items
                $pesananItems = $this->pesananModel->getPesananById($pembayaran['id_pesanan']);
                $cart = [];
                $subtotal = 0;
                foreach ($pesananItems as $item) {
                    $menu = $this->menuModel->getMenuById($item['id_menu']);
                    if ($menu) {
                        $cart[] = [
                            'id_menu' => $item['id_menu'],
                            'nama_menu' => $menu['nama_menu'],
                            'gambar_menu' => $menu['gambar_menu'],
                            'harga' => $menu['harga'],
                            'qty' => $item['jumlah'],
                            'diskon' => $item['diskon'] ?? 0
                        ];
                        $subtotal += ($menu['harga'] * $item['jumlah']) - ($item['diskon'] ?? 0);
                    }
                }
                $total = $subtotal;
            }
        }

        $this->view('menu/kasir/pembayaran', [
            'cart' => $cart,
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total' => $total,
            'pembayaran' => $pembayaran
        ]);
    }

    // Proses pembayaran
    public function prosesPembayaran() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error'] = 'Invalid request method';
            $this->redirect('index.php?page=pembayaran');
        }

        $cart = $_SESSION['cart'] ?? [];
        if (empty($cart)) {
            $_SESSION['error'] = 'Keranjang kosong';
            $this->redirect('index.php?page=pembayaran');
        }

        $diskon = intval($_POST['diskon'] ?? 0);
        $metode_pembayaran = $_POST['metode_pembayaran'] ?? 'cash';
        // Convert 'cashless' to match database enum
        if ($metode_pembayaran === 'qris' || $metode_pembayaran === 'QRIS') {
            $metode_pembayaran = 'cashless';
        }
        $bayar_nanti = isset($_POST['bayar_nanti']) && $_POST['bayar_nanti'] === '1';
        $jumlah_bayar = intval($_POST['jumlah_bayar'] ?? 0);
        $nama_pemesan = trim($_POST['nama_pemesan'] ?? '');
        if ($nama_pemesan === '') {
            $_SESSION['error'] = 'Atas nama pemesan wajib diisi.';
            $this->redirect('index.php?page=pembayaran');
        }
        if (strlen($nama_pemesan) > 100) {
            $nama_pemesan = substr($nama_pemesan, 0, 100);
        }

        // Calculate totals
        $subtotal = 0;
        $items = [];
        foreach ($cart as $item) {
            $subtotal += ($item['harga'] * $item['qty']);
            $items[] = [
                'id_menu' => $item['id_menu'],
                'qty' => $item['qty'],
                'diskon' => 0 // Diskon per item bisa ditambahkan nanti
            ];
        }
        $total = $subtotal - $diskon;

        // Apply diskon to first item (or distribute as needed)
        if ($diskon > 0 && !empty($items)) {
            $items[0]['diskon'] = $diskon;
        }

        // Create pesanan dengan nama pemesan
        $id_pesanan = $this->pesananModel->createPesanan($items, $nama_pemesan);

        if (!$id_pesanan) {
            $_SESSION['error'] = 'Gagal membuat pesanan';
            $this->redirect('index.php?page=pembayaran');
        }

        // Kurangi stok HANYA jika bukan "bayar nanti"
        if (!$bayar_nanti) {
            self::reduceStockForOrder($items);
        }

        // Pastikan id_pesanan adalah integer
        $id_pesanan = intval($id_pesanan);

        // Create pembayaran, simpan total akhir (setelah diskon jika ada)
        $status = $bayar_nanti ? 'belum' : 'lunas';
        $id_pembayaran = $this->pembayaranModel->createPembayaran($id_pesanan, $metode_pembayaran, $status, $total);

        if (!$id_pembayaran) {
            // Log error untuk debugging
            error_log("Gagal membuat pembayaran. ID Pesanan: " . $id_pesanan . ", Metode: " . $metode_pembayaran . ", Status: " . $status);
            $_SESSION['error'] = 'Gagal membuat pembayaran. Silakan coba lagi.';
            $this->redirect('index.php?page=pembayaran');
        }

        // Clear cart
        $_SESSION['cart'] = [];

        $_SESSION['success'] = 'Pembayaran berhasil diproses!';
        $_SESSION['last_pembayaran_id'] = $id_pembayaran;
        $_SESSION['last_pesanan_id'] = $id_pesanan;
        $_SESSION['last_total'] = $total;
        $_SESSION['last_metode'] = $metode_pembayaran;
        $_SESSION['last_status'] = $status;
        $_SESSION['last_jumlah_bayar'] = $jumlah_bayar;
        $_SESSION['last_kembalian'] = $jumlah_bayar - $total;

        $this->redirect('index.php?page=pembayaran');
    }

    /**
     * Kurangi stok bahan baku berdasarkan resep menu dan jumlah yang dipesan.
     */
    private function reduceStockForOrder(array $items): void {
        foreach ($items as $item) {
            $resepList = $this->resepModel->getByMenu($item['id_menu']);
            foreach ($resepList as $r) {
                $qty = floatval($r['jumlah_pemakaian'] ?? 0) * intval($item['qty']);
                if ($qty > 0) {
                    $this->bahanModel->reduceStock($r['id_bahan'], $qty);
                }
            }
        }
    }

    // Riwayat pembayaran
    public function riwayatPembayaran() {
        $search = $_GET['search'] ?? '';
        $pembayaranList = $this->pembayaranModel->getAllPembayaran($search);
        $this->view('menu/kasir/riwayat_pembayaran', [
            'pembayaranList' => $pembayaranList,
            'search' => $search
        ]);
    }

    // Detail transaksi untuk modal riwayat pembayaran
    public function getDetailTransaksi() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $id_pembayaran = trim($_POST['id_pembayaran'] ?? '');
        if ($id_pembayaran === '') {
            echo json_encode(['success' => false, 'message' => 'ID pembayaran tidak valid']);
            exit;
        }

        $pembayaran = $this->pembayaranModel->getPembayaranById($id_pembayaran);
        if (!$pembayaran) {
            echo json_encode(['success' => false, 'message' => 'Pembayaran tidak ditemukan']);
            exit;
        }

        // Ambil detail pesanan
        $pesananItems = $this->pesananModel->getPesananById($pembayaran['id_pesanan']);
        if (empty($pesananItems)) {
            echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan']);
            exit;
        }

        $items = [];
        $total = 0;
        foreach ($pesananItems as $item) {
            $menu = $this->menuModel->getMenuById($item['id_menu']);
            if (!$menu) {
                // Skip item yang tidak ditemukan untuk menghindari error di UI
                continue;
            }

            $harga = intval($menu['harga']);
            $jumlah = intval($item['jumlah']);
            $diskon = intval($item['diskon'] ?? 0);
            $totalItem = ($harga * $jumlah) - $diskon;
            $total += $totalItem;

            $items[] = [
                'nama_menu' => $menu['nama_menu'],
                'jumlah' => $jumlah,
                'harga' => $harga,
                'diskon' => $diskon,
                'total' => $totalItem
            ];
        }

        echo json_encode([
            'success' => true,
            'id_pembayaran' => $pembayaran['id_pembayaran'],
            'id_pesanan' => $pembayaran['id_pesanan'],
            'nama_pemesan' => $this->pesananModel->getNamaPemesan($pembayaran['id_pesanan']),
            'metode_pembayaran' => $pembayaran['metode_pembayaran'],
            'status' => $pembayaran['status'],
            'items' => $items,
            'total' => $total
        ]);
        exit;
    }

    // Proses pembayaran untuk transaksi yang belum lunas
    public function prosesPembayaranLunas() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $id_pembayaran = $_POST['id_pembayaran'] ?? '';
        $id_pembayaran = trim($id_pembayaran);

        if (empty($id_pembayaran)) {
            echo json_encode(['success' => false, 'message' => 'ID pembayaran tidak valid']);
            exit;
        }

        $pembayaran = $this->pembayaranModel->getPembayaranById($id_pembayaran);

        if (!$pembayaran) {
            echo json_encode(['success' => false, 'message' => 'Pembayaran tidak ditemukan']);
            exit;
        }

        if ($pembayaran['status'] === 'lunas') {
            echo json_encode(['success' => false, 'message' => 'Transaksi sudah lunas']);
            exit;
        }

        // Update status menjadi lunas
        if ($this->pembayaranModel->updateStatus($id_pembayaran, 'lunas')) {
            echo json_encode(['success' => true, 'message' => 'Pembayaran berhasil dikonfirmasi']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengupdate status']);
        }
        exit;
    }

    // AJAX: Add item to cart
    public function addToCart() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $id_menu = $_POST['id_menu'] ?? null;
        $qty = intval($_POST['qty'] ?? 1);
        $ukuran = $_POST['ukuran'] ?? null;

        if (!$id_menu) {
            echo json_encode(['success' => false, 'message' => 'ID menu tidak valid']);
            exit;
        }

        $menu = $this->menuModel->getMenuById($id_menu);
        if (!$menu || strtolower($menu['status']) !== 'tersedia') {
            echo json_encode(['success' => false, 'message' => 'Menu tidak tersedia']);
            exit;
        }

        // Check if item already in cart
        $cartKey = $id_menu . ($ukuran ? '_' . $ukuran : '');

        if (isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$cartKey] = [
                'id_menu' => $id_menu,
                'nama_menu' => $menu['nama_menu'],
                'gambar_menu' => $menu['gambar_menu'],
                'harga' => $menu['harga'],
                'qty' => $qty,
                'ukuran' => $ukuran
            ];
        }

        echo json_encode([
            'success' => true,
            'message' => 'Item ditambahkan ke keranjang',
            'cart_count' => count($_SESSION['cart'])
        ]);
        exit;
    }

    // AJAX: Update cart item quantity
    public function updateCart() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $cartKey = $_POST['cart_key'] ?? null;
        $qty = intval($_POST['qty'] ?? 1);

        if (!$cartKey || !isset($_SESSION['cart'][$cartKey])) {
            echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan']);
            exit;
        }

        if ($qty <= 0) {
            unset($_SESSION['cart'][$cartKey]);
        } else {
            $_SESSION['cart'][$cartKey]['qty'] = $qty;
        }

        // Calculate totals
        $subtotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += ($item['harga'] * $item['qty']);
        }

        echo json_encode([
            'success' => true,
            'subtotal' => $subtotal,
            'total' => $subtotal
        ]);
        exit;
    }

    // AJAX: Remove item from cart
    public function removeFromCart() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $cartKey = $_POST['cart_key'] ?? null;

        if (!$cartKey || !isset($_SESSION['cart'][$cartKey])) {
            echo json_encode(['success' => false, 'message' => 'Item tidak ditemukan']);
            exit;
        }

        unset($_SESSION['cart'][$cartKey]);

        // Calculate totals
        $subtotal = 0;
        foreach ($_SESSION['cart'] as $item) {
            $subtotal += ($item['harga'] * $item['qty']);
        }

        echo json_encode([
            'success' => true,
            'message' => 'Item dihapus dari keranjang',
            'subtotal' => $subtotal,
            'total' => $subtotal
        ]);
        exit;
    }

    // AJAX: Clear cart
    public function clearCart() {
        header('Content-Type: application/json');

        $_SESSION['cart'] = [];

        echo json_encode([
            'success' => true,
            'message' => 'Keranjang dikosongkan'
        ]);
        exit;
    }

    // Hapus pembayaran dan pesanan
    public function deletePembayaran() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method']);
            exit;
        }

        $id_pembayaran = intval($_POST['id_pembayaran'] ?? 0);
        $id_pesanan = intval($_POST['id_pesanan'] ?? 0);

        if (!$id_pembayaran || !$id_pesanan) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
            exit;
        }

        // KEMBALIKAN STOK
        self::restockForOrder($id_pesanan);

        // Get connection
        $conn = $this->pembayaranModel->getConnection();

        // Hapus pembayaran
        $id_pembayaran_escaped = $conn->real_escape_string($id_pembayaran);
        $sqlPembayaran = "DELETE FROM pembayaran WHERE id_pembayaran = '{$id_pembayaran_escaped}'";
        $resultPembayaran = $conn->query($sqlPembayaran);

        // Hapus detail pesanan
        $id_pesanan_escaped = $conn->real_escape_string($id_pesanan);
        $sqlPesananDetail = "DELETE FROM detail_pesanan WHERE id_pesanan = '{$id_pesanan_escaped}'";
        $conn->query($sqlPesananDetail);

        // Hapus pesanan utama
        $sqlPesanan = "DELETE FROM data_pesanan WHERE id_pesanan = '{$id_pesanan_escaped}'";
        $resultPesanan = $conn->query($sqlPesanan);

        if ($resultPembayaran && $resultPesanan) {
            echo json_encode(['success' => true, 'message' => 'Transaksi berhasil dihapus dan stok telah dikembalikan.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus transaksi']);
        }
        exit;
    }

    /**
     * Kembalikan stok bahan baku dari pesanan yang dibatalkan.
     */
    private function restockForOrder(int $id_pesanan): void {
        $pesananItems = $this->pesananModel->getPesananById($id_pesanan);

        foreach ($pesananItems as $item) {
            $resepList = $this->resepModel->getByMenu($item['id_menu']);

            foreach ($resepList as $r) {
                $bahan = $this->bahanModel->getBahanBakuById($r['id_bahan']);
                if (!$bahan) continue;

                $qty_pemakaian = floatval($r['jumlah_pemakaian'] ?? 0);
                $unit_pemakaian = $r['satuan_pemakaian'] ?? '';
                $total_qty_pemakaian = $qty_pemakaian * intval($item['jumlah']);

                // Konversi jumlah pemakaian ke satuan terkecil
                $qty_in_smallest_unit = self::convertUnitToSmallest(
                    $total_qty_pemakaian,
                    $unit_pemakaian,
                    $bahan['satuan_asli']
                );

                if ($qty_in_smallest_unit > 0) {
                    $this->bahanModel->addStock($r['id_bahan'], $qty_in_smallest_unit);
                }
            }
        }
    }

    /**
     * Konversi kuantitas dari satuan resep ke satuan terkecil bahan baku.
     */
    private function convertUnitToSmallest(float $quantity, string $usedUnit, string $baseUnit): float {
        $usedUnit = strtolower($usedUnit);
        $baseUnit = strtolower($baseUnit);

        // Jika satuan yang dipakai sudah satuan terkecil, tidak perlu konversi
        $smallestUnits = ['gram', 'ml', 'pcs'];
        if (in_array($usedUnit, $smallestUnits)) {
            return $quantity;
        }

        // Jika satuan yang dipakai sama dengan satuan dasar (satuan besar)
        if ($usedUnit === $baseUnit) {
            if ($baseUnit === 'kg') return $quantity * 1000; // kg -> gram
            if ($baseUnit === 'l' || $baseUnit === 'liter') return $quantity * 1000; // liter -> ml
            // Untuk 'box', kita asumsikan resep dalam 'box' perlu dikonversi ke 'pcs'.
            // Namun, faktor konversi 'pcs' per 'box' tidak disimpan di resep.
            // Ini adalah limitasi. Untuk sekarang, kita anggap 1 box = 1 pcs jika tidak ada info lain.
            if ($baseUnit === 'box') return $quantity; // Asumsi 1:1 jika tidak ada info.
        }

        return $quantity; // fallback jika tidak ada aturan konversi
    }
}
