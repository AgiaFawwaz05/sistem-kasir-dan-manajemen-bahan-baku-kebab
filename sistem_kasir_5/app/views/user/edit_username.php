<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Username</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #F8F4E5;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .edit-card {
            background: white;
            width: 400px;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        .edit-card h3 {
            color: #A52A2A;
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
        }
    </style>
</head>

<body>

<div class="edit-card">

    <h3>Edit Username</h3>

    <form method="POST" action="index.php?page=user&action=edit_username&id=<?= $user['id_user']; ?>">

        <label class="fw-bold">Username Saat Ini</label>
        <input type="text" class="form-control mb-3" value="<?= htmlspecialchars($user['username']); ?>" disabled>

        <label class="fw-bold">Username Baru</label>
        <input type="text" name="username_baru" class="form-control mb-4" required>

        <div class="d-flex justify-content-between">
            <a href="index.php?page=user&action=edit" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>

    </form>
</div>

</body>
</html>
