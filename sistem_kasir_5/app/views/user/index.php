<?php
// Pastikan variabel $mode didefinisikan. Default: 'view'
$mode = $mode ?? 'view'; 
$users = $users ?? []; 
?>
<?php
$flashSuccess = $_SESSION['success'] ?? null;
$flashError   = $_SESSION['error'] ?? null;
if (isset($_SESSION['success'])) unset($_SESSION['success']);
if (isset($_SESSION['error'])) unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun | SISTEM PBO</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        /* Gaya Kustom (Sesuai dengan layout yang terlihat di screenshot) */
        body {
            background-color: #F8F4E5; 
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }
        .sidebar {
            background-color: #A52A2A; /* Merah Marun */
            min-height: 100vh;
            color: white;
            padding: 20px;
        }
        .sidebar-item {
            margin-bottom: 10px;
        }
        .sidebar-link {
            display: block;
            padding: 10px 15px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            transition: background-color 0.2s;
            font-weight: bold;
        }
        .sidebar-link:hover, .sidebar-link.active {
            background-color: #D2691E; /* Coklat lebih terang */
            color: white;
        }
        .main-content {
            padding: 30px;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        h2.title {
            color: #A52A2A;
            font-weight: bold;
            margin-bottom: 30px;
        }
        .table-responsive {
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .action-button {
            width: 100%;
            height: 60px;
            font-size: 1.1rem;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 15px;
            border-radius: 10px;
        }
        /* Style untuk panel aksi di sebelah kanan navigasi */
        .action-panel {
            background-color: #A52A2A; 
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
            text-align: center;
        }
        .action-panel-user {
            padding: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 15px;
        }
        .action-panel-btn {
            background-color: #CC4444; /* Merah yang sedikit lebih cerah dari panel */
            color: white;
            border: none;
            transition: background-color 0.2s;
        }
        .action-panel-btn:hover {
            background-color: #D2691E;
            color: white;
        }
        .action-panel-btn.btn-hapus {
            background-color: #B42323; /* Merah untuk Hapus */
        }
        .action-panel-btn.btn-hapus:hover {
            background-color: #8c1a1a;
        }
        .badge-admin {
            background-color: #A52A2A;
            color: white;
        }
        .badge-owner {
            background-color: #4682B4;
            color: white;
        }
        .badge-kasir {
            background-color: #4682B4;
            color: white;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- Sidebar / Navigasi Kiri (Disarankan ada di Template/Header) -->
    <!-- Saya hanya menampilkan bagian yang relevan dengan Aksi Hapus -->
    
    <div class="container-fluid main-content">
        <h2 class="title">PENGELOLAAN AKUN</h2>
        
        <div class="row">
            <!-- Kolom Navigasi Aksi (Sesuai Screenshot Kiri) -->
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="action-panel">
                    <!-- Contoh Info User (Admin
                     
                    ) -->
                    <div class="action-panel-user">
                        <i class="fas fa-user-circle fa-3x mb-2 text-white"></i>
                        <h5 class="text-white">Admin</h5>
                    </div>
                    
                    <!-- Tombol Aksi Kanan -->
                    <a href="index.php?page=user&action=create" class="btn action-panel-btn action-button">
                        Tambah Akun
                    </a>
                  <a href="index.php?page=user&action=edit" 
                    class="btn action-panel-btn action-button <?= $mode === 'edit' ? 'active' : ''; ?>"> Edit Akun
                    </a>
                    
                    <a href="index.php?page=user&action=lihat_akun" 
                         class="btn action-panel-btn action-button <?= $mode === 'view' ? 'active' : ''; ?>"> Lihat Akun
                    </a>
                    
                    <!-- ini jan dihaous -->
                    <a href="index.php?page=user&action=delete_list" 
                       class="btn action-panel-btn action-button btn-hapus <?= $mode === 'delete' ? 'active' : ''; ?>">
                        Hapus Akun
                    </a>
                    <a href="index.php?page=logout" 
                    class="btn btn-lg fw-bold text-center"
                    style="background-color:#C0392B; color:#F8F4E5; border:2px solid #F8F4E5; padding:1rem; margin-top:1rem;">
                    LOGOUT
                    </a>
                </div>
            </div>

            <!-- Kolom Data Akun (Sesuai Screenshot Kanan) -->
            <div class="col-lg-9 col-md-8">
                <div class="card p-4">
                    <h4 class="card-title text-uppercase fw-bold mb-4">
                        AKUN 
                        <?php if ($mode === 'delete'): ?>
                            <span class="text-danger">(MODE HAPUS)</span>
                        <?php elseif ($mode === 'edit'): ?>
                            <span class="text-primary">(MODE EDIT)</span> <?php endif; ?>
                    </h4>

                   



                    
                    <!-- Form Pencarian -->
                    <form method="GET" action="index.php">
                        <input type="hidden" name="page" value="user">
                        <input type="hidden" name="action" value="<?= htmlspecialchars($action); ?>">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Cari username..." value="<?= htmlspecialchars($search); ?>">
                            <button class="btn btn-outline-secondary" type="submit"><i class="fas fa-search"></i></button>
                        </div>
                    </form>

                    <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr class="table-light">
                                <th style="width: 50px;">No.</th>
                                <th>USERNAME</th>
                                <th>PASSWORD</th>
                                <th>ROLE</th>
                                <th style="width: 150px;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($users)): ?>
                                <?php $no = 1; ?>         
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?= htmlspecialchars($user['username']); ?></td>
                                        <td><?= htmlspecialchars($user['password']); ?></td>

                                        <td>
                                            <?php 
                                                $role = strtolower($user['role']);
                                                $badge = "badge-secondary";

                                                if ($role === "admin") $badge = "badge-admin";
                                                elseif ($role === "kasir") $badge = "badge-kasir";
                                                elseif ($role === "owner") $badge = "badge-owner";
                                            ?>
                                            <span class="badge <?= $badge; ?>">
                                                <?= strtoupper(htmlspecialchars($user['role'])); ?>
                                            </span>
                                        </td>

                                        <td class="text-center">
                                            <?php if ($mode === 'edit'): ?>
                                                <a href="index.php?page=user&action=edit_username&id=<?= $user['id_user']; ?>" 
                                                class="btn btn-primary btn-sm me-1">Edit Username</a>

                                                <a href="index.php?page=user&action=edit_password&id=<?= $user['id_user']; ?>" 
                                                class="btn btn-warning btn-sm">Edit Password</a>
                                            <?php endif; ?>

                                            <?php if ($mode === 'delete'): ?>
                                                <a href="index.php?page=user&action=delete&id=<?= $user['id_user']; ?>" 
                                                class="btn btn-danger btn-sm"
                                                data-confirm="Yakin ingin menghapus akun ini?">Hapus</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php $no++; ?> 
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada data pengguna.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                    </table>
                </div>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

<script>
// Tampilkan flash message sebagai toast
(function() {
    const success = <?= json_encode($flashSuccess ?? null) ?>;
    const errorMsg = <?= json_encode($flashError ?? null) ?>;
    const showToast = (icon, title) => {
        Swal.fire({
            icon,
            title: title || 'Informasi',
            toast: true,
            position: 'top',
            showConfirmButton: false,
            timer: 2800,
            timerProgressBar: true
        });
    };
    if (success) showToast('success', success);
    if (errorMsg) showToast('error', errorMsg);
})();

// SweetAlert konfirmasi untuk semua link dengan data-confirm
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function(e) {
        e.preventDefault();
        const url = this.getAttribute('href');
        const message = this.dataset.confirm || 'Yakin ingin melanjutkan?';
        Swal.fire({
            title: 'Konfirmasi',
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya',
            cancelButtonText: 'Batal',
            reverseButtons: true
        }).then(result => {
            if (result.isConfirmed && url) {
                window.location.href = url;
            }
        });
    });
});
</script>
</body>
</html>