<?php require_once 'app/views/templates/header.php'; ?>


<style>
    /* HERO SECTION */
    .hero {
        background: transparent !important;
        background-position: center;
        padding: 140px 20px;
        text-align: center;
        color: black;
        font-weight: 800;
    }
    .hero h1 {
        font-size: 48px;
        font-weight: 800;
        letter-spacing: 2px;
    }

    /* ABOUT SECTION */
    .about-section {
    padding: 80px 20px;
    background: transparent !important;
    }
    .about-section h2 {
        font-weight: 800;
        text-align: center;
        margin-bottom: 25px;
    }
    .about-text {
        font-size: 18px;
        text-align: justify;
        line-height: 1.7;
    }

    /* PRODUK TERLARIS */
    .best-product {
        padding: 80px 20px;
    }
    .best-product h2 {
        text-align: center;
        font-weight: 800;
        margin-bottom: 40px;
    }
    .product-card img {
        width: 100%;
        height: 260px;
        object-fit: cover;
        border-radius: 10px;
    }
    .product-name {
        font-size: 22px;
        font-weight: 700;
        margin-top: 15px;
        text-align: center;
    }
</style>

<!-- HERO / WELCOME -->
<div class="hero">
    <h1>SELAMAT DATANG DI <br> KEBAB ABA ZAID</h1>
</div>

<!-- ABOUT -->
<section class="about-section container">
    <h2>TENTANG KEBAB ABA ZAID</h2>
    <div class="row">
        <div class="col-md-6">
            <img src="/sistem_kasir_3/gambar/toko_kebab.jpg" style="width:100%;">
        </div>
        <div class="col-md-6">
            <p class="about-text">
                Kebab Aba Zaid lahir dari cinta pada cita rasa khas Timur Tengah 
                dan semangat menghadirkan makanan lezat untuk semua. 
                Di sini, kebab bukan sekadar makanan tapi pengalaman rasa yang kaya, hangat, dan penuh kenangan.
                Dari berbagai jenis kebab dengan isian melimpah, hingga pizza, burger, corndog, pasta, dan banyak lagi,
                semua kami buat dengan bahan berkualitas dan resep pilihan.
                Kami ingin setiap gigitan membawa kamu ke perjalanan rasa dari Timur Tengah sampai ke Eropa,
                tanpa harus jauh-jauh dari rumah.
            </p>
        </div>
    </div>
</section>

<!-- PRODUK TERLARIS -->
<section class="best-product container">
    <h2>PRODUK TERLARIS</h2>
    <div class="row text-center">
        <?php if (empty($produk_terlaris)): ?>
            <div class="col-12">
                <p style="color: #999; font-size: 18px;">Belum ada data produk terlaris</p>
            </div>
        <?php else: ?>
            <?php foreach ($produk_terlaris as $produk): 
                $gambar = !empty($produk['gambar_menu']) ? $produk['gambar_menu'] : 'gambar/tukang_kebab.png';
            ?>
                <div class="col-md-4">
                    <div class="product-card">
                        <img src="/sistem_kasir_3/<?= htmlspecialchars($gambar) ?>" alt="<?= htmlspecialchars($produk['nama_menu']) ?>">
                        <p class="product-name"><?= htmlspecialchars($produk['nama_menu']) ?></p>
                        <p style="color: #666; font-size: 14px; margin-top: 5px;">
                            Terjual: <?= number_format($produk['total_terjual'], 0, ',', '.') ?> pcs
                        </p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'app/views/templates/footer.php'; ?>