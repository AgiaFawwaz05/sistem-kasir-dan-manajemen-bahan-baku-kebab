<?php
// Include configuration first
require_once "config/database.php";

// Autoload controllers and models
spl_autoload_register(function($class) {
    if (file_exists("app/controllers/{$class}.php")) {
        require_once "app/controllers/{$class}.php";
    } elseif (file_exists("app/models/{$class}.php")) {
        require_once "app/models/{$class}.php";
    }
});

// Start session 
session_start();

// Routing
$page = isset($_GET['page']) ? $_GET['page'] : 'login';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$id = isset($_GET['id']) ? $_GET['id'] : null;

// Debug info
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    switch ($page) {
        case 'login':
            $controller = new AuthController();
            $controller->login();
            break;
            
        case 'logout':
            $controller = new AuthController();
            $controller->logout();
            break;
            
        case 'dashboard':
            $controller = new DashboardController();
            $controller->index();
            break;
            
        case 'bahan-baku':
            $controller = new BahanBakuController();
            if ($action == 'create') {
                $controller->create();
            } elseif ($action == 'edit' && $id) {
                $controller->edit($id);
            } elseif ($action == 'delete' && $id) {
                $controller->delete($id);
            } else {
                $controller->index();
            }
            break;

        case 'pembelian-bahan':
            $controller = new BahanBakuController();
            $controller->pembelian();
            break;

        case 'pelanggan':
            $controller = new PelangganController();
            if ($action == 'create') {
                $controller->create();
            } elseif ($action == 'edit' && $id) {
                $controller->edit($id);
            } elseif ($action == 'delete' && $id) {
                $controller->delete($id);
            } else {
                $controller->index();
            }
            break;

        case 'menu':
            $controller = new MenuController();
            if ($action === 'create') {
                $controller->create();
            } elseif ($action === 'edit' && $id) {
                $controller->edit($id);
            } elseif ($action === 'delete' && $id) {
                $controller->delete($id);
            } else {
                $controller->index();
            }
            break;

            if ($action == 'create') {
                // index.php?page=user&action=create
                $controller->create();
            } elseif ($action == 'edit' && $id) {
                // index.php?page=user&action=edit&id=X
                $controller->edit($id);
            } elseif ($action == 'delete' && $id) {
                // index.php?page=user&action=delete&id=X (untuk EKSEKUSI hapus)
                $controller->delete($id); 
            } elseif ($action == 'delete_list') {
                // index.php?page=user&action=delete_list (untuk MENAMPILKAN daftar hapus)
                $controller->deleteIndex(); // <-- INI HARUS TERPANGGIL
            } else {
                // Default: index.php?page=user atau index.php?page=user&action=index
                $controller->index(); // <-- Ini memanggil views/user/index.php
            }
            break;                                                              
            
            // index.php (di dalam switch($page))

            case 'user':
                $controller = new UserController();
                if ($action == 'create') {
                    $controller->create();
                } elseif ($action == 'edit' && $id) {
                    $controller->edit($id); // Action: edit DENGAN ID (Menampilkan Form Edit)
                } elseif ($action == 'edit') { // Action: edit TANPA ID (Tombol Sidebar)
                    $controller->editIndex(); // <-- Panggil mode daftar edit
                } elseif ($action == 'delete' && $id) {
                    $controller->delete($id);
                } elseif ($action == 'delete_list') {
                    $controller->deleteIndex();
                } elseif ($action === 'edit_username') {
                    $controller->editUsername($_GET['id']);
                } elseif ($action == 'edit_password') {
                    $controller->editPassword($_GET['id']);
                } else {
                    $controller->index(); // Default: Action index/view
                } 
                break;

        case 'pesanan':
        case 'pemesanan':
            $controller = new KasirController();
            $controller->pemesanan();
            break;

        case 'pembayaran':
            $controller = new KasirController();
            $controller->pembayaran();
            break;
            
        // AJAX endpoints for cart operations
        case 'addToCart':
            $controller = new KasirController();
            $controller->addToCart();
            break;
            
        case 'updateCart':
            $controller = new KasirController();
            $controller->updateCart();
            break;
            
        case 'removeFromCart':
            $controller = new KasirController();
            $controller->removeFromCart();
            break;
            
        case 'clearCart':
            $controller = new KasirController();
            $controller->clearCart();
            break;
            
        case 'prosesPembayaran':
            $controller = new KasirController();
            $controller->prosesPembayaran();
            break;
            
        case 'riwayat-pembayaran':
            $controller = new KasirController();
            $controller->riwayatPembayaran();
            break;
            
        case 'prosesPembayaranLunas':
            $controller = new KasirController();
            $controller->prosesPembayaranLunas();
            break;
            
        case 'deletePembayaran':
            $controller = new KasirController();
            $controller->deletePembayaran();
            break;
            
        case 'laporan':
            $controller = new LaporanController();
            if ($action === 'export') {
                $controller->export();
            } else {
                $controller->index();
            }
            break;
            
        case 'getDetailTransaksi':
            $controller = new KasirController();
            $controller->getDetailTransaksi();
            break;
            
        default:
            header("Location: index.php?page=login");
            exit();
    }
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<h4>Error System</h4>";
    echo "<strong>Message:</strong> " . $e->getMessage() . "<br>";
    echo "<strong>File:</strong> " . $e->getFile() . "<br>";
    echo "<strong>Line:</strong> " . $e->getLine() . "<br>";
    echo "</div>";
    
    // Debug info
    echo "<div class='alert alert-info'>";
    echo "<strong>Debug Info:</strong><br>";
    echo "Page: " . $page . "<br>";
    echo "Action: " . $action . "<br>";
    echo "ID: " . $id . "<br>";
    echo "Session: " . (isset($_SESSION['user']) ? "Set" : "Not set");
    echo "</div>";
}
?>