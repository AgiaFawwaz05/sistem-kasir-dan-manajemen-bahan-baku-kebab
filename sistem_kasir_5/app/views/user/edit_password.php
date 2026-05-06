<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Password</title>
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

<div class="container mt-5" style="max-width: 500px;">
    <div class="card shadow p-4">
        <h3 class="text-center mb-4">Edit Password</h3>

        <form method="POST" action="">
            <!-- PASSWORD BARU -->
            <label for="passwordBaru" class="form-label">Password Baru</label>
            <div class="input-group mb-3">
                <input type="password" 
                       id="passwordBaru" 
                       name="password_baru" 
                       class="form-control" 
                       placeholder="Masukkan password baru" 
                       required>
                <span class="input-group-text" onclick="togglePassword()" style="cursor:pointer;">
                    <i class="fa fa-eye" id="toggleIcon"></i>
                </span>
            </div>

            <!-- BUTTON -->
            <div class="d-flex justify-content-between">
                <a href="index.php?page=user&action=edit" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Password</button>
            </div>
        </form>
    </div>
</div>

<script>
function togglePassword() {
    const field = document.getElementById("passwordBaru");
    const icon = document.getElementById("toggleIcon");

    if (field.type === "password") {
        field.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        field.type = "password";
        icon.classList.add("fa-eye");
        icon.classList.remove("fa-eye-slash");
    }
}
</script>


</body>
</html>
