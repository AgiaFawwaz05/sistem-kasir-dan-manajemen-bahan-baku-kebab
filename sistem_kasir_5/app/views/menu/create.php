<?php require_once 'app/views/templates/header.php'; ?>

<?php
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit();
}

$allowed_roles = ['kasir', 'owner', 'admin'];
if (!in_array($_SESSION['user']['role'], $allowed_roles)) {
    header("Location: index.php?page=dashboard");
    exit();
}

$menu = []; // create tidak punya data sebelumnya
?>

<style>
.menu-form-bg {
    background: #c63832;
    border-radius: 16px;
    padding: 20px;
    color: #fff;
}
.menu-form-bg .card {
    background: #b1302b;
    border: none;
    border-radius: 14px;
}
.menu-form-bg input,
.menu-form-bg select {
    background: #fff;
    color: #333;
}
.resep-row {
    display: flex;
    gap: 10px;
    align-items: center;
    margin-bottom: 10px;
}
.resep-row .unit {
    min-width: 60px;
    color: #fff;
    font-size: 13px;
}
.chip {
    background: rgba(255,255,255,0.12);
    color: #fff;
    padding: 6px 10px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
}
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold text-danger mb-0">Tambah Menu</h2>
        <div class="text-muted small">Masukkan data menu baru</div>
    </div>
    <div>
        <a href="index.php?page=menu" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>
</div>

<div class="menu-form-bg">
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">

                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label text-white">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" placeholder="Contoh: Kebab Original" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Kategori</label>
                            <select name="kategori" id="kategoriSelect" class="form-select" required onchange="toggleNewCategoryInput()">
                                <option value="">Pilih Kategori</option>
                                <?php
                                $kategories = array_unique(array_column(($menus ?? []), 'kategori'));
                                sort($kategories);
                                foreach ($kategories as $kategori):
                                    if (!empty($kategori)): ?>
                                        <option value="<?= htmlspecialchars($kategori) ?>"><?= htmlspecialchars($kategori) ?></option>
                                <?php
                                    endif;
                                endforeach; ?>
                                <option value="new_category">+ Tambah Kategori Baru</option>
                            </select>

                            <div id="newCategoryInput" class="input-group mt-2" style="display:none;">
                                <input type="text" id="newCategory" class="form-control" placeholder="Nama Kategori Baru">
                                <button type="button" class="btn btn-outline-light" onclick="addNewCategory()">
                                    <i class="fas fa-check"></i>
                                </button>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Harga</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="harga" class="form-control" min="0" value="0">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Status</label>
                                <select name="status" class="form-select">
                                    <option value="tersedia">Tersedia</option>
                                    <option value="tidak tersedia">Tidak Tersedia</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Gambar Menu</label>
                            <input type="file" name="gambar_menu" class="form-control" accept="image/*">
                            <div class="form-text text-light">
                                Jika kosong akan memakai gambar default.
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex align-items-center justify-content-between">
                                <label class="form-label text-white mb-1">Resep / Komposisi</label>
                                <div class="chip"><i class="fas fa-info-circle"></i>Kurangi stok otomatis saat terjual</div>
                            </div>

                            <div id="resepContainer"></div>

                            <button type="button" class="btn btn-outline-light btn-sm mt-2" onclick="addResepRow()">
                                <i class="fas fa-plus me-1"></i>Tambah Bahan
                            </button>

                            <datalist id="bahanOptions">
                                <?php foreach (($bahanList ?? []) as $bahan): ?>
                                    <option data-id="<?= $bahan['id_bahan'] ?>" data-unit="<?= $bahan['satuan_asli'] ?>" value="<?= htmlspecialchars($bahan['nama_bahan']) ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>

                        <button type="submit" class="btn btn-light text-danger fw-bold">
                            <i class="fas fa-save me-1"></i>Simpan Menu
                        </button>
                        <a href="index.php?page=menu" class="btn btn-outline-light">Batal</a>

                    </form>

                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="text-white">Pratinjau</h6>

                    <div class="card menu-card">
                        <img src="gambar/tukang_kebab.png" class="card-img-top menu-img" alt="Preview">
                        <div class="card-body">
                            <h6 class="card-title mb-1">Nama Menu</h6>
                            <div class="text-muted small mb-1">Kategori</div>
                            <div class="price">Rp 0</div>
                        </div>
                    </div>

                    <div class="text-light small mt-3">
                        - Isi semua data dengan benar<br>
                        - Resep akan mengurangi stok secara otomatis<br>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleNewCategoryInput() {
    const s = document.getElementById('kategoriSelect');
    const d = document.getElementById('newCategoryInput');
    d.style.display = (s.value === 'new_category') ? 'flex' : 'none';
    s.required = (s.value !== 'new_category');
}

function addNewCategory() {
    const input = document.getElementById('newCategory');
    const val = input.value.trim();
    if (!val) return alert("Masukkan nama kategori");

    const select = document.getElementById('kategoriSelect');
    const option = new Option(val, val);
    // Cek duplikat
    for (let i = 0; i < select.options.length; i++) {
        if (select.options[i].text === val) {
            alert('Kategori sudah ada');
            select.selectedIndex = i;
            toggleNewCategoryInput();
            return;
        }
    }
    select.add(option, select.options.length - 1);
    select.value = val;
    input.value = '';
    toggleNewCategoryInput();
}

const bahanList = <?= json_encode($bahanList ?? []) ?>;

// Map untuk konversi satuan
const unitMap = {
    'kg': ['kg', 'gram'],
    'l': ['l', 'ml'],
    'liter': ['l', 'ml'],
    'box': ['box', 'pcs']
};

function findBahanById(id) {
    return bahanList.find(b => parseInt(b.id_bahan) === parseInt(id));
}

function populateUnitDropdown(selectElement, bahan, selectedUnit = null) {
    selectElement.innerHTML = ''; // Kosongkan opsi
    const satuanAsli = bahan ? bahan.satuan_asli.toLowerCase() : '';
    const units = unitMap[satuanAsli] || ['unit'];

    units.forEach(unit => {
        const option = new Option(unit, unit);
        if (unit === selectedUnit) {
            option.selected = true;
        }
        selectElement.add(option);
    });
}

function createRow(prefill = {}) {
    const wrapper = document.createElement('div');
    wrapper.className = 'resep-row';

    wrapper.innerHTML = `
        <input type="hidden" name="resep_id_bahan[]" class="resep-id" value="">
        <select name="resep_nama_bahan" class="form-select flex-grow-1 resep-name">
            <option value="">Pilih Bahan Baku...</option>
            ${bahanList.map(b => `<option value="${b.id_bahan}">${b.nama_bahan} (${b.stok_satuan_asli} ${b.satuan_asli})</option>`).join('')}
        </select>
        <div class="input-group" style="max-width:220px;">
            <input type="number" step="0.01" min="0" name="resep_qty[]" class="form-control resep-qty" placeholder="Jumlah">
            <select name="resep_unit[]" class="form-select resep-unit" style="max-width: 80px;"></select>
        </div>
        <button type="button" class="btn btn-outline-light btn-sm" onclick="this.parentElement.remove()" title="Hapus Bahan">
            <i class="fas fa-times"></i>
        </button>
    `;

    const nameDropdown = wrapper.querySelector('.resep-name');
    const idInput = wrapper.querySelector('.resep-id');
    const unitDropdown = wrapper.querySelector('.resep-unit');

    nameDropdown.addEventListener('change', () => {
        const selectedId = nameDropdown.value;
        const bahan = findBahanById(selectedId);
        idInput.value = selectedId;
        populateUnitDropdown(unitDropdown, bahan);
    });

    // Inisialisasi dropdown unit untuk baris pertama
    populateUnitDropdown(unitDropdown, null);

    return wrapper;
}

function addResepRow() {
    document.getElementById('resepContainer').appendChild(createRow());
}

document.addEventListener('DOMContentLoaded', () => {
    // Tambah satu baris kosong saat halaman dimuat
    addResepRow();

    // Listener untuk form submit
    document.querySelector('form').addEventListener('submit', function(e) {
        // Ambil ID bahan dari dropdown nama dan masukkan ke input hidden
        const resepRows = document.querySelectorAll('.resep-row');
        resepRows.forEach(row => {
            const nameDropdown = row.querySelector('.resep-name');
            const idInput = row.querySelector('.resep-id');
            idInput.value = nameDropdown.value;
        });

        // Validasi Kategori
        const select = document.getElementById('kategoriSelect');
        if (select.value === 'new_category' || select.value === '') {
            e.preventDefault();
            alert('Silakan pilih kategori yang valid atau tambahkan kategori baru.');
            return false;
        }
        return true;
    });
});
</script>

<?php require_once 'app/views/templates/footer.php'; ?>
