<?php
require_once 'Controller.php';
require_once 'app/models/Pelanggan.php'; //nanti bakal bikin Pelanggan.php di models

class PelangganController extends Controller { //kontroler sesuai nama file
    private $pelangganModel;

    public function __construct() {
        $this->checkLogin();
        $this->pelangganModel = new Pelanggan();
    }

    public function index() {
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $pelanggan = $this->pelangganModel->getAllPelanggan($search);

        $this->view('pelanggan/index', [ //view untuk pelanggan (harus buat folder pelanggan)
            'pelanggan' => $pelanggan,
            'search' => $search
        ]);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nama_pelanggan' => $_POST['nama_pelanggan'],
                'alamat' => $_POST['alamat'],
                'telepon' => $_POST['telepon']
            ];

            if ($this->pelangganModel->createPelanggan($data)) {
                $_SESSION['success'] = "Pelanggan berhasil ditambahkan!";
                $this->redirect('index.php?page=pelanggan');
            } else {
                $_SESSION['error'] = "Gagal menambahkan pelanggan!";
            }
        }

        $this->view('pelanggan/create');
    }

    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'nama_pelanggan' => $_POST['nama_pelanggan'],
                'alamat' => $_POST['alamat'],
                'telepon' => $_POST['telepon']
            ];

            if ($this->pelangganModel->updatePelanggan($id, $data)) {
                $_SESSION['success'] = "Pelanggan berhasil diupdate!";
                $this->redirect('index.php?page=pelanggan');
            } else {
                $_SESSION['error'] = "Gagal mengupdate pelanggan!";
            }
        }

        $pelanggan = $this->pelangganModel->getPelangganById($id);
        if (!$pelanggan) {
            $_SESSION['error'] = "Pelanggan tidak ditemukan!";
            $this->redirect('index.php?page=pelanggan');
        }
        
        $this->view('pelanggan/edit', ['pelanggan' => $pelanggan]);
    }

    public function delete($id) {
        if ($this->pelangganModel->deletePelanggan($id)) {
            $_SESSION['success'] = "Pelanggan berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus pelanggan!";
        }
        $this->redirect('index.php?page=pelanggan');
    }
}
?>