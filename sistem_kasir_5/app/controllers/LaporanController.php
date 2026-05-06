<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Pembelian.php';
require_once __DIR__ . '/../models/Pesanan.php';

class LaporanController extends Controller {
    private $pembelianModel;
    private $pesananModel;

    public function __construct() {
        $this->checkLogin();
        $this->pembelianModel = new Pembelian();
        $this->pesananModel   = new Pesanan();
    }

    public function index() {
        // Ambil input
        $periode = $_GET['periode'] ?? 'custom'; // minggu / bulan / custom
        $type    = $_GET['type'] ?? 'pembelian';

        // Tentukan start & end berdasarkan periode
        if ($periode === 'bulan') {
            $bulan = $_GET['bulan'] ?? date('n');
            $tahun = $_GET['tahun'] ?? date('Y');

            // Tanggal awal dan akhir bulan
            $start = date('Y-m-01', strtotime("$tahun-$bulan-01"));
            $end   = date('Y-m-t', strtotime($start));
        } else {
            // Minggu / custom
            $start = $_GET['start'] ?? date('Y-m-d');
            $end   = $_GET['end'] ?? date('Y-m-d', strtotime('+6 days', strtotime($start)));

            // Validasi: harus tepat 7 hari dalam bulan & tahun yang sama jika user memilih rentang sendiri
            if (!empty($_GET['start']) && !empty($_GET['end'])) {
                $startTime = strtotime($start);
                $endTime   = strtotime($end);

                $sameMonth = date('Y-m', $startTime) === date('Y-m', $endTime);
                $dayDiff   = ($endTime - $startTime) / 86400; // selisih hari

                if (!$sameMonth || $dayDiff !== 6.0) {
                    $_SESSION['error'] = 'Periode minggu harus tepat 7 hari dalam bulan dan tahun yang sama.';
                    $this->redirect('index.php?page=laporan');
                }
            }
        }

        // Ambil data pembelian sesuai start & end
        $pembelianData = $this->pembelianModel->getPembelianByPeriode($periode, $start, $end);

        $pembelian       = $pembelianData['data'] ?? [];
        $totalPembelian  = $pembelianData['total'] ?? 0;

        // Ambil data penjualan sesuai start & end
        $penjualan = $this->pesananModel->getPenjualanRange($start . ' 00:00:00', $end . ' 23:59:59');

        // Kirim ke view
        $this->view('laporan/index', [
            'start'     => $start,
            'end'       => $end,
            'bulan'     => $bulan ?? null,
            'tahun'     => $tahun ?? null,
            'pembelian' => $pembelian,
            'penjualan' => $penjualan,
            'type'      => $type,
            'periode'   => $periode
        ]);
    }


    public function export() {
        $type   = $_GET['type'] ?? '';
        $format = $_GET['format'] ?? 'excel';
        $start  = $_GET['start'] ?? date('Y-m-01');
        $end    = $_GET['end'] ?? date('Y-m-d');

        if (!in_array($type, ['pembelian', 'penjualan'])) {
            die('Jenis laporan tidak dikenali.');
        }

        $filename = "laporan_{$type}_" . date('Ymd_His') . ".csv";
        header('Content-Type: text/csv');
        header("Content-Disposition: attachment; filename={$filename}");

        $output = fopen('php://output', 'w');

        if ($type === 'pembelian') {
            $rows = $this->pembelianModel->getPembelianRange($start, $end);
            fputcsv($output, ['ID Pembelian','ID Bahan','Tanggal Beli','Nama Bahan','Jumlah Beli','Harga Satuan','Total Harga']);
            foreach ($rows as $row) {
                fputcsv($output, [
                    $row['id_pembelian'] ?? '',
                    $row['id_bahan'] ?? '',
                    $row['tgl_beli'],
                    $row['nama_bahan'],
                    $row['jumlah_beli'],
                    $row['harga'],
                    $row['total_harga']
                ]);
            }
        } else {
            $rows = $this->pesananModel->getPenjualanRange($start . ' 00:00:00', $end . ' 23:59:59');
            fputcsv($output, [
                'ID Pesanan','ID Pembayaran','ID Menu','Nama Menu',
                'Qty','Metode Pembayaran','Total Item','Total Transaksi',
                'Tanggal Pesanan','Tanggal Pembayaran'
            ]);
            foreach ($rows as $row) {
                fputcsv($output, [
                    $row['id_pesanan'],
                    $row['id_pembayaran'] ?? '',
                    $row['id_menu'] ?? '',
                    $row['nama_menu'],
                    $row['jumlah'],
                    $row['metode_pembayaran'] ?? '',
                    $row['total_item'],
                    $row['total_transaksi'] ?? '',
                    $row['date_time'],
                    $row['tgl_bayar'] ?? ''
                ]);
            }
        }

        fclose($output);
        exit;
    }
}

