<?php require_once 'app/views/templates/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-box me-2"></i>Edit Bahan Baku</h1>
    <a href="index.php?page=bahan-baku" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST">

                <?php
                    // DATA DARI CONTROLLER
                    $id_bahan      = $bahan['id_bahan'];
                    $nama_bahan    = $bahan['nama_bahan'];
                    // Hilangkan .00 agar tampil apa adanya (misal 3 bukan 3.00)
                    $stok_satuan_asli = rtrim(rtrim($bahan['stok_satuan_asli'], '0'), '.');
                    $satuan_asli   = $bahan['satuan_asli'];
                    $satuan_kecil  = rtrim(rtrim($bahan['stok_perkecil'], '0'), '.');
                    $tgl_masuk     = $bahan['tgl_masuk'];
                ?>

                <input type="hidden" name="id_bahan" value="<?= $id_bahan ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tgl_masuk" class="form-label">Tanggal Input</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                            <input type="date" class="form-control" name="tgl_masuk"
                                value="<?= $tgl_masuk ?>" readonly required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="nama_bahan" class="form-label">Nama Bahan Baku</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-box"></i></span>
                        <input type="text" class="form-control" name="nama_bahan"
                            value="<?= $nama_bahan ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="stok_satuan_asli" class="form-label">Jumlah Stok</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-warehouse"></i></span>
                            <input type="number" class="form-control" id="stok_satuan_asli" name="stok_satuan_asli"
                                min="0" value="<?= $stok_satuan_asli ?>" required>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="satuan_asli" class="form-label">Satuan Utama</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-balance-scale"></i></span>
                            <select class="form-select" id="satuan_asli" name="satuan_asli" required>
                                <option value="kg"    <?= $satuan_asli === 'kg' ? 'selected' : '' ?>>Kilogram (Kg)</option>
                                <option value="liter" <?= $satuan_asli === 'liter' ? 'selected' : '' ?>>Liter (L)</option>
                                <option value="box"   <?= $satuan_asli === 'box' ? 'selected' : '' ?>>Box</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="satuan_konversi" class="form-label">Satuan Konversi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                            <select class="form-select" id="satuan_konversi" name="satuan_konversi" required>
                                <!-- otomatis diisi lewat JS -->
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="satuan_stok" class="form-label">Stok Konversi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-calculator"></i></span>
                            <input type="number" class="form-control" id="satuan_kecil" name="stok_perkecil"
                                value="<?= $satuan_kecil ?>" readonly required>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Update Bahan
                </button>
                <a href="index.php?page=bahan-baku" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i>Batal
                </a>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
const konversiSatuan = {
    'kg': [
        { value: 'gram', text: 'Gram (g)', factor: 1000 },
        { value: 'ons', text: 'Ons', factor: 10 }
    ],
    'liter': [
        { value: 'ml', text: 'Mililiter (mL)', factor: 1000 },
        { value: 'cc', text: 'cc', factor: 1000 }
    ],
    'box': [
        { value: 'pcs', text: 'Pieces (Pcs)', factor: 12 },
        { value: 'pack', text: 'Pack', factor: 4 }
    ]
};

const selectedSatuanKecil =null ;

const stokUtamaInput = document.getElementById('stok_satuan_asli');
const satuanUtamaDropdown = document.getElementById('satuan_asli');
const satuanKonversiDropdown = document.getElementById('satuan_konversi');
const stokKonversiInput = document.getElementById('satuan_kecil');

function loadSatuanKonversi() {
    let utama = satuanUtamaDropdown.value;
    satuanKonversiDropdown.innerHTML = '';

    konversiSatuan[utama].forEach((opt, i) => {
    let o = document.createElement('option');
    o.value = opt.value;
    o.textContent = opt.text;
    o.dataset.factor = opt.factor;

    // Pilih opsi pertama sebagai default
    if (i === 0) o.selected = true;

    satuanKonversiDropdown.appendChild(o);
});

}

function hitungKonversiStok() {
    const stok = parseFloat(stokUtamaInput.value) || 0;
    const factor = parseFloat(satuanKonversiDropdown.selectedOptions[0].dataset.factor);
    stokKonversiInput.value = (stok * factor).toFixed(0);
}


satuanUtamaDropdown.addEventListener('change', loadSatuanKonversi);
stokUtamaInput.addEventListener('input', hitungKonversiStok);
satuanKonversiDropdown.addEventListener('change', hitungKonversiStok);

loadSatuanKonversi();
</script>

<?php require_once 'app/views/templates/footer.php'; ?>
