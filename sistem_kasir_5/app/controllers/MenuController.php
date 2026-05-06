<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/BahanBaku.php';
require_once __DIR__ . '/../models/ResepMenu.php';

class MenuController extends Controller {

    private $menuModel;
    private $bahanModel;
    private $resepModel;

    public function __construct() {
        $this->checkLogin();
        $this->menuModel  = new Menu();
        $this->bahanModel = new BahanBaku();
        $this->resepModel = new ResepMenu();
    }

    public function index() {
        $search   = $_GET['search'] ?? '';
        $kategori = $_GET['kategori'] ?? '';
        $status   = $_GET['status'] ?? '';
        $mode     = $_GET['mode'] ?? 'view';

        $menus = $this->menuModel->allWithResep($search, $kategori, $status);

        $this->view('menu/index', [
            'menus'     => $menus,
            'search'    => $search,
            'mode'      => $mode,
            'kategori'  => $kategori,
            'status'    => $status
        ]);
    }

    public function edit($id) {
        $menu = $this->menuModel->getMenuById($id);
        if (!$menu) {
            $_SESSION['error'] = "Menu tidak ditemukan.";
            return $this->redirect('index.php?page=menu');
        }

        $bahanList = $this->bahanModel->getAllBahanBaku();
        $resep = $this->resepModel->getByMenu($id);
        $categories = $this->menuModel->getAllKategori();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nama_menu'   => $_POST['nama_menu'] ?? '',
                'kategori'    => $_POST['kategori'] ?? '',
                'harga'       => $_POST['harga'] ?? 0,
                'status'      => $_POST['status'] ?? 'tersedia',
                'gambar_menu' => $_POST['old_gambar_menu'] ?? ''
            ];

            // Upload file (optional)
            if (!empty($_FILES['gambar_menu']['name'])) {
                $file = $_FILES['gambar_menu'];
                if ($file['error'] === UPLOAD_ERR_OK) {
                    $extAllowed = ['jpg','jpeg','png','webp'];
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                    if (!in_array($ext, $extAllowed)) {
                        $_SESSION['error'] = "Format gambar harus jpg, png, atau webp.";
                        return $this->redirect("index.php?page=menu&action=edit&id={$id}");
                    }
                    if ($file['size'] > 2 * 1024 * 1024) {
                        $_SESSION['error'] = "Ukuran gambar maksimal 2MB.";
                        return $this->redirect("index.php?page=menu&action=edit&id={$id}");
                    }

                    $targetDir = 'gambar/';
                    $newName = 'menu_' . time() . '_' . uniqid() . '.' . $ext;
                    $targetPath = $targetDir . $newName;

                    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                        $data['gambar_menu'] = $targetPath;
                    } else {
                        $_SESSION['error'] = "Upload gambar gagal.";
                        return $this->redirect("index.php?page=menu&action=edit&id={$id}");
                    }
                }
            }

            // ambil resep dari form
            $resepItems = $this->parseResepFromRequest();

            // update menu & resep
            if ($this->menuModel->updateMenu($id, $data) && $this->resepModel->saveForMenu($id, $resepItems)) {
                $_SESSION['success'] = "Menu berhasil diupdate!";
                return $this->redirect('index.php?page=menu&mode=edit');
            }

            $_SESSION['error'] = "Gagal mengupdate menu.";
            return $this->redirect("index.php?page=menu&action=edit&id={$id}");
        }

        $menus = $this->menuModel->getAllMenu();

        $this->view('menu/edit', [
            'menu'      => $menu,
            'bahanList' => $bahanList,
            'resep'     => $resep,
            'menus'     => $menus
        ]);
    }

    public function delete($id) {
        if (!$this->menuModel->getMenuById($id)) {
            $_SESSION['error'] = "Menu tidak ditemukan.";
            return $this->redirect('index.php?page=menu');
        }

        if ($this->menuModel->archiveMenu($id)) {
            $_SESSION['success'] = "Menu berhasil diarsipkan!";
        } else {
            $_SESSION['error'] = "Gagal mengarsipkan menu.";
        }

        return $this->redirect('index.php?page=menu&mode=delete');
    }

    public function create() {
        $bahanList = $this->bahanModel->getAllBahanBaku();
        $categories = $this->menuModel->getAllKategori();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nama_menu'   => $_POST['nama_menu'] ?? '',
                'kategori'    => $_POST['kategori'] ?? '',
                'harga'       => $_POST['harga'] ?? 0,
                'status'      => $_POST['status'] ?? 'tersedia',
                'gambar_menu' => ''
            ];

            if (!empty($_FILES['gambar_menu']['name'])) {
                $file = $_FILES['gambar_menu'];
                if ($file['error'] === UPLOAD_ERR_OK) {
                    $extAllowed = ['jpg','jpeg','png','webp'];
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                    if (!in_array($ext, $extAllowed)) {
                        $_SESSION['error'] = "Format gambar harus jpg, png, atau webp.";
                        return $this->redirect('index.php?page=menu&action=create');
                    }

                    if ($file['size'] > 2 * 1024 * 1024) {
                        $_SESSION['error'] = "Ukuran gambar maksimal 2MB.";
                        return $this->redirect('index.php?page=menu&action=create');
                    }

                    $targetDir = 'gambar/';
                    $newName = 'menu_' . time() . '_' . uniqid() . '.' . $ext;
                    $targetPath = $targetDir . $newName;

                    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                        $data['gambar_menu'] = $targetPath;
                    } else {
                        $_SESSION['error'] = "Upload gambar gagal.";
                        return $this->redirect('index.php?page=menu&action=create');
                    }
                }
            }

            // Ambil resep dari form
            $resepItems = $this->parseResepFromRequest();

            // Simpan menu
            $idMenu = $this->menuModel->createMenu($data);

            // Simpan resep
            if ($idMenu && $this->resepModel->saveForMenu($idMenu, $resepItems)) {
                $_SESSION['success'] = "Menu berhasil ditambahkan!";
                return $this->redirect('index.php?page=menu');
            }

            $_SESSION['error'] = "Gagal menambahkan menu.";
            return $this->redirect('index.php?page=menu&action=create');
        }

        $this->view('menu/create', [
            'bahanList' => $bahanList,
            'categories' => $categories,
            'menus' => $this->menuModel->getAllMenu()
        ]);
    }

    /**
     * Ambil data resep dari input form.
     * Input:
     *  - resep_id_bahan[] : ID bahan baku
     *  - resep_qty[]      : jumlah yang dipakai
     *  - resep_unit[]     : satuan pemakaian (gram, ml, pcs, dll.)
     */
    private function parseResepFromRequest(): array {
        $ids   = $_POST['resep_id_bahan'] ?? [];
        $qtys  = $_POST['resep_qty'] ?? [];
        $units = $_POST['resep_unit'] ?? [];

        $items = [];

        foreach ($ids as $idx => $idBahan) {
            $idBahan = intval($idBahan);
            $qty     = isset($qtys[$idx]) ? floatval($qtys[$idx]) : 0;
            $unit    = isset($units[$idx]) ? trim($units[$idx]) : '';

            if ($idBahan > 0 && $qty > 0) {
                // Ambil info bahan baku untuk konversi
                $bahan = $this->bahanModel->getBahanBakuById($idBahan);
                if ($bahan) {
                    $qtyInSmallestUnit = $this->convertResepToSmallestUnit($qty, $unit, $bahan['satuan_asli']);
                    $items[] = [
                        'id_bahan' => $idBahan,
                        'jumlah_pemakaian' => $qtyInSmallestUnit,
                    ];
                }
            }
        }
        return $items;
    }

    /**
     * Konversi kuantitas dari satuan resep ke satuan terkecil bahan baku.
     */
    private function convertResepToSmallestUnit(float $quantity, string $usedUnit, string $baseUnit): float {
        $usedUnit = strtolower($usedUnit);
        $baseUnit = strtolower($baseUnit);

        $smallestUnits = ['gram', 'ml', 'pcs'];

        // Jika unit yang dipakai sudah satuan terkecil, tidak perlu konversi
        if (in_array($usedUnit, $smallestUnits)) {
            return $quantity;
        }

        // Jika unit yang dipakai adalah satuan besar (sama dengan basis bahan)
        if ($usedUnit === $baseUnit) {
            if ($baseUnit === 'kg') return $quantity * 1000; // kg -> gram
            if ($baseUnit === 'l' || $baseUnit === 'liter') return $quantity * 1000; // liter -> ml
            if ($baseUnit === 'box') return $quantity; // Tidak ada info konversi box ke pcs di sini, jadi anggap 1:1
        }

        // Aturan tambahan jika diperlukan (misal: ons ke gram)
        if ($usedUnit === 'ons') return $quantity * 100;

        return $quantity; // Fallback jika tidak ada aturan
    }
}
