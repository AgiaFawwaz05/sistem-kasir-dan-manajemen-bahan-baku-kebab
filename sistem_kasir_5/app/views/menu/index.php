


<?php require_once 'app/views/templates/header.php'; ?>

<?php
// Boleh diakses owner/kasir seperti bahan baku; sesuaikan jika perlu
if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit();
}

$allowed_roles = ['kasir', 'owner', 'admin'];
if (!in_array($_SESSION['user']['role'], $allowed_roles)) {
    header("Location: index.php?page=dashboard");
    exit();
}

$menus = $menus ?? [];
?>

<style>
.menu-hero {
    background: linear-gradient(120deg, #f6d7c4 0%, #f7e5d8 50%, #fdf9f6 100%);
    border-radius: 16px;
    padding: 18px 20px;
    border: 1px solid #f0d5c2;
}
.menu-card {
    border-radius: 14px;
    border: 1px solid #e9e5e0;
    box-shadow: 0 8px 18px rgba(0,0,0,0.06);
    transition: transform .15s ease, box-shadow .15s ease;
}
.menu-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 22px rgba(0,0,0,0.08);
}
.menu-img {
    height: 120px;
    object-fit: cover;
}
.price {
    color: #d9534f;
    font-weight: 700;
}

/* ===== DETAIL POPUP ===== */
.detail-overlay {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.45);
    display: none;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

.detail-box {
    background: #fff;
    width: 90%;
    max-width: 380px;
    padding: 18px;
    border-radius: 16px;
    box-shadow: 0 8px 30px rgba(0,0,0,0.15);
    animation: fadeUp .25s ease;
    position: relative;
    z-index: 10000; /* 👈 WAJIB */
}

.detail-close {
    position: absolute;
    top: 8px;
    right: 12px;
    background: transparent;
    border: none;
    font-size: 22px;
    cursor: pointer;
}

.detail-img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    border-radius: 12px;
}

@keyframes fadeUp {
    from { transform: translateY(20px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}

</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h2 class="fw-bold mb-1">Menu</h2>
        <div class="text-muted">Daftar menu Tersedia</div>
        <?php if (($mode ?? 'view') !== 'view'): ?>
            <div class="text-muted small">Mode: <?= htmlspecialchars($mode ?? 'view') ?></div>
        <?php endif; ?>
    </div>
    <div class="print-hidden d-flex gap-2">
        <div class="btn-group">
            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                Mode
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item <?= ($mode??'view')==='view'?'active':''; ?>" href="index.php?page=menu">Lihat</a></li>
                <li><a class="dropdown-item <?= ($mode??'view')==='edit'?'active':''; ?>" href="index.php?page=menu&mode=edit">Edit</a></li>
                <li><a class="dropdown-item <?= ($mode??'view')==='delete'?'active':''; ?>" href="index.php?page=menu&mode=delete">Hapus</a></li>
            </ul>
        </div>
        <a href="index.php?page=menu&action=create" class="btn btn-danger">
            <i class="fas fa-plus me-1"></i>Tambah Menu
        </a>
    </div>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <input type="hidden" name="page" value="menu">
            <input type="hidden" name="mode" value="<?= htmlspecialchars($mode ?? 'view') ?>">

            <div class="col-md-4">
                <label class="form-label small mb-1">Kata Kunci</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" name="search" placeholder="Cari menu..." value="<?= htmlspecialchars($search ?? '') ?>">
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label small mb-1">Kategori</label>
                <select class="form-select" name="kategori">
                    <option value="">Semua Kategori</option>
                    <?php
                    $kategories = array_unique(array_column($menus, 'kategori'));
                    sort($kategories);
                    foreach ($kategories as $kategori):
                        $selected = (isset($_GET['kategori']) && $_GET['kategori'] === $kategori) ? 'selected' : '';
                    ?>
                        <option value="<?= htmlspecialchars($kategori) ?>" <?= $selected ?>><?= htmlspecialchars($kategori) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small mb-1">Status</label>
                <select class="form-select" name="status">
                    <option value="">Semua Status</option>
                    <option value="Tersedia" <?= (isset($_GET['status']) && $_GET['status'] === 'Tersedia') ? 'selected' : '' ?>>Tersedia</option>
                    <option value="Tidak Tersedia" <?= (isset($_GET['status']) && $_GET['status'] === 'Tidak Tersedia') ? 'selected' : '' ?>>Tidak Tersedia</option>
                </select>
            </div>

            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
            </div>

            <?php if (!empty($_GET['search']) || !empty($_GET['kategori']) || !empty($_GET['status'])): ?>
            <div class="col-12">
                <a href="index.php?page=menu&mode=<?= htmlspecialchars($mode ?? 'view') ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times me-1"></i> Reset Pencarian
                </a>
            </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="row g-3">

    <?php if (empty($menus)): ?>

        <div class="col-12">

            <div class="alert alert-info">Belum ada data menu.</div>

        </div>

    <?php else: ?>

        <?php foreach ($menus as $menu):

            $img = !empty($menu['gambar_menu']) ? $menu['gambar_menu'] : 'gambar/tukang_kebab.png';

        ?>

        <div class="col-6 col-md-4 col-lg-3">

            <div class="card menu-card"
                <?php if ($mode === 'view'): ?>
                    onclick="showDetail(
                        '<?= htmlspecialchars($menu['nama_menu']) ?>',
                        '<?= htmlspecialchars($menu['kategori']) ?>',
                        'Rp <?= number_format($menu['harga'], 0, ',', '.') ?>',
                        '<?= htmlspecialchars($menu['status']) ?>',
                        '<?= htmlspecialchars($img) ?>',
                        '<?= htmlspecialchars($menu['resep'] ?? '') ?>'
                    )" style="cursor:pointer;"
                <?php endif; ?>
            >



                <img src="<?= htmlspecialchars($img) ?>" class="card-img-top menu-img" alt="<?= htmlspecialchars($menu['nama_menu']) ?>">

                <div class="card-body">

                    <div class="d-flex align-items-start justify-content-between gap-2">

                        <div>

                            <h6 class="card-title mb-1"><?= htmlspecialchars($menu['nama_menu']) ?></h6>

                            <div class="text-muted small mb-1"><?= htmlspecialchars($menu['kategori'] ?? '-') ?></div>

                            <div class="price">Rp <?= number_format($menu['harga'] ?? 0, 0, ',', '.') ?></div>

                        </div>

                        <?php
                        $statusText = $menu['status'] ?? '-';
                        $stokHabis = !empty($menu['out_of_stock']);
                        $badgeClass = $stokHabis ? 'bg-danger' : 'bg-primary';
                        ?>
                        <span class="badge <?= $badgeClass ?>">
                            <?= $stokHabis ? 'Bahan Habis' : htmlspecialchars($statusText) ?>
                        </span>

                    </div>

                    <?php if (($mode ?? 'view') !== 'view'): ?>

                        <div class="d-flex gap-2 mt-2 print-hidden">

                            <?php if (($mode ?? 'view') === 'edit'): ?>

                            <a href="index.php?page=menu&action=edit&id=<?= $menu['id_menu'] ?? '' ?>" class="btn btn-warning btn-sm w-100" onclick="event.stopPropagation()">

                                <i class="fas fa-pen me-1"></i>Edit

                            </a>

                            <?php endif; ?>

                            <?php if (($mode ?? 'view') === 'delete'): ?>

                            <a href="index.php?page=menu&action=delete&id=<?= $menu['id_menu'] ?? '' ?>" class="btn btn-outline-danger btn-sm w-100"
                               data-confirm="Yakin ingin menghapus menu <?= htmlspecialchars($menu['nama_menu']) ?>?" onclick="event.stopPropagation()">

                                <i class="fas fa-trash me-1"></i>Hapus

                            </a>

                            <?php endif; ?>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </div>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

<!-- DETAIL POPUP -->
<div id="detailModal" class="detail-overlay">
    <div class="detail-box" onclick="event.stopPropagation()">
        <button class="detail-close" onclick="closeDetail()">×</button>

        <img id="detailImg" class="detail-img" alt="Menu">

        <h5 id="detailName" class="mt-3"></h5>
        <div id="detailKategori" class="text-muted mb-1"></div>
        <div id="detailHarga" class="fw-bold mb-2"></div>
        <span id="detailStatus" class="badge"></span>
        <hr>
        <div class="fw-bold mb-1">Resep / Bahan:</div>
        <div id="detailResep" class="small text-muted"></div>
    </div>
</div>

<script>
function showDetail(nama, kategori, harga, status, gambar, resepString) {
    document.getElementById("detailName").innerText = nama;
    document.getElementById("detailKategori").innerText = kategori;
    document.getElementById("detailHarga").innerText = harga;
    document.getElementById("detailImg").src = gambar;

    let box = document.getElementById("detailResep");
    box.innerHTML = "";

    if (resepString && resepString.trim() !== "") {
        let items = resepString.split("|");
        items.forEach(item => {
            let [namaBahan, qty, satuan] = item.split(":");
            box.innerHTML += `<div>• ${namaBahan} — ${qty} ${satuan}</div>`;
        });
    } else {
        box.innerHTML = "<i>Tidak ada resep</i>";
    }

    let badge = document.getElementById("detailStatus");
    badge.innerText = status;
    badge.className = "badge " + (status.toLowerCase() === "tersedia" ? "bg-primary" : "bg-danger");

    document.getElementById("detailModal").style.display = "flex";
}

function closeDetail() {
    document.getElementById("detailModal").style.display = "none";
}

window.onclick = function(e) {
    const modal = document.getElementById("detailModal");
    if (e.target === modal) modal.style.display = "none";
};
</script>

<?php require_once 'app/views/templates/footer.php'; ?>
