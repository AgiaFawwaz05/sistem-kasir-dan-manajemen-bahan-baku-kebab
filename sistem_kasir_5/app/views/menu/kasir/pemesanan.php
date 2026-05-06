<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan - Sistem Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        background-color: #F8F4E5 !important; /* Warna krem/beige */
        overflow-x: hidden;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    
    .pos-container {
        display: flex;
        height: calc(100vh - 60px);
        margin: 0;
        padding: 0;
    }
    
    /* Top Red Bar */
    .top-red-bar {
        background-color: #C0392B;
        height: 50px;
        width: 100%;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .top-red-bar .home-icon {
        color: white;
        font-size: 20px;
        cursor: pointer;
        text-decoration: none;
    }
    
    .top-red-bar .payment-btn {
        background-color: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: background-color 0.3s;
    }
    
    .top-red-bar .payment-btn:hover {
        background-color: rgba(255, 255, 255, 0.3);
        color: white;
    }
    
    /* Left Panel - Product Selection */
    .product-panel {
        flex: 1;
        background-color: #F8F4E5;
        padding: 70px 20px 20px 20px;
        overflow-y: auto;
    }
    
    .search-container {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }
    
    .search-input {
        flex: 1;
        padding: 12px 15px;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-size: 14px;
    }
    
    .search-btn {
        background-color: #C0392B;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
    }
    
    .search-btn:hover {
        background-color: #A93226;
    }
    
    .category-filters {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }
    
    .category-btn {
        padding: 10px 20px;
        border: 2px solid #C0392B;
        background-color: white;
        color: #C0392B;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .category-btn:hover {
        background-color: #f0f0f0;
    }
    
    .category-btn.active {
        background-color: #C0392B;
        color: white;
    }
    
    .product-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 20px;
    }
    
    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .product-card.disabled {
        opacity: 0.45;
        cursor: not-allowed;
        box-shadow: none;
    }

    .product-card.disabled:hover {
        transform: none;
        box-shadow: none;
    }
    
    .product-card img {
        width: 100%;
        height: 150px;
        object-fit: cover;
    }
    
    .product-info {
        padding: 15px;
    }
    
    .product-name {
        font-weight: 600;
        margin-bottom: 5px;
        color: #333;
        font-size: 14px;
    }
    
    .product-price {
        color: #C0392B;
        font-weight: 700;
        font-size: 16px;
    }
    
    /* Right Panel - Cart */
    .cart-panel {
        width: 400px;
        background-color: white;
        display: flex;
        flex-direction: column;
        box-shadow: -2px 0 8px rgba(0,0,0,0.1);
    }
    
    .cart-header {
        background-color: #E5E5E5;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #ddd;
    }
    
    .cart-header-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .cart-header-icon {
        width: 30px;
        height: 30px;
        background-color: #C0392B;
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }
    
    .cart-header-title {
        font-weight: 600;
        font-size: 18px;
    }
    
    .clear-cart-btn {
        background: none;
        border: none;
        color: #C0392B;
        cursor: pointer;
        font-size: 18px;
        padding: 5px;
    }
    
    .cart-items {
        flex: 1;
        overflow-y: auto;
        padding: 15px;
    }
    
    .cart-item {
        display: flex;
        gap: 10px;
        padding: 10px;
        border-bottom: 1px solid #eee;
        margin-bottom: 10px;
    }
    
    .cart-item-image {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
    }
    
    .cart-item-info {
        flex: 1;
    }
    
    .cart-item-name {
        font-weight: 600;
        font-size: 14px;
        margin-bottom: 5px;
    }
    
    .cart-item-price {
        color: #666;
        font-size: 12px;
    }
    
    .cart-item-controls {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 5px;
    }
    
    .qty-control {
        display: flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 3px 8px;
    }
    
    .qty-btn {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 16px;
        color: #C0392B;
        padding: 0 5px;
    }
    
    .qty-input {
        width: 40px;
        border: none;
        text-align: center;
        font-size: 14px;
    }
    
    .remove-item-btn {
        background: none;
        border: none;
        color: #dc3545;
        cursor: pointer;
        font-size: 14px;
        padding: 5px;
    }
    
    .cart-summary {
        padding: 20px;
        border-top: 2px solid #eee;
        background-color: #f9f9f9;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 16px;
    }
    
    .summary-row.total {
        font-weight: 700;
        font-size: 20px;
        color: #C0392B;
        margin-top: 10px;
        padding-top: 10px;
        border-top: 2px solid #ddd;
    }
    
    .process-payment-btn {
        width: 100%;
        background-color: #C0392B;
        color: white;
        border: none;
        padding: 15px;
        border-radius: 8px;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 15px;
        transition: background-color 0.3s;
    }
    
    .process-payment-btn:hover {
        background-color: #A93226;
    }
    
    .process-payment-btn:disabled {
        background-color: #ccc;
        cursor: not-allowed;
    }
    
    .empty-cart {
        text-align: center;
        padding: 40px 20px;
        color: #999;
    }
    
    .empty-cart-icon {
        font-size: 48px;
        margin-bottom: 10px;
    }
    
    /* Quantity Modal */
    .quantity-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        z-index: 2000;
        align-items: center;
        justify-content: center;
    }
    
    .quantity-modal.active {
        display: flex;
    }
    
    .quantity-modal-content {
        background: white;
        border-radius: 16px;
        padding: 30px;
        max-width: 400px;
        width: 90%;
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        text-align: center;
    }
    
    .quantity-modal-header {
        margin-bottom: 20px;
    }
    
    .quantity-modal-title {
        font-size: 24px;
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
    }
    
    .quantity-modal-product {
        font-size: 18px;
        color: #666;
        margin-bottom: 5px;
    }
    
    .quantity-modal-price {
        font-size: 20px;
        font-weight: 700;
        color: #C0392B;
    }
    
    .quantity-input-group {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin: 30px 0;
    }
    
    .quantity-btn {
        width: 50px;
        height: 50px;
        border: 2px solid #C0392B;
        background: white;
        color: #C0392B;
        border-radius: 50%;
        font-size: 24px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .quantity-btn:hover {
        background: #C0392B;
        color: white;
    }
    
    .quantity-input {
        width: 100px;
        height: 50px;
        border: 2px solid #ddd;
        border-radius: 8px;
        text-align: center;
        font-size: 24px;
        font-weight: 700;
        color: #333;
    }
    
    .quantity-input:focus {
        outline: none;
        border-color: #C0392B;
    }
    
    .quantity-modal-buttons {
        display: flex;
        gap: 10px;
        margin-top: 30px;
    }
    
    .quantity-btn-action {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .quantity-btn-cancel {
        background: #E5E5E5;
        color: #333;
    }
    
    .quantity-btn-cancel:hover {
        background: #D1D5DB;
    }
    
    .quantity-btn-add {
        background: #C0392B;
        color: white;
    }
    
    .quantity-btn-add:hover {
        background: #A93226;
    }
</style>

<div class="top-red-bar">
    <a href="index.php?page=riwayat-pembayaran" class="payment-btn" title="Riwayat Pembayaran">
        <i class="fas fa-receipt"></i> Pembayaran
    </a>
    <a href="index.php?page=dashboard" class="home-icon">
        <i class="fas fa-home"></i>
    </a>
</div>

<div class="pos-container">
    <!-- Left Panel: Product Selection -->
    <div class="product-panel">
        <form method="GET" action="index.php" class="search-container">
            <input type="hidden" name="page" value="pesanan">
            <input type="text" name="search" class="search-input" placeholder="Search product here..." value="<?= htmlspecialchars($search ?? '') ?>">
            <button type="submit" class="search-btn">
                <i class="fas fa-search"></i>
            </button>
        </form>
        
        <div class="category-filters">
            <a href="index.php?page=pesanan" class="category-btn <?= empty($kategori) ? 'active' : '' ?>">
                Semua
            </a>
            <?php foreach ($kategoris as $kat): ?>
                <a href="index.php?page=pesanan&kategori=<?= urlencode($kat) ?>" 
                   class="category-btn <?= ($kategori ?? '') === $kat ? 'active' : '' ?>">
                    <?= htmlspecialchars($kat) ?>
                </a>
            <?php endforeach; ?>
        </div>
        
        <div class="product-grid">
            <?php if (empty($menus)): ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #999;">
                    <i class="fas fa-box-open" style="font-size: 48px; margin-bottom: 10px;"></i>
                    <p>Tidak ada menu tersedia</p>
                </div>
            <?php else: ?>
                <?php foreach ($menus as $menu): 
                    $img = !empty($menu['gambar_menu']) ? $menu['gambar_menu'] : 'gambar/tukang_kebab.png';
                    $stokHabis = !empty($menu['out_of_stock']);
                ?>
                    <div class="product-card <?= $stokHabis ? 'disabled' : '' ?>" 
                         <?= $stokHabis ? '' : "onclick=\"addToCart({$menu['id_menu']}, '" . htmlspecialchars($menu['nama_menu']) . "', {$menu['harga']}, '" . htmlspecialchars($img) . "')\"" ?>>
                        <img src="<?= htmlspecialchars($img) ?>" alt="<?= htmlspecialchars($menu['nama_menu']) ?>">
                        <div class="product-info">
                            <div class="product-name">
                                <?= htmlspecialchars($menu['nama_menu']) ?>
                                <?php if ($stokHabis): ?>
                                    <span class="badge bg-danger ms-1" style="font-size:10px;">Habis</span>
                                <?php endif; ?>
                            </div>
                            <div class="product-price">Rp <?= number_format($menu['harga'], 0, ',', '.') ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Right Panel: Cart -->
    <div class="cart-panel">
        <div class="cart-header">
            <div class="cart-header-left">
                <div class="cart-header-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <div class="cart-header-title">Kasir</div>
            </div>
            <button class="clear-cart-btn" onclick="clearCart()" title="Kosongkan Keranjang">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="cart-items" id="cartItems">
            <?php if (empty($cart)): ?>
                <div class="empty-cart">
                    <div class="empty-cart-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <p>Keranjang kosong</p>
                </div>
            <?php else: ?>
                <?php 
                $subtotal = 0;
                foreach ($cart as $key => $item): 
                    $subtotal += ($item['harga'] * $item['qty']);
                ?>
                    <div class="cart-item" data-cart-key="<?= htmlspecialchars($key) ?>">
                        <img src="<?= htmlspecialchars($item['gambar_menu'] ?: 'gambar/tukang_kebab.png') ?>" 
                             alt="<?= htmlspecialchars($item['nama_menu']) ?>" 
                             class="cart-item-image">
                        <div class="cart-item-info">
                            <div class="cart-item-name"><?= htmlspecialchars($item['nama_menu']) ?></div>
                            <div class="cart-item-price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></div>
                            <div class="cart-item-controls">
                                <div class="qty-control">
                                    <button class="qty-btn" onclick="updateQty('<?= htmlspecialchars($key) ?>', -1)">-</button>
                                    <input type="number" class="qty-input" value="<?= $item['qty'] ?>" 
                                           min="1" onchange="updateQty('<?= htmlspecialchars($key) ?>', 0, this.value)">
                                    <button class="qty-btn" onclick="updateQty('<?= htmlspecialchars($key) ?>', 1)">+</button>
                                </div>
                                <button class="remove-item-btn" onclick="removeFromCart('<?= htmlspecialchars($key) ?>')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <div class="cart-summary">
            <div class="summary-row">
                <span>Subtotal</span>
                <span id="subtotal">Rp <?= number_format($subtotal ?? 0, 0, ',', '.') ?></span>
            </div>
            <div class="summary-row">
                <span>Diskon</span>
                <span id="diskon">Rp 0</span>
            </div>
            <div class="summary-row total">
                <span>Total</span>
                <span id="total">Rp <?= number_format($subtotal ?? 0, 0, ',', '.') ?></span>
            </div>
            <button class="process-payment-btn" onclick="processPayment()" <?= empty($cart) ? 'disabled' : '' ?>>
                Proses Pembayaran
            </button>
        </div>
    </div>
</div>

<!-- Quantity Modal -->
<div class="quantity-modal" id="quantityModal">
    <div class="quantity-modal-content">
        <div class="quantity-modal-header">
            <div class="quantity-modal-title">Tambah ke Keranjang</div>
            <div class="quantity-modal-product" id="quantityProductName"></div>
            <div class="quantity-modal-price" id="quantityProductPrice"></div>
        </div>
        <div class="quantity-input-group">
            <button class="quantity-btn" onclick="decreaseQuantity()">-</button>
            <input type="number" 
                   id="quantityInput" 
                   class="quantity-input" 
                   value="1" 
                   min="1" 
                   onkeypress="if(event.key==='Enter') confirmAddToCart()">
            <button class="quantity-btn" onclick="increaseQuantity()">+</button>
        </div>
        <div class="quantity-modal-buttons">
            <button class="quantity-btn-action quantity-btn-cancel" onclick="closeQuantityModal()">
                Batal
            </button>
            <button class="quantity-btn-action quantity-btn-add" onclick="confirmAddToCart()">
                <i class="fas fa-cart-plus"></i> Tambah
            </button>
        </div>
    </div>
</div>

<script>
let currentMenuData = null;

function addToCart(idMenu, namaMenu, harga, gambar) {
    currentMenuData = { idMenu, namaMenu, harga, gambar };
    document.getElementById('quantityProductName').textContent = namaMenu;
    document.getElementById('quantityProductPrice').textContent = 'Rp ' + formatNumber(harga);
    document.getElementById('quantityInput').value = '1';
    document.getElementById('quantityModal').classList.add('active');
}

function closeQuantityModal() {
    document.getElementById('quantityModal').classList.remove('active');
    currentMenuData = null;
}

function decreaseQuantity() {
    const input = document.getElementById('quantityInput');
    let value = parseInt(input.value) || 1;
    if (value > 1) {
        value--;
        input.value = value;
    }
}

function increaseQuantity() {
    const input = document.getElementById('quantityInput');
    let value = parseInt(input.value) || 1;
    value++;
    input.value = value;
}

function confirmAddToCart() {
    if (!currentMenuData) return;
    
    const qty = parseInt(document.getElementById('quantityInput').value) || 1;
    if (qty <= 0) {
        alert('Jumlah harus lebih dari 0');
        return;
    }
    
    const formData = new FormData();
    formData.append('id_menu', currentMenuData.idMenu);
    formData.append('qty', qty);
    
    fetch('index.php?page=addToCart', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            closeQuantityModal();
            location.reload();
        } else {
            alert(data.message || 'Gagal menambahkan item');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan');
    });
}

function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function updateQty(cartKey, change, newValue = null) {
    let currentQty = parseInt(document.querySelector(`[data-cart-key="${cartKey}"] .qty-input`).value);
    let qty = newValue !== null ? parseInt(newValue) : currentQty + change;
    
    if (qty < 1) {
        removeFromCart(cartKey);
        return;
    }
    
    const formData = new FormData();
    formData.append('cart_key', cartKey);
    formData.append('qty', qty);
    
    fetch('index.php?page=updateCart', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Gagal mengupdate item');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan');
    });
}

function removeFromCart(cartKey) {
    if (!confirm('Hapus item dari keranjang?')) {
        return;
    }
    
    const formData = new FormData();
    formData.append('cart_key', cartKey);
    
    fetch('index.php?page=removeFromCart', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Gagal menghapus item');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan');
    });
}

function clearCart() {
    if (!confirm('Kosongkan seluruh keranjang?')) {
        return;
    }
    
    fetch('index.php?page=clearCart', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message || 'Gagal mengosongkan keranjang');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan');
    });
}

function processPayment() {
    const cart = <?= json_encode($cart ?? []) ?>;
    if (cart.length === 0) {
        alert('Keranjang kosong');
        return;
    }
    
    window.location.href = 'index.php?page=pembayaran';
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
