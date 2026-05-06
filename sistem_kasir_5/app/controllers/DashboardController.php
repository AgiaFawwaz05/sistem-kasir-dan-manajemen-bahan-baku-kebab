<?php
require_once 'Controller.php';
require_once 'app/models/User.php';
require_once 'app/models/Menu.php';
require_once 'app/models/Pesanan.php';

class DashboardController extends Controller {
    private $userModel;
    private $menuModel;
    private $pesananModel;

    public function __construct() {
        $this->checkLogin();
        $this->userModel = new User();
        $this->menuModel = new Menu();
        $this->pesananModel = new Pesanan();
    }

    public function index() {
        // 1. Perbaiki pemanggilan method di Model: dari getAllUsers() menjadi getAll()
        // 2. Kita hitung total users dengan menghitung hasil dari getAll()
        $total_users = count($this->userModel->getAll());
        
        // Asumsi MenuModel juga menggunakan getAll() atau getAllMenu()
        // Jika menuModel menggunakan getAllMenu(), biarkan saja. Jika error, ganti ke getAll()
        $total_menu = count($this->menuModel->getAllMenu()); 
        
        // 3. Perbaiki pengambilan data dari Session
        $user_data = $_SESSION['user']; 
        $user_level = $user_data['role'] ?? 'guest'; // Ambil role (level)
        $user_name = $user_data['username'] ?? 'User'; // Ambil username
        
        // 4. Get produk terlaris dari database
        $produk_terlaris = $this->pesananModel->getProdukTerlaris(3);

        // Pass data ke view
        $this->view('dashboard/index', [
            'total_users' => $total_users,
            'total_menu' => $total_menu,
            'user_level' => $user_level,
            'user_name' => $user_name,
            'produk_terlaris' => $produk_terlaris
        ]);
    }
}
?>