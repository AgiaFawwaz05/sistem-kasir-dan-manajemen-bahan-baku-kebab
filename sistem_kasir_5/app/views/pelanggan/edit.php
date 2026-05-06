<?php require_once 'app/views/templates/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-edit me-2"></i>Edit Pelanggan</h1>
    <a href="index.php?page=pelanggan" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="nama_pelanggan" class="form-label">Nama Pelanggan</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-tag"></i></span>
                            <input type="text" class="form-control" id="nama_pelanggan" name="nama_pelanggan" 
                                   value="<?php echo htmlspecialchars($pelanggan['nama_pelanggan']); ?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-list"></i></span>
                                <input type="text" class="form-control" id="alamat" name="alamat" 
                                       value="<?php echo htmlspecialchars($pelanggan['alamat']); ?>" required>
                            </div>
                        </div>
                    
                        <div class="col-md-6 mb-3">
                            <label for="telepon" class="form-label">Telepon</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-cubes"></i></span>
                                <input type="number" class="form-control" id="telepon" name="telepon" 
                                       value="<?php echo $pelanggan['telepon']; ?>" required min="0">
                            </div>
                        </div>
                    </div>
                    
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Update Pelanggan
                    </button>
                    <a href="index.php?page=pelanggan" class="btn btn-secondary">
                        <i class="fas fa-times me-1"></i>Batal
                    </a>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-success text-white">
                <i class="fas fa-history me-1"></i>Info Pelanggan
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>Ditambahkan:</strong><br>
                    <?php echo date('d M Y H:i', strtotime($pelanggan['created_at'])); ?>
                </small>
            </div>
        </div>
    </div>
</div>

<?php require_once 'app/views/templates/footer.php'; ?>