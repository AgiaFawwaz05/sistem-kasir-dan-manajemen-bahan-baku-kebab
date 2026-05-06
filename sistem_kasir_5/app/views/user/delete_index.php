<?php include_once __DIR__ . '/../header.php'; ?>
<?php include_once __DIR__ . '/../nav.php'; ?>

<main class="container mt-4">
    <h2>Daftar User – Hapus Akun</h2>
    <p>Pilih user yang ingin Anda hapus secara permanen dari sistem.</p>

    <!-- Form Pencarian -->
    <form method="GET" action="index.php" class="mb-3">
        <input type="hidden" name="page" value="user">
        <input type="hidden" name="action" value="delete_list">

        <input type="text" name="search" 
               placeholder="Cari username..."
               value="<?php echo htmlspecialchars($data['search'] ?? ''); ?>">

        <button type="submit">Cari</button>

        <?php if (!empty($data['search'])): ?>
            <a href="index.php?page=user&action=delete_list">Reset</a>
        <?php endif; ?>
    </form>

    <!-- Tabel User -->
    <table border="1" cellpadding="8" cellspacing="0">
        <thead style="background:#eee;">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Password</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php if (empty($data['users'])): ?>
            <tr>
                <td colspan="5" style="text-align:center;">Tidak ada user ditemukan.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($data['users'] as $user): ?>
            <tr>
                <td><?= $user['id_user']; ?></td>
                <td><?= htmlspecialchars($user['username']); ?></td>
                <td><?= htmlspecialchars($user['password']); ?></td>
                <td><?= htmlspecialchars($user['role']); ?></td>

                <td>
                    <a href="index.php?page=user&action=delete&id=<?= $user['id_user']; ?>"
                       style="color: red; font-size: 1.2em;"
                       data-confirm="Apakah Anda yakin ingin menghapus akun ini? Aksi tidak dapat dibatalkan.">
                        🗑️ Hapus
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</main>

<?php include_once __DIR__ . '/../footer.php'; ?>
