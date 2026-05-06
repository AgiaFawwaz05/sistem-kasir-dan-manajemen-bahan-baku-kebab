<?php require_once 'app/views/templates/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-box me-2"></i>Tambah Bahan Baku</h1>
    <a href="index.php?page=bahan-baku" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tgl_masuk" class="form-label">Tanggal Input</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                            <input type="date" class="form-control" id="tgl_masuk" name="tgl_masuk"
                                value="<?= date('Y-m-d') ?>" readonly required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="nama_bahan" class="form-label">Nama Bahan Baku</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-leaf"></i></span>
                        <input list="bahanOptions" type="text" class="form-control" id="nama_bahan" name="nama_bahan"
                            placeholder="Masukkan nama bahan baku" required>
                    </div>
                    <datalist id="bahanOptions">
                        <?php foreach (($existingList ?? []) as $b): ?>
                            <option value="<?= htmlspecialchars($b['nama_bahan']) ?>"></option>
                        <?php endforeach; ?>
                    </datalist>
                    <div class="form-text text-muted">Ketik lalu pilih bahan yang sudah ada untuk menambah stok.</div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="stok_satuan_asli" class="form-label">Jumlah Stok Awal</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-warehouse"></i></span>
                            <input type="number" class="form-control" id="stok_satuan_asli" name="stok_satuan_asli"
                                min="0" value="0" placeholder="Stok awal, bisa 0">
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="satuan_asli" class="form-label">Satuan Utama</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-balance-scale"></i></span>
                            <select class="form-select" id="satuan_asli" name="satuan_asli" required>
                                <option value="">Pilih Satuan Utama</option>
                                <option value="kg">Kilogram (Kg)</option>
                                <option value="liter">Liter (L)</option>
                                <option value="box">Box</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="satuan_perkecil" class="form-label">Satuan Konversi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                            <select class="form-select" id="satuan_perkecil" name="satuan_perkecil">
                                <option value="">Pilih Satuan Konversi</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3" id="isiBoxWrapper" style="display:none;">
                        <label for="isi_per_box" class="form-label">Isi per Box/Pack (pcs)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-list-ol"></i></span>
                            <input type="number" class="form-control" id="isi_per_box" name="isi_per_box" min="1" value="1">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="stok_perkecil" class="form-label">Stok Konversi</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-calculator"></i></span>
                            <input type="number" class="form-control" id="stok_perkecil" name="stok_perkecil"
                                value="0" readonly>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i>Simpan Bahan
                </button>
                <a href="index.php?page=bahan-baku" class="btn btn-secondary">
                    <i class="fas fa-times me-1"></i>Batal
                </a>

                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <i class="fas fa-lightbulb me-1"></i>Info Penggunaan Form
            </div>
            <div class="card-body">
                <div class="d-flex align-items-start mb-3">
                    <i class="fas fa-calendar-check text-primary me-2 mt-1"></i>
                    <div>
                        <strong>Tanggal Input</strong><br>
                        Otomatis hari ini, tidak perlu diubah.
                    </div>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <i class="fas fa-boxes text-primary me-2 mt-1"></i>
                    <div>
                        <strong>Stok Awal</strong><br>
                        Isi jumlah di satuan besar (Kg, Box, Liter, dll). Boleh 0.
                    </div>
                </div>
                <div class="d-flex align-items-start mb-3">
                    <i class="fas fa-arrows-alt-v text-primary me-2 mt-1"></i>
                    <div>
                        <strong>Satuan Konversi</strong><br>
                        Terisi sesuai pilihan satuan utama, dipakai untuk stok kecil.
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <i class="fas fa-equals text-primary me-2 mt-1"></i>
                    <div>
                        <strong>Stok Konversi</strong><br>
                        Terhitung otomatis (stok utama × faktor konversi).
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Daftar konversi satuan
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
        ],
    };

    const stokUtamaInput = document.getElementById('stok_satuan_asli');
    const satuanUtamaDropdown = document.getElementById('satuan_asli');
    const satuanKonversiDropdown = document.getElementById('satuan_perkecil');
    const stokKonversiInput = document.getElementById('stok_perkecil');
    const isiBoxWrapper = document.getElementById('isiBoxWrapper');
    const isiBoxInput = document.getElementById('isi_per_box');

    // Isi dropdown konversi sesuai satuan utama
    satuanUtamaDropdown.addEventListener('change', function() {
        const satuanUtama = this.value;
        satuanKonversiDropdown.innerHTML = '<option value="">Pilih Satuan Konversi</option>';

        if (konversiSatuan[satuanUtama]) {
            konversiSatuan[satuanUtama].forEach(function(s) {
                let opt = document.createElement('option');
                opt.value = s.value;
                opt.textContent = s.text;
                opt.setAttribute('data-factor', s.factor);
                satuanKonversiDropdown.appendChild(opt);
            });
        }
        isiBoxWrapper.style.display = satuanUtama === 'box' ? 'block' : 'none';
        hitungKonversiStok();
    });

    // Hitung stok konversi
    function hitungKonversiStok() {
        const stokUtama = parseFloat(stokUtamaInput.value) || 0;
        const selectedOption = satuanKonversiDropdown.options[satuanKonversiDropdown.selectedIndex];
        let factor = selectedOption ? selectedOption.getAttribute('data-factor') : 1;
        if (satuanUtamaDropdown.value === 'box') {
            factor = parseFloat(isiBoxInput.value) || factor || 1;
            if (selectedOption) {
                selectedOption.setAttribute('data-factor', factor);
            }
        }
        factor = parseFloat(factor) || 1;
        stokKonversiInput.value = (stokUtama * factor).toFixed(0);
    }

    satuanKonversiDropdown.addEventListener('change', hitungKonversiStok);
    stokUtamaInput.addEventListener('input', hitungKonversiStok);
    isiBoxInput.addEventListener('input', hitungKonversiStok);

    // Hitung total harga
    const hargaInput = document.getElementById('harga_satuan');
    const jumlahInput = document.getElementById('jumlah_beli');
    const totalInput = document.getElementById('total_harga');

    function hitungTotal() {
        const harga = parseFloat(hargaInput.value) || 0;
        const jumlah = parseFloat(jumlahInput.value) || 0;
        totalInput.value = (harga * jumlah).toFixed(0);
    }

    hargaInput.addEventListener('input', hitungTotal);
    jumlahInput.addEventListener('input', hitungTotal);
    hitungTotal();
</script>

<?php require_once 'app/views/templates/footer.php'; ?>
