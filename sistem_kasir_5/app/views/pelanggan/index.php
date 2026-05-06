<?php 
require_once 'app/views/templates/header.php'; 

// --- PENTING: Otorisasi sudah ada di sini, ini sudah benar! ---
if ($_SESSION['user']['role'] !== 'admin') {
    header("Location: index.php?page=dashboard");
    exit();
}
// ----------------------------------------------------------------

// Mendapatkan parameter aksi (action) dari URL. 
// Default: 'view' (untuk tampilan normal/edit)
$action = $_GET['action'] ?? 'view'; 

// Cek apakah mode Hapus sedang aktif
$is_delete_mode = ($action === 'hapus');

// Asumsi variabel $users dan $search dilewatkan dari UserController
$users = $users ?? [];
$search = $search ?? '';

// --- START: Tampilan Sesuai Gambar ---
?>

<h3 class="mb-4">PENGELOLAAN AKUN 
    <?php if ($is_delete_mode): ?>
        <span class="text-danger fw-bold">(MODE HAPUS)</span>
    <?php endif; ?>
</h3>
<div class="row">
    
    <div class="col-md-3 mb-4">
        <div class="card p-4 text-center" style="background-color: #C0392B; border-radius: 10px; min-height: 400px;">
            
            <div class="user-info-sidebar text-white p-3 mb-4" style="background: rgba(255,255,255,0.2); border-radius: 8px;">
                <div class="mb-2">
                    <div class="mx-auto d-inline-block" style="background: white; border-radius: 50%; padding: 10px;">
                        <i class="fas fa-user text-dark" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <h6 class="mb-0 fw-bold">Admin</h6>
            </div>
            
            <div class="d-grid gap-3">
                
                <!-- Tombol Tambah Akun (Arahkan ke action=create) -->
                <a href="index.php?page=user&action=create" 
                   class="btn btn-lg fw-bold 
                   <?= (!$is_delete_mode) ? 'active-sidebar-btn' : 'inactive-sidebar-btn'; ?>" 
                   style="background-color: #F8F4E5; color: #C0392B; border: none; padding: 1rem;">
                    Tambah Akun
                </a>
                
                <!-- Tombol Edit (Arahkan ke view normal atau action=edit_list jika ada) -->
                <a href="index.php?page=user" 
                   class="btn btn-lg fw-bold 
                   <?= ($action === 'view' || $action === 'edit') ? 'active-sidebar-btn' : 'inactive-sidebar-btn'; ?>" 
                   style="background-color: #F8F4E5; color: #C0392B; border: none; padding: 1rem;">
                    Edit
                </a>
                
                <!-- TOMBOL HAPUS UTAMA (Mengaktifkan Mode Hapus) -->
                <a href="index.php?page=user&action=hapus" 
                   class="btn btn-lg fw-bold 
                   <?= ($is_delete_mode) ? 'active-sidebar-btn-delete' : 'inactive-sidebar-btn'; ?>" 
                   style="background-color: #F8F4E5; color: <?= ($is_delete_mode) ? '#B42323' : '#C0392B'; ?>; border: none; padding: 1rem; font-weight: bold;">
                    Hapus
                </a>

                <!-- TAMBAHAN: Tombol Logout -->
                <a href="index.php?page=user&action=logout" 
                   class="btn btn-lg fw-bold text-center" 
                   style="background-color: #C0392B; color: #F8F4E5; border: 2px solid #F8F4E5; padding: 1rem; margin-top: 1rem;">
                    LOGOUT
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <div class="card p-4"> <!-- Tambahkan padding pada card -->
            
            <!-- Tambahkan Judul/Pencarian di sini jika diperlukan -->
            <div class="mb-4">
                <h4 class="card-title text-uppercase fw-bold">AKUN</h4>
                <!-- Form Pencarian -->
                <form method="GET" action="index.php">
                    <input type="hidden" name="page" value="user">
                    <input type="hidden" name="action" value="<?= htmlspecialchars($action); ?>">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari user (Exact Match)" value="<?= htmlspecialchars($search); ?>">
                        <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>
    
            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>ID</th>
                            <th>USERNAME</th>
                            <!-- Kolom Password HANYA ditampilkan di Mode Hapus -->
                            <?php if ($is_delete_mode): ?>
                                <th>PASSWORD</th>
                            <?php endif; ?>
                            <th>ROLE</th>
                            <!-- Kolom AKSI HANYA ditampilkan di Mode Hapus -->
                            <?php if ($is_delete_mode): ?>
                                <th class="text-center">AKSI</th> 
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Asumsi data user ada di variabel $users
                        if (!empty($users)): 
                            foreach ($users as $user):
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($user['id_user'] ?? $user['id']); ?></td>
                            <td><?= htmlspecialchars($user['username']); ?></td>
                            
                            <?php if ($is_delete_mode): ?>
                                <!-- Tampilkan Password jika mode Hapus aktif -->
                                <td><?= htmlspecialchars($user['password'] ?? '**********'); ?></td>
                            <?php endif; ?>
                            
                            <td>
                                <!-- Badge Role/Level -->
                                <?php 
                                    $role = strtolower($user['role']);
                                    $badge_class = 'badge ';
                                    if ($role == 'admin') $badge_class .= 'bg-danger';
                                    else if ($role == 'owner') $badge_class .= 'bg-primary';
                                    else $badge_class .= 'bg-secondary';
                                ?>
                                <span class="<?= $badge_class; ?>">
                                    <?= htmlspecialchars(strtoupper($user['role'])); ?>
                                </span>
                            </td>
                            
                            <?php if ($is_delete_mode): ?>
                            <td class="text-center">
                                <!-- Tombol Hapus (Ikon tempat sampah) hanya muncul saat mode HAPUS aktif -->
                                <a href="index.php?page=user&action=delete_confirm&id=<?= htmlspecialchars($user['id_user'] ?? $user['id']); ?>" 
                                   class="btn btn-danger btn-sm" 
                                   title="Hapus Akun">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php 
                            endforeach;
                        else: 
                        ?>
                        <tr>
                            <!-- Kolom colspan disesuaikan dengan mode Hapus (5 kolom) atau Normal (3 kolom: ID, USERNAME, ROLE) -->
                            <td colspan="<?= $is_delete_mode ? '5' : '3'; ?>" class="text-center">Tidak ada data user</td> 
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
        </div>
    </div>
</div>

<?php require_once 'app/views/templates/footer.php'; ?>