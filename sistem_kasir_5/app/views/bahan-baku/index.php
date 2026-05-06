<?php
require_once 'app/views/templates/header.php';

// Cek session user
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit();
}

// Role yang diperbolehkan
$allowed_roles = ['kasir', 'owner'];
if (!in_array($_SESSION['user']['role'], $allowed_roles)) {
    header("Location: index.php?page=dashboard");
    exit();
}

// mode summary|view|edit|delete
$mode = $mode ?? ($_GET['mode'] ?? 'summary');
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <div>
        <h1 class="h2 mb-1">Data Bahan Baku</h1>
        <div class="text-muted small">Mode: <?= htmlspecialchars($mode) ?></div>
    </div>
    <div class="btn-toolbar gap-2 mb-2 mb-md-0 print-hidden">
        <div class="btn-group">
            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                Mode
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item <?= $mode==='summary'?'active':''; ?>" href="index.php?page=bahan-baku">Ringkas</a></li>
                <li><a class="dropdown-item <?= $mode==='view'?'active':''; ?>" href="index.php?page=bahan-baku&mode=view">Lihat</a></li>
                <li><a class="dropdown-item <?= $mode==='edit'?'active':''; ?>" href="index.php?page=bahan-baku&mode=edit">Edit Bahan Baku</a></li>
                <li><a class="dropdown-item <?= $mode==='delete'?'active':''; ?>" href="index.php?page=bahan-baku&mode=delete">Hapus Bahan Baku</a></li>
            </ul>
        </div>
        <a href="index.php?page=bahan-baku&action=create" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>Tambah Bahan Baku
        </a>
    </div>
</div>


<style>
/* Tata letak tabel umum */
.table th,
.table td {
    text-align: center;
    vertical-align: middle;
    font-weight: 400;
}

.col-nama {
    text-align: left;
    width: 160px;
}
.col-id { width: 50px; }
.col-jumlah { width: 70px; }
.col-harga { width: 110px; }
.col-total { width: 130px; }
.col-tanggal { width: 110px; }

@media print {

    /* Hilangkan elemen yang tidak perlu saat print */
    .print-hidden,
    .print-action-col,
    .btn,
    .input-group,
    form,
    nav,
    header,
    footer {
        display: none !important;
    }

    /* Layout halaman */
    @page {
        size: A4 portrait;
        margin: 10mm 8mm;
    }

    body {
        margin: 0;
        font-size: 12px;
    }

    /* Tabel lebih ringkas agar muat */
    .table {
        width: 100%;
        border-collapse: collapse !important;
        table-layout: fixed; /* Kolom lebih teratur */
    }

    .table th {
        background: #000 !important;
        color: white !important;
        padding: 5px 4px !important;
        font-size: 11px;
        border: 1px solid #333 !important;
    }

    .table td {
        padding: 4px 4px !important;
        border: 1px solid #444 !important;
        font-size: 11px;
        vertical-align: middle !important;
    }

    /* Rata kiri untuk nama */
    .col-nama {
        text-align: left !important;
        padding-left: 6px !important;
    }

    /* Hindari tabel terpotong */
    table, tr, td, th {
        page-break-inside: avoid !important;
    }

    /* Hilangkan warna strip bootstrap agar print lebih jelas */
    .table-striped tbody tr:nth-of-type(odd) {
        background: transparent !important;
    }
}
</style>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show print-hidden">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show print-hidden">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Form Pencarian (disembunyikan saat cetak) -->
<form method="GET" class="mb-3 print-hidden">
    <input type="hidden" name="page" value="bahan-baku">
    <input type="hidden" name="mode" value="<?= htmlspecialchars($mode) ?>">
    <div class="input-group">
        <input
            type="text"
            name="search"
            class="form-control"
            placeholder="Cari bahan baku..."
            value="<?= isset($search) ? htmlspecialchars($search) : '' ?>"
        >
        <button class="btn btn-outline-primary" type="submit">
            <i class="fas fa-search me-1"></i>Cari
        </button>
    </div>
</form>

<?php if ($mode === 'view'): ?>
<!-- Aksi cetak & info total -->
<div class="d-flex align-items-center gap-2 mb-3 print-hidden">
    <button onclick="window.print()" class="btn btn-success">
        <i class="fas fa-print me-1"></i>Cetak
    </button>
    <span class="text-muted">
        Total Data:
        <strong><?= isset($bahan) && is_array($bahan) ? count($bahan) : 0 ?></strong>
    </span>
</div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-striped table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th class="col-id">Id</th>
                <th class="col-nama">Nama Bahan</th>
                <th class="col-jumlah text-nowrap">Stok Sekarang</th>
                <th class="col-jumlah text-nowrap">Stok dalam Satuan Terkecil</th>
                <th class="col-jumlah text-nowrap">Status Stok</th>
                <th class="col-tanggal text-nowrap">Tanggal Masuk</th>
                <?php if ($mode === 'edit'): ?>
                    <th width="120" class="text-center print-action-col">Edit</th>
                <?php elseif ($mode === 'delete'): ?>
                    <th width="120" class="text-center print-action-col">Hapus</th>
                <?php endif; ?>
            </tr>
        </thead>

        <tbody>
            <?php if (empty($bahan)): ?>
                <tr>
                    <td colspan="<?= in_array($mode, ['edit', 'delete']) ? 7 : 6 ?>" class="text-center py-4">
                        <i class="fas fa-box-open fa-2x text-muted mb-2"></i><br>
                        <span class="text-muted">Tidak ada data bahan baku</span>
                    </td>
                </tr>
            <?php else: ?>
                <?php $no = 1; ?>
                <?php foreach ($bahan as $item): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td class="col-nama"><?= htmlspecialchars($item['nama_bahan']) ?></td>

                    <td>
                        <?= isset($item['stok_satuan_asli']) ? rtrim(rtrim($item['stok_satuan_asli'], '0'), '.') : '-' ?>
                        <?= htmlspecialchars($item['satuan_asli'] ?? '') ?>
                    </td>

                    <td>
                        <?php
                        if (isset($item['stok_perkecil'])) {
                            $stokKecil = rtrim(rtrim($item['stok_perkecil'], '0'), '.');
                            $satuan = strtolower($item['satuan_asli'] ?? '');
                            if ($satuan === 'kg') {
                                echo $stokKecil . ' gram';
                            } elseif ($satuan === 'liter' || $satuan === 'l' || $satuan === 'li') {
                                echo $stokKecil . ' ml';
                            } elseif ($satuan === 'box') {
                                echo $stokKecil . ' pcs';
                            } else {
                                echo $stokKecil;
                            }
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td>
                        <?php
                        $stokKecilVal = floatval($item['stok_perkecil'] ?? 0);
                        if ($stokKecilVal <= 0) {
                            echo '<span class="badge bg-danger">Habis</span>';
                        } elseif ($stokKecilVal <= 10) {
                            echo '<span class="badge bg-warning text-dark">Hampir Habis</span>';
                        } else {
                            echo '<span class="badge bg-primary">Aman</span>';
                        }
                        ?>
                    </td>
                    <td class="col-tanggal text-nowrap"><?= htmlspecialchars($item['tgl_masuk'] ?? '-') ?></td>

                    <?php if ($mode === 'edit'): ?>
                        <td class="text-center print-action-col">
                            <a href="index.php?page=bahan-baku&action=edit&id=<?= $item['id_bahan'] ?>" class="btn btn-primary btn-sm" title="Edit bahan">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    <?php elseif ($mode === 'delete'): ?>
                        <td class="text-center print-action-col">
                            <a
                                href="index.php?page=bahan-baku&action=delete&id=<?= $item['id_bahan'] ?>"
                                class="btn btn-danger btn-sm"
                                data-confirm="Yakin ingin menghapus bahan baku <?= htmlspecialchars($item['nama_bahan']) ?>?"
                                title="Hapus bahan">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    <?php endif; ?>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once 'app/views/templates/footer.php'; ?>
