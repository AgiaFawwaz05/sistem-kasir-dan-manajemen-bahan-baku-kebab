<?php require_once 'app/views/templates/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-shopping-basket me-2"></i>Pembelian Bahan Baku</h1>
    <a href="index.php?page=bahan-baku" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Kembali
    </a>
</div>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Pilih Bahan Baku</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-leaf"></i></span>
                            <select class="form-select" name="id_bahan" required>
                                <option value="">-- pilih bahan --</option>
                                <?php foreach (($existingList ?? []) as $b): ?>
                                    <option value="<?= $b['id_bahan'] ?>">
                                        <?= htmlspecialchars($b['nama_bahan']) ?> (<?= htmlspecialchars($b['satuan_asli']) ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Beli (satuan besar)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-sort-numeric-up"></i></span>
                                <input type="number" class="form-control" name="jumlah_beli" min="0" step="0.01" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Beli</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                <input type="date" class="form-control" name="tgl_beli" value="<?= date('Y-m-d') ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konversi ke</label>
                            <select class="form-select" name="satuan_perkecil">
                                <option value="">Ikuti default satuan (otomatis)</option>
                                <option value="gram">Gram</option>
                                <option value="ons">Ons</option>
                                <option value="ml">Mililiter</option>
                                <option value="pcs">Pcs</option>
                                <option value="pack">Pack</option>
                            </select>
                            <small class="text-muted">Pilih sesuai kebutuhan; jika kosong sistem pakai default per satuan.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Isi per Box/Pack (opsional)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-list-ol"></i></span>
                                <input type="number" class="form-control" name="isi_per_box" min="1" value="1">
                            </div>
                            <small class="text-muted">Diisi bila satuan besar = box/pack untuk hitung ke pcs.</small>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Harga Satuan</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="harga_satuan" name="harga_satuan" min="0" value="0">
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Total Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="total_harga" name="total_harga" value="0" readonly>
                            </div>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save me-1"></i>Simpan Pembelian
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <i class="fas fa-info-circle me-1"></i>Panduan singkat
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>Pilih bahan yang sudah terdaftar.</li>
                    <li>Jumlah beli memakai satuan besar (kg, liter, box).</li>
                    <li>Konversi otomatis ke satuan kecil sesuai pilihan.</li>
                    <li>Isi per box digunakan agar pcs sesuai isi box/pack.</li>
                    <li>Setelah simpan, stok bahan akan bertambah otomatis.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
const hargaInput = document.getElementById('harga_satuan');
const totalInput = document.getElementById('total_harga');
const jumlahInput = document.querySelector('input[name="jumlah_beli"]');

function hitungTotal() {
    const harga = parseFloat(hargaInput.value) || 0;
    const jumlah = parseFloat(jumlahInput.value) || 0;
    totalInput.value = (harga * jumlah).toFixed(0);
}

hitungTotal();
hargaInput.addEventListener('input', hitungTotal);
jumlahInput.addEventListener('input', hitungTotal);
</script>

<?php require_once 'app/views/templates/footer.php'; ?>

