<?php 
// Hapus include header.php dan footer.php agar tampilan full-screen bekerja
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Akun | Kebab Aba Zaid</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome untuk Icon Mata (Toggle Password) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<!-- CSS Kustom untuk Tampilan Kebab Aba Zaid -->
<style>
    /* Reset warna latar belakang utama (Hanya warna solid) */
    body {
        background-color: #F8F4E5; 
        /* Background Image Dihapus */
    }

    .container-fluid {
        padding: 0;
    }

    .kebab-form-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .kebab-form-container {
        /* Lebar diperkecil karena hanya ada satu kolom (Form) */
        max-width: 500px; 
        width: 100%;
        padding: 40px;
        background: #F4EAE6; 
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        display: flex;
        flex-direction: column; /* Hanya satu kolom vertikal */
        align-items: center; 
        position: relative;
        overflow: hidden;
        z-index: 10;
    }
    
    /* Hanya ada satu kolom, jadi menggunakan kelas ini untuk padding */
    .kebab-left {
        width: 100%;
        padding: 0; /* Hapus padding-right sebelumnya */
        z-index: 20;
    }
    
    /* Kolom kanan dihapus */
    .kebab-right {
        display: none; 
    }
    
    h1.title {
        color: #000000;
        font-weight: 900;
        margin-bottom: 50px;
        font-size: 2.5rem;
        text-align: center; /* Dipusatkan agar terlihat bagus di satu kolom */
    }
    .input-wrapper {
        position: relative;
        margin-bottom: 30px;
    }
    
    /* Style untuk input dan select box */
    .kebab-input, .kebab-select {
        height: 60px;
        width: 100%;
        background-color: #B42323;
        border: none;
        border-radius: 30px;
        color: white;
        font-weight: bold;
        text-transform: uppercase;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        transition: transform 0.2s;
        padding: 0 25px;
        text-align: center;
        appearance: none; /* Hapus panah default pada select */
        -moz-appearance: none;
        -webkit-appearance: none;
    }
    
    /* Style khusus untuk teks di dalam select (agar terlihat seperti placeholder) */
    .kebab-select {
        text-align-last: center; /* Memastikan teks ada di tengah */
    }
    .kebab-select option {
        background: #F4EAE6; /* Latar belakang option saat dibuka */
        color: #B42323; /* Warna teks option */
        text-align: left; /* Teks option kiri */
        font-weight: normal;
    }
    
    /* Panah dropdown kustom */
    .select-arrow {
        position: absolute;
        right: 25px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.8);
        pointer-events: none;
        z-index: 40;
        font-size: 1.2rem;
    }
    
    .kebab-submit {
        height: 60px;
        width: 100%;
        background-color: #D34336;
        border: none;
        border-radius: 30px;
        color: white;
        font-weight: bold;
        text-transform: uppercase;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
        transition: transform 0.2s;
        font-size: 1.2rem;
        cursor: pointer;
    }
    .kebab-submit:hover {
        background-color: #B42323;
        transform: translateY(-2px);
    }
    
    /* Placeholder kustom (berfungsi sebagai label) */
    .kebab-input-placeholder, .kebab-select-placeholder {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: rgba(255, 255, 255, 0.8);
        pointer-events: none;
        font-weight: bold;
        text-transform: uppercase;
        transition: opacity 0.2s;
        z-index: 31; 
    }
    
    /* Sembunyikan placeholder jika input/select sudah memiliki nilai */
    .kebab-input:not(:placeholder-shown) ~ .kebab-input-placeholder, 
    .kebab-input:focus ~ .kebab-input-placeholder,
    .kebab-select:valid ~ .kebab-select-placeholder {
        opacity: 0 !important;
    }

    .password-toggle {
        position: absolute;
        right: 25px;
        top: 50%;
        transform: translateY(-50%);
        color: rgba(255, 255, 255, 0.8);
        cursor: pointer;
        z-index: 100; 
        font-size: 1.2rem;
    }

    /* Menghapus CSS yang terkait dengan gambar */
    .kebab-logo-img, .kebab-chef-img {
        display: none !important;
    }

    /* Responsive untuk tampilan kecil (Sekarang lebih sederhana karena satu kolom) */
    @media (max-width: 768px) {
        .kebab-form-container {
            padding: 30px;
            max-width: 100%;
        }
        h1.title {
            font-size: 2rem;
        }
    }
</style>

<div class="kebab-form-wrapper">
    <div class="kebab-form-container">

        <div class="kebab-left">
            <h1 class="title">EDIT AKUN PENGGUNA</h1>

            <!-- Form Tambah User. Arahkan ke action=create -->
            <form method="POST" action="index.php?page=user&action=edit&id=<?= htmlspecialchars($user['id_user']);>
                
                <!-- Input Username -->
                <div class ="input-wrapper">
                    <input type="text" ... value="<?= htmlspecialchars($user['username'] ?? ''); 
                           placeholder=" " autocomplete="off">
                    <div class="kebab-input-placeholder">USERNAME</div>
                </div>
                
                <!-- Input Password dengan Toggle -->
                <div class="input-wrapper">
                    <input type="password" ... value="" placeholder="Isi untuk ubah password"> 
                    <div class="kebab-input-placeholder">PASSWORD</div>
                    <!-- Icon mata untuk toggle password (Membutuhkan Font Awesome) -->
                    <i class="far fa-eye password-toggle" id="togglePassword"></i>
                </div>
                
                <!-- Input Pilihan Role/Level -->
                <div class="input-wrapper">
                  <select class="kebab-select" id="role" name="role" required>
                    <option value="" disabled selected>PILIH ROLE</option> 
                    
                    <option value="owner">Owner</option>
                    <option value="admin">Admin</option>
                    <option value="user">Kasir</option>
                </select>
                <div class="kebab-select-placeholder">PILIH ROLE</div>
                    <!-- Panah dropdown kustom -->
                    <i class="fas fa-chevron-down select-arrow"></i>
                </div>


                <div class="input-wrapper mt-5">
                    <button type="submit" class="kebab-submit">SIMPAN AKUN</button>
                </div>
                
                <!-- Tombol Kembali -->
                <div class="text-center mt-4">
                     <a href="index.php?page=user" class="btn btn-sm text-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar Akun
                     </a>
                </div>
            </form>
        </div>
        
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const inputs = document.querySelectorAll('.kebab-input');
        const select = document.getElementById('role');

        // Fungsi untuk Placeholder kustom pada Input
        inputs.forEach(input => {
            const wrapper = input.closest('.input-wrapper');
            const placeholderEl = wrapper.querySelector('.kebab-input-placeholder');
            
            const updatePlaceholder = () => {
                if (input.value || document.activeElement === input) {
                    if (placeholderEl) placeholderEl.style.opacity = '0';
                } else {
                    if (placeholderEl) placeholderEl.style.opacity = '1';
                }
            };

            input.addEventListener('input', updatePlaceholder);
            input.addEventListener('focus', updatePlaceholder);
            input.addEventListener('blur', updatePlaceholder);
            
            if (placeholderEl) {
                placeholderEl.addEventListener('click', () => input.focus());
            }
            updatePlaceholder(); // Jalankan saat load
        });
        
        // Fungsi untuk Placeholder kustom pada Select
        const selectPlaceholder = document.querySelector('.kebab-select-placeholder');
        
        const updateSelectPlaceholder = () => {
            if (select.value === "") {
                if (selectPlaceholder) selectPlaceholder.style.opacity = '1';
            } else {
                if (selectPlaceholder) selectPlaceholder.style.opacity = '0';
            }
        };

        select.addEventListener('change', updateSelectPlaceholder);
        updateSelectPlaceholder(); // Jalankan saat load

        
        // Fungsi Toggle Password
        if (togglePassword && passwordInput) {
             togglePassword.addEventListener('click', function (e) {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle icon (far fa-eye / far fa-eye-slash)
                this.classList.toggle('fa-eye-slash');
                this.classList.toggle('fa-eye');
            });
        }
    });
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>