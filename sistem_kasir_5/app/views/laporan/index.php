<?php
// =======================================================
// Pastikan session sudah aktif (session_start hanya sekali di index.php)
// =======================================================
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit();
}

// =======================================================
// Cek role user (hanya yang diperbolehkan bisa akses laporan)
// =======================================================
$allowed_roles = ['owner']; // sesuaikan dengan kebutuhan
if (!in_array($_SESSION['user']['role'], $allowed_roles)) {
    header("Location: index.php?page=dashboard"); // redirect kalau role tidak sesuai
    exit();
}

// =======================================================
// Ambil variabel GET atau pakai default
// =======================================================
$periode   = $_GET['periode'] ?? 'minggu';
$start     = $_GET['start'] ?? '';
$end       = $_GET['end'] ?? '';
$bulan     = $_GET['bulan'] ?? date('n');
$tahun     = $_GET['tahun'] ?? date('Y');
$type      = $_GET['type'] ?? 'pembelian';

// Data laporan default
$pembelian = $pembelian ?? [];
$penjualan = $penjualan ?? [];

// =======================================================
// Panggil header
// =======================================================
require_once 'app/views/templates/header.php';
?>



<style>
.laporan-card {
    border-radius: 14px;
    box-shadow: 0 8px 18px rgba(0,0,0,0.06);
}
.laporan-table th {
    background: #f8f9fa;
}
.print-hidden {
    print-color-adjust: exact;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-0">Laporan</h2>
        <div class="text-muted small">Pembelian bahan baku dan penjualan menu</div>
    </div>
    <a href="index.php?page=menu" class="btn btn-secondary print-hidden">
        <i class="fas fa-arrow-left me-1"></i>Kembali ke Menu
    </a>
</div>

<form class="row g-2 align-items-end mb-3" method="GET">
    <input type="hidden" name="page" value="laporan">

    <!-- Periode -->
    <div class="col-sm-3">
        <label class="form-label">Periode</label>
        <select name="periode" class="form-select" id="periodeSelect">
            <option value="minggu" <?= ($periode ?? '')==='minggu'?'selected':''; ?>>Minggu</option>
            <option value="bulan" <?= ($periode ?? '')==='bulan'?'selected':''; ?>>Bulan</option>
        </select>
    </div>

    <!-- Filter Minggu -->
    <div class="col-sm-3" id="filter-minggu" style="display: <?= ($periode ?? '')==='minggu' ? 'block':'none' ?>;">
        <label class="form-label">Tanggal Mulai</label>
        <input type="date" name="start" class="form-control" value="<?= htmlspecialchars($start ?? '') ?>">
        <label class="form-label">Tanggal Akhir</label>
        <input type="date" name="end" class="form-control" value="<?= htmlspecialchars($end ?? '') ?>">
        <div class="form-text text-muted">Pilih tanggal dengan jangkauan 7 hari</div>
    </div>

    <!-- Filter Bulan -->
    <div class="col-sm-3" id="filter-bulan" style="display: <?= ($periode ?? '')==='bulan' ? 'block':'none' ?>;">
        <label class="form-label">Bulan</label>
        <select name="bulan" class="form-select">
            <?php for($i=1;$i<=12;$i++):
                $bulanNama = date('F', mktime(0,0,0,$i,1));
            ?>
            <option value="<?= $i ?>" <?= ($i == ($bulan ?? date('n')))?'selected':''; ?>><?= $bulanNama ?></option>
            <?php endfor; ?>
        </select>
        <label class="form-label">Tahun</label>
        <input type="number" name="tahun" class="form-control" value="<?= $tahun ?? date('Y') ?>">
    </div>

    <!-- Jenis Laporan -->
    <div class="col-sm-3">
        <label class="form-label">Jenis Laporan</label>
        <select name="type" class="form-select">
            <option value="pembelian" <?= ($type ?? '')==='pembelian'?'selected':''; ?>>Pembelian Bahan Baku</option>
            <option value="penjualan" <?= ($type ?? '')==='penjualan'?'selected':''; ?>>Penjualan</option>
        </select>
    </div>

    <!-- Tombol -->
    <div class="col-sm-auto">
        <button class="btn btn-primary" type="submit">
            <i class="fas fa-search me-1"></i>Terapkan
        </button>
    </div>
    <div class="col-sm-auto print-hidden">
        <button class="btn btn-outline-secondary" type="button" onclick="window.print()">
            <i class="fas fa-print me-1"></i>Cetak PDF
        </button>
    </div>
</form>

<div class="row g-3" id="printArea">
    <?php if (($type ?? 'pembelian') === 'pembelian'): ?>
        <div class="col-lg-12">
            <div class="card laporan-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Laporan Pembelian Bahan</strong>
                        <div class="text-muted small">Sumber: hasil tambah bahan baku</div>
                    </div>
                    <a class="btn btn-success btn-sm print-hidden"
                       href="index.php?page=laporan&action=export&type=pembelian&format=excel&start=<?= urlencode($start ?? '') ?>&end=<?= urlencode($end ?? '') ?>">
                        <i class="fas fa-file-excel me-1"></i>Excel
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 laporan-table">
                        <thead>
                            <tr>
                                <th>ID Pembelian</th>
                                <th>ID Bahan</th>
                                <th>Nama Bahan</th>
                                <th>Jumlah Beli</th>
                                <th>Harga Satuan</th>
                                <th>Total Harga</th>
                                <th>Tanggal Beli</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pembelian)): ?>
                                <tr><td colspan="5" class="text-center text-muted">Belum ada data</td></tr>
                            <?php else: ?>
                                <?php foreach ($pembelian as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['id_pembelian'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($row['id_bahan'] ?? '') ?></td>
                                        <td><?= htmlspecialchars($row['nama_bahan']) ?></td>
                                        <td><?= htmlspecialchars($row['jumlah_beli']) ?></td>
                                        <td>Rp <?= number_format($row['harga'] ?? 0, 0, ',', '.') ?></td>
                                        <td>Rp <?= number_format($row['total_harga'] ?? 0, 0, ',', '.') ?></td>
                                        <td><?= htmlspecialchars($row['tgl_beli']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="col-lg-12">
            <div class="card laporan-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Laporan Penjualan</strong>
                        <div class="text-muted small">Diambil dari kasir/pemesanan</div>
                    </div>
                    <a class="btn btn-success btn-sm print-hidden"
                       href="index.php?page=laporan&action=export&type=penjualan&format=excel&start=<?= urlencode($start ?? '') ?>&end=<?= urlencode($end ?? '') ?>">
                        <i class="fas fa-file-excel me-1"></i>Excel
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped table-hover mb-0 laporan-table">
                        <thead>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>ID Pembayaran</th>
                                <th>ID Menu</th>
                                <th>Nama Menu</th>
                                <th>Qty</th>
                                <th>Metode Pembayaran</th>
                                <th>Total Item</th>
                                <th>Total Transaksi</th>
                                <th>Tgl Pesanan</th>
                                <th>Tgl Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($penjualan)): ?>
                                <tr><td colspan="6" class="text-center text-muted">Belum ada data</td></tr>
                            <?php else: ?>
                                <?php foreach ($penjualan as $row): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($row['id_pesanan']) ?></td>
                                        <td><?= htmlspecialchars($row['id_pembayaran'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($row['id_menu'] ?? '-') ?></td>
                                        <td><?= htmlspecialchars($row['nama_menu']) ?></td>
                                        <td><?= htmlspecialchars($row['jumlah']) ?></td>
                                        <td><?= htmlspecialchars($row['metode_pembayaran'] ?? '-') ?></td>
                                        <td>Rp <?= number_format($row['total_item'] ?? 0, 0, ',', '.') ?></td>
                                        <td>Rp <?= number_format($row['total_transaksi'] ?? 0, 0, ',', '.') ?></td>
                                        <td><?= htmlspecialchars($row['date_time']) ?></td>
                                        <td><?= htmlspecialchars($row['tgl_bayar'] ?? '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Toggle filter minggu/bulan
const periodeSelect = document.getElementById('periodeSelect');
const filterMinggu = document.getElementById('filter-minggu');
const filterBulan  = document.getElementById('filter-bulan');

function toggleFilter() {
    if (periodeSelect.value === 'minggu') {
        filterMinggu.style.display = 'block';
        filterBulan.style.display  = 'none';
    } else {
        filterMinggu.style.display = 'none';
        filterBulan.style.display  = 'block';
    }
}

periodeSelect.addEventListener('change', toggleFilter);
toggleFilter();
</script>

<?php require_once 'app/views/templates/footer.php'; ?>
