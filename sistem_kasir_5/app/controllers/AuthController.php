<?php
require_once 'Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller {
    private $userModel;
    
    public function __construct() {
        // Session start dipindah ke index.php
        $this->userModel = new User();
    }
    
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            $user = $this->userModel->login($username, $password);
            
            if ($user) {
                $_SESSION['user'] = $user; // Sudah termasuk id, username, nama_lengkap, level, dll
                $this->redirect('index.php?page=dashboard');
            } else {
                $error = "Username atau password salah!";
                $this->view('auth/login', ['error' => $error]);
            }
        } else {
            $this->view('auth/login');
        }
    }
    
    public function logout() {
        session_destroy();
        $this->redirect('index.php?page=login');
    }
}
?>