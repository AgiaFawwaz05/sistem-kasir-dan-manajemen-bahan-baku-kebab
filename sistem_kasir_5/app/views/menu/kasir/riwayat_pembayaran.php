<?php require_once __DIR__ . '/../../templates/header.php'; ?>

<style>
    .riwayat-container {
        padding: 20px;
    }
    
    .page-header {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #333;
        margin-bottom: 10px;
    }
    
    .back-btn {
        color: #C0392B;
        text-decoration: none;
        font-weight: 500;
    }
    
    .back-btn:hover {
        text-decoration: underline;
    }
    
    .riwayat-table {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .table {
        margin-bottom: 0;
        background: white !important;
        color: #212529 !important;
    }
    
    .table * {
        color: #212529 !important;
    }
    
    .table thead th {
        background-color: #C0392B;
        color: white;
        border: none;
        padding: 15px;
        font-weight: 600;
        text-align: center;
    }
    
    .table tbody {
        background-color: #ffffff;
    }
    
    .table tbody td {
        padding: 15px;
        text-align: center;
        vertical-align: middle;
        border-bottom: 1px solid #dee2e6;
        color: #212529 !important;
        background-color: #ffffff !important;
        font-weight: 500;
        font-size: 15px;
    }
    
    .table tbody tr {
        background-color: #ffffff !important;
    }
    
    .table tbody tr:nth-child(even) {
        background-color: #f8f9fa !important;
    }
    
    .table tbody tr:nth-child(even) td {
        background-color: #f8f9fa !important;
        color: #212529 !important;
    }
    
    .table tbody tr:hover {
        background-color: #e9ecef !important;
    }
    
    .table tbody tr:hover td {
        background-color: #e9ecef !important;
        color: #212529 !important;
    }
    
    .table tbody td * {
        color: #212529 !important;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 12px;
        display: inline-block;
    }
    
    .status-lunas {
        background-color: #10B981;
        color: white;
    }
    
    .status-belum {
        background-color: #F59E0B;
        color: white;
    }
    
    .action-btn {
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 500;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .action-btn.process {
        background-color: #C0392B;
        color: white;
    }
    
    .action-btn.process:hover {
        background-color: #A93226;
    }
    
    .action-btn.disabled {
        background-color: #ccc;
        color: #666;
        cursor: not-allowed;
    }
    
    .action-btn.delete {
        background-color: #dc3545;
        color: white;
        padding: 8px 12px;
        min-width: auto;
    }
    
    .action-btn.delete:hover {
        background-color: #c82333;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #999;
    }
    
    .empty-icon {
        font-size: 64px;
        margin-bottom: 20px;
    }
</style>

<div class="riwayat-container">
    <div class="page-header">
        <div class="page-title">
            <i class="fas fa-history me-2"></i>Riwayat Pembayaran
        </div>
        <div style="display: flex; gap: 10px; align-items: center; margin-top: 15px;">
            <form method="GET" action="index.php" style="display: flex; gap: 10px; flex: 1; max-width: 400px;">
                <input type="hidden" name="page" value="riwayat-pembayaran">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Cari berdasarkan nama pemesan..." 
                       value="<?= htmlspecialchars($search ?? '') ?>"
                       style="flex: 1;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i>
                </button>
                <?php if (!empty($search)): ?>
                    <a href="index.php?page=riwayat-pembayaran" class="btn btn-secondary">
                        <i class="fas fa-times"></i>
                    </a>
                <?php endif; ?>
            </form>
            <a href="index.php?page=pesanan" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Pemesanan
            </a>
        </div>
    </div>
    
    <div class="riwayat-table">
        <?php if (empty($pembayaranList)): ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                <h4>Belum ada transaksi</h4>
                <p>Riwayat pembayaran akan muncul di sini</p>
            </div>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pembayaran</th>
                        <th>ID Pesanan</th>
                        <th>Atas Nama</th>
                        <th>Metode Pembayaran</th>
                        <th>Status</th>
                        <th>Date/Time</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Reverse array agar yang terbaru di bawah
                    $pembayaranListReversed = array_reverse($pembayaranList);
                    $no = 1;
                    foreach ($pembayaranListReversed as $pembayaran): ?>
                        <tr style="background-color: #ffffff !important;">
                            <td style="color: #000000 !important; font-weight: 700; font-size: 16px;"><?= $no++ ?></td>
                            <td style="color: #000000 !important; font-weight: 700; font-size: 16px;"><?= htmlspecialchars($pembayaran['id_pembayaran']) ?></td>
                            <td style="color: #000000 !important; font-weight: 700; font-size: 16px;"><?= htmlspecialchars($pembayaran['id_pesanan']) ?></td>
                            <td style="color: #000000 !important; font-weight: 600; font-size: 15px;">
                                <?= !empty($pembayaran['nama_pemesan']) ? htmlspecialchars($pembayaran['nama_pemesan']) : '<span style="color: #999;">-</span>' ?>
                            </td>
                            <td style="color: #000000 !important; font-weight: 600; font-size: 15px;">
                                <?php 
                                $metode = $pembayaran['metode_pembayaran'];
                                if ($metode === 'cash') {
                                    echo '<i class="fas fa-money-bill-wave" style="color: #000000 !important; margin-right: 5px;"></i> Tunai';
                                } else {
                                    echo '<i class="fas fa-qrcode" style="color: #000000 !important; margin-right: 5px;"></i> QRIS';
                                }
                                ?>
                            </td>
                            <td>
                                <span class="status-badge status-<?= $pembayaran['status'] ?>">
                                    <?= ucfirst($pembayaran['status']) ?>
                                </span>
                            </td>
                            <td style="color: #000000 !important; font-weight: 600; font-size: 15px;"><?= date('d/m/Y H:i', strtotime($pembayaran['date_time'])) ?></td>
                            <td>
                                <div style="display: flex; gap: 8px; justify-content: center; align-items: center;">
                                    <?php if ($pembayaran['status'] === 'belum'): ?>
                                        <button class="action-btn process" 
                                                onclick="showDetailTransaksi('<?= htmlspecialchars($pembayaran['id_pembayaran']) ?>', '<?= htmlspecialchars($pembayaran['id_pesanan']) ?>')">
                                            Proses Pembayaran
                                        </button>
                                    <?php else: ?>
                                        <button class="action-btn disabled" disabled>
                                            Transaksi Sudah Lunas
                                        </button>
                                    <?php endif; ?>
                                    <button class="action-btn delete" 
                                            onclick="deletePayment('<?= htmlspecialchars($pembayaran['id_pembayaran']) ?>', '<?= htmlspecialchars($pembayaran['id_pesanan']) ?>')"
                                            title="Hapus Transaksi">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script>
function showDetailTransaksi(idPembayaran, idPesanan) {
    // Get detail transaksi
    const formData = new FormData();
    formData.append('id_pembayaran', idPembayaran);
    
    fetch('index.php?page=getDetailTransaksi', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Build detail HTML
            let itemsHtml = '';
            data.items.forEach(item => {
                itemsHtml += `
                    <tr>
                        <td style="padding: 8px; border: 1px solid #ddd;">${item.nama_menu}</td>
                        <td style="padding: 8px; border: 1px solid #ddd; text-align: center;">${item.jumlah}x</td>
                        <td style="padding: 8px; border: 1px solid #ddd; text-align: right;">Rp ${formatNumber(item.harga)}</td>
                        <td style="padding: 8px; border: 1px solid #ddd; text-align: right;">Rp ${formatNumber(item.diskon)}</td>
                        <td style="padding: 8px; border: 1px solid #ddd; text-align: right;">Rp ${formatNumber(item.total)}</td>
                    </tr>
                `;
            });
            
            const detailHtml = `
                <div style="text-align: left; margin-bottom: 20px; font-size: 14px;">
                    <p><strong>ID Pembayaran:</strong> ${data.id_pembayaran}</p>
                    <p><strong>ID Pesanan:</strong> ${data.id_pesanan}</p>
                    <p><strong>Atas Nama:</strong> ${data.nama_pemesan || '-'}</p>
                    <p><strong>Metode Pembayaran:</strong> ${data.metode_pembayaran === 'cash' ? 'Tunai' : 'QRIS'}</p>
                    <p><strong>Status:</strong> <span style="color: #F59E0B; font-weight: bold;">${data.status === 'belum' ? 'Belum Lunas' : 'Lunas'}</span></p>
                </div>
                <div style="max-height: 300px; overflow-y: auto;">
                    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 13px;">
                        <thead>
                            <tr style="background: #f0f0f0;">
                                <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Menu</th>
                                <th style="padding: 10px; border: 1px solid #ddd; text-align: center;">Jumlah</th>
                                <th style="padding: 10px; border: 1px solid #ddd; text-align: right;">Harga</th>
                                <th style="padding: 10px; border: 1px solid #ddd; text-align: right;">Diskon</th>
                                <th style="padding: 10px; border: 1px solid #ddd; text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${itemsHtml}
                        </tbody>
                        <tfoot>
                            <tr style="background: #f8f9fa; font-weight: bold;">
                                <td colspan="4" style="padding: 10px; border: 1px solid #ddd; text-align: right;">Total:</td>
                                <td style="padding: 10px; border: 1px solid #ddd; text-align: right;">Rp ${formatNumber(data.total)}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            `;
            
            Swal.fire({
                title: 'Detail Transaksi',
                html: detailHtml,
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Konfirmasi Pembayaran',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#C0392B',
                width: '700px'
            }).then((result) => {
                if (result.isConfirmed) {
                    processPayment(idPembayaran);
                }
            });
        } else {
            Swal.fire({
                title: 'Error!',
                text: data.message,
                icon: 'error',
                confirmButtonColor: '#C0392B'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Error!',
            text: 'Terjadi kesalahan saat mengambil detail transaksi',
            icon: 'error',
            confirmButtonColor: '#C0392B'
        });
    });
}

function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function processPayment(idPembayaran) {
    Swal.fire({
        title: 'Proses Pembayaran?',
        text: 'Konfirmasi pembayaran untuk transaksi ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Konfirmasi',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#C0392B'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id_pembayaran', idPembayaran);
            
            fetch('index.php?page=prosesPembayaranLunas', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#C0392B'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message,
                        icon: 'error',
                        confirmButtonColor: '#C0392B'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan saat memproses pembayaran',
                    icon: 'error',
                    confirmButtonColor: '#C0392B'
                });
            });
        }
    });
}

function deletePayment(idPembayaran, idPesanan) {
    Swal.fire({
        title: 'Hapus Transaksi?',
        html: `Yakin ingin menghapus transaksi ini?<br><br>
               <strong>ID Pembayaran:</strong> ${idPembayaran}<br>
               <strong>ID Pesanan:</strong> ${idPesanan}<br><br>
               <span style="color: #dc3545;">Tindakan ini tidak dapat dibatalkan!</span>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            const formData = new FormData();
            formData.append('id_pembayaran', idPembayaran);
            formData.append('id_pesanan', idPesanan);
            
            fetch('index.php?page=deletePembayaran', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#C0392B'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message,
                        icon: 'error',
                        confirmButtonColor: '#C0392B'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Terjadi kesalahan saat menghapus transaksi',
                    icon: 'error',
                    confirmButtonColor: '#C0392B'
                });
            });
        }
    });
}
</script>

<?php require_once __DIR__ . '/../../templates/footer.php'; ?>

