<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran - Sistem Kasir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        background-color: #F8F4E5;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        overflow-x: hidden;
    }
    
    .payment-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }
    
    .payment-modal {
        background: white;
        border-radius: 16px;
        width: 90%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        position: relative;
    }
    
    .payment-header {
        background-color: #E5E5E5;
        padding: 15px 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #ddd;
        border-radius: 16px 16px 0 0;
    }
    
    .payment-header-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .payment-header-icon {
        width: 30px;
        height: 30px;
        background-color: #C0392B;
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
    }
    
    .payment-header-title {
        font-weight: 600;
        font-size: 18px;
    }
    
    .close-modal-btn {
        background: none;
        border: none;
        color: #C0392B;
        cursor: pointer;
        font-size: 20px;
        padding: 5px;
    }
    
    .payment-body {
        padding: 20px;
    }
    
    .order-summary {
        margin-bottom: 20px;
    }
    
    .order-item {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }
    
    .order-item-name {
        font-weight: 500;
    }
    
    .order-item-price {
        color: #333;
        font-weight: 600;
    }
    
    .price-breakdown {
        margin: 20px 0;
    }
    
    .price-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 16px;
    }
    
    .price-row.diskon {
        background-color: #C0392B;
        color: white;
        padding: 8px 12px;
        border-radius: 5px;
        margin: 10px 0;
    }
    
    .price-row.total {
        font-weight: 700;
        font-size: 20px;
        color: #C0392B;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 2px solid #ddd;
    }
    
    .payment-method-section {
        margin: 25px 0;
    }
    
    .payment-method-label {
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 16px;
    }
    
    .payment-method-buttons {
        display: flex;
        gap: 15px;
    }
    
    .payment-method-btn {
        flex: 1;
        padding: 15px;
        border: 2px solid #ddd;
        border-radius: 10px;
        background: white;
        cursor: pointer;
        text-align: center;
        transition: all 0.3s;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }
    
    .payment-method-btn:hover {
        border-color: #C0392B;
    }
    
    .payment-method-btn.active {
        border-color: #C0392B;
        background-color: #fff5f5;
    }
    
    .payment-method-btn i {
        font-size: 24px;
        color: #C0392B;
    }
    
    .payment-method-btn span {
        font-weight: 500;
        font-size: 14px;
    }
    
    .payment-input-section {
        margin: 20px 0;
    }
    
    .payment-input-label {
        font-weight: 600;
        margin-bottom: 10px;
        display: block;
    }
    
    .payment-input {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-size: 16px;
    }
    
    .payment-input:focus {
        outline: none;
        border-color: #C0392B;
    }
    
    .change-display {
        margin: 20px 0;
        padding: 15px;
        background-color: #fff5f5;
        border-radius: 8px;
    }
    
    .change-label {
        font-weight: 600;
        margin-bottom: 5px;
    }
    
    .change-amount {
        font-size: 24px;
        font-weight: 700;
        color: #C0392B;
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
        margin-top: 20px;
        transition: background-color 0.3s;
    }
    
    .process-payment-btn:hover {
        background-color: #A93226;
    }
    
    .process-payment-btn:disabled {
        background-color: #ccc;
        cursor: not-allowed;
    }
    
    .bayar-nanti-section {
        margin-top: 15px;
        text-align: center;
    }
    
    .bayar-nanti-btn {
        background: none;
        border: 1px solid #C0392B;
        color: #C0392B;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .bayar-nanti-btn:hover {
        background-color: #C0392B;
        color: white;
    }
    
    .success-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 2000;
    }
    
    .success-content {
        background: white;
        padding: 40px;
        border-radius: 16px;
        text-align: center;
        max-width: 400px;
    }
    
    .success-icon {
        font-size: 64px;
        color: #10B981;
        margin-bottom: 20px;
    }
    
    .success-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 10px;
        color: #333;
    }
    
    .success-message {
        color: #666;
        margin-bottom: 30px;
    }
    
    .success-buttons {
        display: flex;
        gap: 10px;
    }
    
    .success-btn {
        flex: 1;
        padding: 12px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }
    
    .success-btn.primary {
        background-color: #C0392B;
        color: white;
    }
    
    .success-btn.secondary {
        background-color: #E5E5E5;
        color: #333;
    }
    
    .success-btn:hover {
        opacity: 0.9;
    }
    
    .empty-cart-message {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }
    
    .empty-cart-icon {
        font-size: 64px;
        margin-bottom: 20px;
    }
    
    .back-to-pemesanan {
        text-align: center;
        margin-top: 20px;
    }
    
    .back-btn {
        color: #C0392B;
        text-decoration: none;
        font-weight: 500;
    }
    
    .back-btn:hover {
        text-decoration: underline;
    }
    </style>
</head>
<body>
    <?php if (empty($cart)): ?>
        <div class="empty-cart-message">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3>Keranjang Kosong</h3>
            <p>Silakan pilih menu terlebih dahulu</p>
            <div class="back-to-pemesanan">
                <a href="index.php?page=pesanan" class="back-btn">
                    <i class="fas fa-arrow-left"></i> Kembali ke Pemesanan
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="payment-overlay">
            <div class="payment-modal">
                <div class="payment-header">
                    <div class="payment-header-left">
                        <div class="payment-header-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="payment-header-title">Kasir</div>
                    </div>
                    <button class="close-modal-btn" onclick="closePaymentModal()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                
                <div class="payment-body">
                    <form id="paymentForm" method="POST" action="index.php?page=prosesPembayaran">
                        <!-- Order Summary -->
                        <div class="order-summary">
                            <?php foreach ($cart as $item): ?>
                                <div class="order-item">
                                    <div class="order-item-name">
                                        <?= htmlspecialchars($item['nama_menu']) ?>
                                        <?php if (!empty($item['ukuran'])): ?>
                                            <?= htmlspecialchars($item['ukuran']) ?>
                                        <?php endif; ?>
                                        <?= $item['qty'] ?>x
                                    </div>
                                    <div class="order-item-price">
                                        Rp <?= number_format($item['harga'] * $item['qty'], 0, ',', '.') ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <!-- Price Breakdown -->
                        <div class="price-breakdown">
                            <div class="price-row">
                                <span>Subtotal</span>
                                <span id="subtotalDisplay">Rp <?= number_format($subtotal, 0, ',', '.') ?></span>
                            </div>
                            <div class="price-row diskon">
                                <span>Diskon</span>
                                <span>
                                    <input type="number" 
                                           id="diskonInput" 
                                           name="diskon" 
                                           value="<?= $diskon ?>" 
                                           min="0" 
                                           max="<?= $subtotal ?>" 
                                           oninput="calculateTotal()"
                                           style="width: 120px; padding: 5px; border: none; background: rgba(255,255,255,0.3); border-radius: 4px; color: white; font-weight: 600;">
                                </span>
                            </div>
                            <div class="price-row total">
                                <span>Total</span>
                                <span id="totalDisplay">Rp <?= number_format($total, 0, ',', '.') ?></span>
                            </div>
                        </div>
                        
                        <!-- Nama Pemesan -->
                        <div class="payment-input-section">
                            <label class="payment-input-label">Atas Nama (Wajib)</label>
                            <input type="text" 
                                   class="payment-input" 
                                   id="nama_pemesan" 
                                   name="nama_pemesan" 
                                   placeholder="Masukkan nama pemesan"
                                   maxlength="100"
                                   required>
                            <small style="color: #666; font-size: 12px;">Wajib diisi, maksimal 100 karakter</small>
                        </div>
                        
                        <!-- Payment Method -->
                        <div class="payment-method-section">
                            <div class="payment-method-label">Pilih metode pembayaran</div>
                            <div class="payment-method-buttons">
                                <div class="payment-method-btn active" data-method="cash" onclick="selectPaymentMethod('cash')">
                                    <i class="fas fa-money-bill-wave"></i>
                                    <span>Tunai</span>
                                </div>
                                <div class="payment-method-btn" data-method="qris" onclick="selectPaymentMethod('qris')">
                                    <i class="fas fa-qrcode"></i>
                                    <span>QRIS</span>
                                </div>
                            </div>
                            <input type="hidden" name="metode_pembayaran" id="metode_pembayaran" value="cash">
                        </div>
                        
                        <!-- Payment Input -->
                        <div class="payment-input-section">
                            <label class="payment-input-label">Jumlah Bayar</label>
                            <input type="number" 
                                   class="payment-input" 
                                   id="jumlah_bayar" 
                                   name="jumlah_bayar" 
                                   min="<?= $total ?>" 
                                   value="<?= $total ?>"
                                   oninput="calculateChange()"
                                   required>
                        </div>
                        
                        <!-- Change Display -->
                        <div class="change-display" id="changeDisplay" style="display: none;">
                            <div class="change-label">Kembalian</div>
                            <div class="change-amount" id="changeAmount">Rp 0</div>
                        </div>
                        
                        <!-- Process Payment Button -->
                        <button type="submit" class="process-payment-btn" id="processBtn">
                            Proses Pembayaran
                        </button>
                        
                        <!-- Bayar Nanti Option -->
                        <div class="bayar-nanti-section">
                            <button type="button" class="bayar-nanti-btn" onclick="setBayarNanti()">
                                Bayar Nanti
                            </button>
                            <input type="hidden" name="bayar_nanti" id="bayar_nanti" value="0">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
    
    <!-- Success Modal -->
    <div class="success-modal" id="successModal">
        <div class="success-content">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="success-title">Pembayaran Berhasil!</div>
            <div class="success-message" id="successMessage">
                Transaksi telah diproses dengan sukses.
            </div>
            <div class="success-buttons">
                <button class="success-btn secondary" onclick="closeSuccessModal()">
                    Tutup
                </button>
                <button class="success-btn primary" onclick="viewRiwayat()">
                    Lihat Riwayat
                </button>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
    const subtotal = <?= $subtotal ?>;
    let currentDiskon = <?= $diskon ?>;
    let currentTotal = <?= $total ?>;
    let currentMetode = 'cash';
    let isBayarNanti = false;
    
    function calculateTotal() {
        currentDiskon = parseInt(document.getElementById('diskonInput').value) || 0;
        if (currentDiskon > subtotal) {
            currentDiskon = subtotal;
            document.getElementById('diskonInput').value = subtotal;
        }
        currentTotal = subtotal - currentDiskon;
        document.getElementById('totalDisplay').textContent = formatCurrency(currentTotal);
        document.getElementById('jumlah_bayar').min = currentTotal;
        if (parseInt(document.getElementById('jumlah_bayar').value) < currentTotal) {
            document.getElementById('jumlah_bayar').value = currentTotal;
        }
        calculateChange();
    }
    
    function calculateChange() {
        const jumlahBayar = parseInt(document.getElementById('jumlah_bayar').value) || 0;
        const change = jumlahBayar - currentTotal;
        
        if (change >= 0 && !isBayarNanti && currentMetode === 'cash') {
            document.getElementById('changeDisplay').style.display = 'block';
            document.getElementById('changeAmount').textContent = formatCurrency(change);
        } else {
            document.getElementById('changeDisplay').style.display = 'none';
        }
    }
    
    function selectPaymentMethod(method) {
        currentMetode = method;
        document.getElementById('metode_pembayaran').value = method;
        
        // Update button states
        document.querySelectorAll('.payment-method-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`[data-method="${method}"]`).classList.add('active');
        
        // Hide change display for QRIS
        if (method === 'qris') {
            document.getElementById('changeDisplay').style.display = 'none';
            document.getElementById('jumlah_bayar').value = currentTotal;
            document.getElementById('metode_pembayaran').value = 'cashless'; // Convert to database value
        } else {
            document.getElementById('metode_pembayaran').value = 'cash';
            calculateChange();
        }
    }
    
    function setBayarNanti() {
        isBayarNanti = true;
        document.getElementById('bayar_nanti').value = '1';
        document.getElementById('changeDisplay').style.display = 'none';
        document.getElementById('jumlah_bayar').value = currentTotal;
        document.getElementById('jumlah_bayar').disabled = true;
        document.getElementById('processBtn').textContent = 'Simpan (Bayar Nanti)';
    }
    
    function closePaymentModal() {
        if (confirm('Tutup halaman pembayaran? Perubahan tidak akan disimpan.')) {
            window.location.href = 'index.php?page=pesanan';
        }
    }
    
    function formatCurrency(amount) {
        return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    
    // Check if there's a success message
    <?php if (isset($_SESSION['success'])): ?>
        const successMessage = `<?= $_SESSION['success'] ?>\n\n` +
            `ID Pembayaran: <?= $_SESSION['last_pembayaran_id'] ?? '' ?>\n` +
            `ID Pesanan: <?= $_SESSION['last_pesanan_id'] ?? '' ?>\n` +
            `Total: <?= isset($_SESSION['last_total']) ? 'Rp ' . number_format($_SESSION['last_total'], 0, ',', '.') : '' ?>\n` +
            `Metode: <?= ucfirst($_SESSION['last_metode'] ?? '') ?>\n` +
            `Status: <?= ucfirst($_SESSION['last_status'] ?? '') ?>`;
        document.getElementById('successMessage').textContent = successMessage;
        document.getElementById('successModal').style.display = 'flex';
        
        // Clear session
        <?php 
        unset($_SESSION['success']);
        unset($_SESSION['last_pembayaran_id']);
        unset($_SESSION['last_pesanan_id']);
        unset($_SESSION['last_total']);
        unset($_SESSION['last_metode']);
        unset($_SESSION['last_status']);
        unset($_SESSION['last_jumlah_bayar']);
        unset($_SESSION['last_kembalian']);
        ?>
    <?php endif; ?>
    
    function closeSuccessModal() {
        document.getElementById('successModal').style.display = 'none';
        window.location.href = 'index.php?page=pesanan';
    }
    
    function viewRiwayat() {
        document.getElementById('successModal').style.display = 'none';
        window.location.href = 'index.php?page=riwayat-pembayaran';
    }
    
    // Initialize
    calculateChange();
    </script>
</body>
</html>
