<?php
require_once 'Controller.php';
require_once 'app/models/User.php';

class UserController extends Controller {
    
    private $userModel;
    
    public function __construct() {
        $this->checkLogin();
        
        if ($_SESSION['user']['role'] != 'admin') { 
            $_SESSION['error'] = "Anda tidak memiliki akses ke halaman ini!";
            $this->redirect('index.php?page=dashboard');
        }
        
        $this->userModel = new User();
    }

    public function index() {
        $search = $_GET['search'] ?? '';
        $users = $this->userModel->getAll($search);

        $this->view('user/index', [
            'users' => $users,
            'search' => $search,
            'mode' => 'view'
        ]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'username' => $_POST['username'],
                'password' => $_POST['password'],
                'role'     => $_POST['role'] ?? 'user'
            ];

            if ($this->userModel->createUser($data)) {
                $_SESSION['success'] = "User berhasil ditambahkan!";
                $this->redirect('index.php?page=user');
            } else {
                $_SESSION['error'] = "Gagal menambahkan user!";
                $this->redirect('index.php?page=user&action=create');
            }
        }

        $this->view('user/create');
    }


   public function edit($id) {
    // 1. Ambil data user yang akan diedit
    $user = $this->userModel->getById($id); 
    
    // Cek jika user tidak ditemukan (POTENSI REDIRECT TERSEMBUNYI)
    if (!$user) {
        $_SESSION['error'] = "User tidak ditemukan!";
        $this->redirect('index.php?page=user');
    }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'id_user'  => $id,
                'username' => $_POST['username'],
                'password' => $_POST['password'] ?? '',
                'role'     => $_POST['role']
            ];

            if ($this->userModel->updateUser($data)) {
                $_SESSION['success'] = "User berhasil diperbarui!";
                $this->redirect('index.php?page=user');
            } else {
                $_SESSION['error'] = "Gagal menyimpan perubahan!";
                $this->redirect("index.php?page=user&action=edit&id={$id}");
            }
        }

        $this->view('user/edit', [
            'user'  => $user,
            'error' => $error_message ?? null
        ]);
    }

    public function deleteIndex() {
        $search = $_GET['search'] ?? '';
        $users = $this->userModel->getAll($search);

        $this->view('user/index', [
            'users' => $users,
            'search' => $search,
            'mode' => 'delete'
        ]);
    }

    public function delete($id) {
        if ($id == $_SESSION['user']['id_user']) {
            $_SESSION['error'] = "Tidak dapat menghapus akun sendiri!";
        } else {
            if ($this->userModel->deleteUser($id)) {
                $_SESSION['success'] = "User berhasil dihapus!";
            } else {
                $_SESSION['error'] = "Gagal menghapus user!";
            }
        }

        $this->redirect('index.php?page=user');
    }

    public function editIndex() {
        $search = $_GET['search'] ?? '';
        $users = $this->userModel->getAll($search);
        
        $this->view('user/index', [
            'users' => $users, 
            'search' => $search, 
            'mode' => 'edit', // <-- Mengirim mode 'edit' ke view
            'action' => 'edit' 
        ]);
    }   

    public function editUsername($id) {
        $user = $this->userModel->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $usernameBaru = $_POST['username_baru'];

            $this->userModel->updateUsername($id, $usernameBaru);
            $_SESSION['success'] = "Username berhasil diperbarui!";
            $this->redirect('index.php?page=user&action=edit');
        }

        $this->view('user/edit_username', ['user' => $user]);
    }
    public function editPassword($id) {
        $user = $this->userModel->getById($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $passwordBaru = $_POST['password_baru'];

            $this->userModel->updatePassword($id, $passwordBaru);
            $_SESSION['success'] = "Password berhasil diperbarui!";
            $this->redirect('index.php?page=user&action=edit');
        }

        $this->view('user/edit_password', ['user' => $user]);
    }
}
