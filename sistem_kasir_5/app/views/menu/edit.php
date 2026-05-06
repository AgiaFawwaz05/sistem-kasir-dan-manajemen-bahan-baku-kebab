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

$menu = $menu ?? [];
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
        <h2 class="fw-bold text-danger mb-0">Edit Menu</h2>
        <div class="text-muted small">Perbarui data menu</div>
    </div>
    <div>
        <a href="index.php?page=menu&mode=edit" class="btn btn-secondary">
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
                        <input type="hidden" name="old_gambar_menu" value="<?= htmlspecialchars($menu['gambar_menu'] ?? '') ?>">

                        <div class="mb-3">
                            <label class="form-label text-white">Nama Menu</label>
                            <input type="text" name="nama_menu" class="form-control" value="<?= htmlspecialchars($menu['nama_menu'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Kategori</label>
                            <select name="kategori" id="kategoriSelect" class="form-select" required onchange="toggleNewCategoryInput()">
                                <option value="">Pilih Kategori</option>
                                <?php
                                $kategories = array_unique(array_column(($menus ?? []), 'kategori'));
                                sort($kategories);
                                foreach ($kategories as $kategori):
                                    if (!empty($kategori)):
                                        $selected = ($menu['kategori'] ?? '') === $kategori ? 'selected' : '';
                                ?>
                                    <option value="<?= htmlspecialchars($kategori) ?>" <?= $selected ?>><?= htmlspecialchars($kategori) ?></option>
                                <?php
                                    endif;
                                endforeach;
                                ?>
                                <option value="new_category">+ Tambah Kategori Baru</option>
                            </select>
                            <div id="newCategoryInput" class="input-group mt-2" style="display: none;">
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
                                    <input type="number" name="harga" class="form-control" min="0" value="<?= htmlspecialchars($menu['harga'] ?? 0) ?>">
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label text-white">Status</label>
                                <select name="status" class="form-select">
                                    <option value="tersedia" <?= ($menu['status'] ?? '') === 'tersedia' ? 'selected' : '' ?>>Tersedia</option>
                                    <option value="tidak tersedia" <?= ($menu['status'] ?? '') === 'tidak tersedia' ? 'selected' : '' ?>>Tidak Tersedia</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-white">Gambar Menu</label>
                            <input type="file" name="gambar_menu" class="form-control" accept="image/*">
                            <div class="form-text text-light">
                                Biarkan kosong jika tidak ingin mengganti. (jpg/png/webp, maks ±2MB)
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
                                    <option data-id="<?= $bahan['id_bahan'] ?>" data-unit="<?= htmlspecialchars($bahan['satuan_asli'] ?? 'unit') ?>" value="<?= htmlspecialchars($bahan['nama_bahan']) ?>"></option>
                                <?php endforeach; ?>
                            </datalist>
                        </div>

                        <button type="submit" class="btn btn-light text-danger fw-bold">
                            <i class="fas fa-save me-1"></i>Update Menu
                        </button>
                        <a href="index.php?page=menu&mode=edit" class="btn btn-outline-light">Batal</a>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <h6 class="text-white">Pratinjau Saat Ini</h6>
                    <div class="card menu-card">
                        <?php $img = !empty($menu['gambar_menu']) ? $menu['gambar_menu'] : 'gambar/tukang_kebab.png'; ?>
                        <img src="<?= htmlspecialchars($img) ?>" class="card-img-top menu-img" alt="Preview">
                        <div class="card-body">
                            <h6 class="card-title mb-1"><?= htmlspecialchars($menu['nama_menu'] ?? 'Nama Menu') ?></h6>
                            <div class="text-muted small mb-1"><?= htmlspecialchars($menu['kategori'] ?? 'Kategori') ?></div>
                            <div class="price">Rp <?= number_format($menu['harga'] ?? 0, 0, ',', '.') ?></div>
                        </div>
                    </div>
                    <div class="text-light small mt-3">
                        - Kosongkan upload jika tidak ganti gambar.<br>
                        - Harga dalam rupiah tanpa titik/koma.<br>
                        - Status “Tidak Tersedia” bisa dipakai untuk menandai stok habis.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Function to toggle new category input
function toggleNewCategoryInput() {
    const select = document.getElementById('kategoriSelect');
    const newCategoryDiv = document.getElementById('newCategoryInput');
    if (select.value === 'new_category') {
        newCategoryDiv.style.display = 'flex';
        select.required = false;
    } else {
        newCategoryDiv.style.display = 'none';
        select.required = true;
    }
}

// Function to add new category
function addNewCategory() {
    const newCategoryInput = document.getElementById('newCategory');
    const newCategory = newCategoryInput.value.trim();

    if (newCategory === '') {
        alert('Mohon masukkan nama kategori');
        return;
    }

    const select = document.getElementById('kategoriSelect');

    // Check if category already exists
    for (let i = 0; i < select.options.length; i++) {
        if (select.options[i].text === newCategory) {
            alert('Kategori sudah ada');
            select.selectedIndex = i;
            toggleNewCategoryInput();
            return;
        }
    }

    // Add new option
    const option = new Option(newCategory, newCategory);
    select.add(option, select.options.length - 1); // Add before the last option

    // Select the new option
    select.selectedIndex = select.options.length - 2;

    // Hide the input
    toggleNewCategoryInput();

    // Clear the input for next time
    newCategoryInput.value = '';
}

// Handle form submission to include new category if needed
document.querySelector('form').addEventListener('submit', function(e) {
    const select = document.getElementById('kategoriSelect');
    if (select.value === 'new_category') {
        e.preventDefault();
        alert('Silakan pilih kategori atau tambahkan kategori baru');
        return false;
    }
    return true;
});

const bahanList = <?= json_encode($bahanList ?? []) ?>;
const existingResep = <?= json_encode($resep ?? []) ?>;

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

function populateUnitDropdown(selectElement, bahan, selectedUnit) {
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

    const bahanTerpilih = findBahanById(prefill.id_bahan);

    wrapper.innerHTML = `
        <input type="hidden" name="resep_id_bahan[]" class="resep-id" value="${prefill.id_bahan || ''}">
        <select name="resep_nama_bahan" class="form-select flex-grow-1 resep-name">
            <option value="">Pilih Bahan Baku...</option>
            ${bahanList.map(b => `<option value="${b.id_bahan}" ${parseInt(prefill.id_bahan) === parseInt(b.id_bahan) ? 'selected' : ''}>${b.nama_bahan} (${b.stok_satuan_asli} ${b.satuan_asli})</option>`).join('')}
        </select>
        <div class="input-group" style="max-width:220px;">
            <input type="number" step="0.01" min="0" name="resep_qty[]" class="form-control resep-qty" placeholder="Jumlah" value="${prefill.jumlah_pemakaian || ''}">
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

    // Isi dropdown unit saat baris dibuat (untuk prefill)
    populateUnitDropdown(unitDropdown, bahanTerpilih, prefill.satuan_pemakaian);

    return wrapper;
}

function addResepRow(prefill = {}) {
    const container = document.getElementById('resepContainer');
    container.appendChild(createRow(prefill));
}

document.addEventListener('DOMContentLoaded', () => {
    // Map satuan besar ke satuan terkecilnya
    const smallestUnitMap = {
        'kg': 'gram', 'l': 'ml', 'liter': 'ml', 'box': 'pcs'
    };

    if (existingResep.length > 0) {
        existingResep.forEach(item => {
            const bahan = findBahanById(item.id_bahan);
            let unitToSelect = 'unit';
            if (bahan) {
                unitToSelect = smallestUnitMap[bahan.satuan_asli.toLowerCase()] || 'unit';
            }

            addResepRow({
                id_bahan: item.id_bahan,
                jumlah_pemakaian: item.jumlah_pemakaian, // Ini sudah dalam satuan terkecil
                satuan_pemakaian: unitToSelect // Pilih satuan terkecil di dropdown
            });
        });
    } else {
        // Tambah satu baris kosong jika tidak ada resep
        addResepRow();
    }

    // Listener untuk form submit agar ID bahan dari dropdown nama dimasukkan ke hidden input
    document.querySelector('form').addEventListener('submit', function(e) {
        const resepRows = document.querySelectorAll('.resep-row');
        resepRows.forEach(row => {
            const nameDropdown = row.querySelector('.resep-name');
            const idInput = row.querySelector('.resep-id');
            idInput.value = nameDropdown.value;
        });

        // Validasi Kategori
        const select = document.getElementById('kategoriSelect');
        if (select.value === 'new_category') {
            e.preventDefault();
            alert('Silakan pilih kategori atau tambahkan kategori baru yang valid.');
            return false;
        }
        return true;
    });
});</script>

<?php require_once 'app/views/templates/footer.php'; ?>
