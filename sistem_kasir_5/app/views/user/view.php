<?php include_once __DIR__ . '/../header.php'; ?>
<?php include_once __DIR__ . '/../nav.php'; ?>

<div class="container mt-4">
    <div class="card shadow p-4">
        <h2 class="mb-4 text-center" style="color:#A52A2A;">DETAIL AKUN</h2>

        <table class="table table-bordered">
            <tr>
                <th>ID User</th>
                <td><?= htmlspecialchars($user['id_user']); ?></td>
            </tr>
            <tr>
                <th>Username</th>
                <td><?= htmlspecialchars($user['username']); ?></td>
            </tr>
            <tr>
                <th>Password</th>
                <td><?= htmlspecialchars($user['password']); ?></td>
            </tr>
            <tr>
                <th>Role</th>
                <td><?= htmlspecialchars($user['role']); ?></td>
            </tr>
        </table>

        <a href="index.php?page=user" 
           class="btn btn-secondary mt-3">
           Kembali
        </a>
    </div>
</div>

<?php include_once __DIR__ . '/../footer.php'; ?>
