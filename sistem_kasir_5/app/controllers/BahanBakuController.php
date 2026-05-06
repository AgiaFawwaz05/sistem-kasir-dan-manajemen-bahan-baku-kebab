<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/BahanBaku.php';
require_once __DIR__ . '/../models/Pembelian.php';

class BahanBakuController extends Controller {

    private $bahanModel;
    private $pembelianModel;
    private $konversiMap = [
        'kg'    => ['gram' => 1000, 'ons' => 10],
        'liter' => ['ml' => 1000, 'cc' => 1000],
        'l'     => ['ml' => 1000, 'cc' => 1000],
        'li'    => ['ml' => 1000, 'cc' => 1000],
        'box'   => ['pcs' => 12, 'pack' => 4], // default isi box → bisa di-override lewat input isi_per_box
    ];

    public function __construct() {
        $this->checkLogin();
        $this->bahanModel = new BahanBaku();
        $this->pembelianModel = new Pembelian();
    }

    public function index() {
        $search = $_GET['search'] ?? '';
        $mode   = $_GET['mode'] ?? 'summary'; // summary | view | edit | delete

        // Ambil data bahan baku dari model
        $bahan = $this->bahanModel->getAllBahanBaku($search);

        // Untuk mode ringkas: tampilkan satu baris per nama_bahan (stok dijumlahkan)
        if ($mode === 'summary' && !empty($bahan)) {
            $merged = [];
            foreach ($bahan as $row) {
                $key = strtolower(trim($row['nama_bahan'] ?? ''));
                if ($key === '') {
                    continue;
                }
                if (!isset($merged[$key])) {
                    $merged[$key] = $row;
                } else {
                    // jumlahkan stok
                    $merged[$key]['stok_satuan_asli'] = floatval($merged[$key]['stok_satuan_asli']) + floatval($row['stok_satuan_asli']);
                    $merged[$key]['stok_perkecil']    = floatval($merged[$key]['stok_perkecil']) + floatval($row['stok_perkecil']);
                }
            }
            $bahan = array_values($merged);
        }

        // Kirim ke view
        $this->view('bahan-baku/index', [
            'bahan'  => $bahan,
            'search' => $search,
            'mode'   => $mode
        ]);
    }

    public function create() {

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            /** STEP 1: SIMPAN DATA BAHAN BAKU */
            $stok_satuan_asli = isset($_POST['stok_satuan_asli']) ? floatval($_POST['stok_satuan_asli']) : 0;

            $satuan_asli_raw  = strtolower(trim($_POST['satuan_asli'] ?? ''));
            $satuan_asli = $satuan_asli_raw;
            if ($satuan_asli_raw === 'liter') {
                $satuan_asli = 'l';
            }

            $konversi_ke      = strtolower(trim($_POST['satuan_perkecil'] ?? ''));
            $isi_per_box      = floatval($_POST['isi_per_box'] ?? 1);
            if ($isi_per_box <= 0) {
                $isi_per_box = 1;
            }

            $stok_perkecil = $this->hitungKonversi($stok_satuan_asli, $satuan_asli, $konversi_ke, $isi_per_box);

            $data_bahan = [
                'nama_bahan'        => $_POST['nama_bahan'],
                'stok_satuan_asli'  => $stok_satuan_asli,
                'satuan_asli'       => $satuan_asli,
                'stok_perkecil'     => $stok_perkecil,
                'tgl_masuk'         => $_POST['tgl_masuk']
            ];

            $id_bahan = $this->bahanModel->createBahanBaku($data_bahan);

            if (!$id_bahan) {
                $_SESSION['error'] = "Gagal menyimpan bahan baku!";
                return $this->redirect('index.php?page=bahan-baku&action=create');
            }

            $_SESSION['success'] = "Data berhasil disimpan!";
            return $this->redirect('index.php?page=bahan-baku');
        }

        $existingList = $this->bahanModel->getAllBahanBaku();
        $this->view('bahan-baku/create', [
            'existingList' => $existingList
        ]);
    }

   public function edit($id) {

        $bahan = $this->bahanModel->getBahanBakuById($id);

        if (!$bahan) {
            $_SESSION['error'] = "Data tidak ditemukan!";
            return $this->redirect('index.php?page=bahan-baku');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            $satuan_asli_raw = strtolower(trim($_POST['satuan_asli'] ?? ''));
            $satuan_asli = $satuan_asli_raw;
            if ($satuan_asli_raw === 'liter') {
                $satuan_asli = 'l';
            }

            // UPDATE BAHAN BAKU
            $data_bahan = [
                'nama_bahan'        => $_POST['nama_bahan'],
                'stok_satuan_asli'  => $_POST['stok_satuan_asli'],
                'satuan_asli'       => $satuan_asli,
                'stok_perkecil'     => $_POST['stok_perkecil'],
                'tgl_masuk'         => $_POST['tgl_masuk']
            ];
            $this->bahanModel->updateBahanBaku($id, $data_bahan);

            $_SESSION['success'] = "Data berhasil diupdate!";
            return $this->redirect('index.php?page=bahan-baku&mode=edit');
        }

        $this->view('bahan-baku/edit', [
            'bahan' => $bahan
        ]);
    }

    /**
     * Form & proses pembelian stok bahan baku
     */
    public function pembelian() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_bahan    = intval($_POST['id_bahan'] ?? 0);
            $jumlah_beli = floatval($_POST['jumlah_beli'] ?? 0);
            $harga       = floatval($_POST['harga_satuan'] ?? 0);
            $tgl_beli    = $_POST['tgl_beli'] ?? date('Y-m-d');
            $konversi_ke = strtolower(trim($_POST['satuan_perkecil'] ?? ''));
            $isi_per_box = floatval($_POST['isi_per_box'] ?? 1);
            if ($isi_per_box <= 0) {
                $isi_per_box = 1;
            }

            if ($id_bahan <= 0 || $jumlah_beli <= 0) {
                $_SESSION['error'] = "Pilih bahan dan isi jumlah beli.";
                return $this->redirect('index.php?page=pembelian-bahan');
            }

            $bahan = $this->bahanModel->getBahanBakuById($id_bahan);
            if (!$bahan) {
                $_SESSION['error'] = "Bahan baku tidak ditemukan.";
                return $this->redirect('index.php?page=pembelian-bahan');
            }

            $satuan_asli = strtolower($bahan['satuan_asli'] ?? '');
            $total_harga = $harga * $jumlah_beli;

            $data_pembelian = [
                'id_bahan'    => $id_bahan,
                'jumlah_beli' => $jumlah_beli,
                'harga'       => $harga,
                'total_harga' => $total_harga,
                'tgl_beli'    => $tgl_beli
            ];
            $this->pembelianModel->createPembelian($data_pembelian);

            // Tambah stok ke bahan
            $add_perkecil = $this->hitungKonversi($jumlah_beli, $satuan_asli, $konversi_ke, $isi_per_box);
            $this->bahanModel->addStock($id_bahan, $jumlah_beli, $add_perkecil);

            $_SESSION['success'] = "Pembelian tersimpan & stok bertambah.";
            return $this->redirect('index.php?page=bahan-baku');
        }

        $existingList = $this->bahanModel->getAllBahanBaku();
        $this->view('bahan-baku/pembelian', [
            'existingList' => $existingList
        ]);
    }

    public function delete($id = null) {
        // Id bisa datang dari router ($id) atau query string
        $id = $id ?? ($_GET['id'] ?? ($_GET['id_bahan'] ?? null));

        if (!$id) {
            $_SESSION['error'] = "ID bahan baku tidak ditemukan.";
            return $this->redirect('index.php?page=bahan-baku');
        }

        // STEP 0: Hapus resep yang memakai bahan ini (agar FK aman)
        if (method_exists($this->pembelianModel, 'getConnection')) {
            // no-op, just placeholder
        }
        require_once __DIR__ . '/../models/ResepMenu.php';
        $resepModel = new ResepMenu();
        $resepModel->deleteByBahan($id);

        // STEP 1: Hapus data pembelian yang terkait (anak)
        $this->pembelianModel->deletePembelian($id);

        // STEP 2: Hapus induk bahan baku
        if (!$this->bahanModel->deleteBahanBaku($id)) {
            $_SESSION['error'] = "Gagal menghapus data bahan baku.";
            return $this->redirect('index.php?page=bahan-baku&mode=delete');
        }

        $_SESSION['success'] = "Data bahan baku berhasil dihapus!";
        return $this->redirect('index.php?page=bahan-baku&mode=delete');
    }


    /**
     * Hitung konversi stok ke satuan lebih kecil dengan faktor aman
     */
    private function hitungKonversi($qty, $satuan_asli, $konversi_ke, $isi_per_box = 1) {
        $qty = floatval($qty);
        if ($qty <= 0) {
            return 0;
        }

        $satuan = strtolower($satuan_asli);
        $map    = $this->konversiMap[$satuan] ?? [];

        // Override faktor untuk box jika user isi
        if ($satuan === 'box' && $isi_per_box > 0) {
            $map['pcs'] = $isi_per_box;
            $map['pack'] = $isi_per_box;
        }

        // Jika user pilih konversi_ke yang dikenal gunakan, else gunakan faktor default pertama
        if (isset($map[$konversi_ke])) {
            $factor = floatval($map[$konversi_ke]);
        } elseif (!empty($map)) {
            $factor = floatval(reset($map));
        } else {
            $factor = 1;
        }

        return $qty * $factor;
    }

}

?>
