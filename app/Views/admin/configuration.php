<?= view('admin/partials/header', ['title' => $title]) ?>
<?= view('admin/partials/sidebar', ['current_page' => $current_page]) ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-hand-holding-usd"></i> Sponsored Amount Settings</h5>
        <div>
            <strong><?= esc($admin_name) ?></strong>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger ms-3">
                <i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="content-card">
        <h3><i class="fas fa-edit"></i> Update Sponsored Amount</h3>
        <p class="text-muted">This amount will be added to the <strong>1st month's payment</strong> for all new members.</p>
        <hr>
        
        <form action="<?= base_url('admin/dashboard/update-configuration') ?>" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Sponsored Amount (₹)</label>
                    <div class="input-group">
                        <span class="input-group-text">₹</span>
                        <input type="number" step="0.01" name="sponsored_amount" 
                               class="form-control form-control-lg" 
                               value="<?= esc($sponsored_amount) ?>" required>
                    </div>
                </div>
                
                <div class="col-12 mt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Save Amount
                    </button>
                </div>
            </div>
        </form>
    </div>
    
</div>

<?= view('admin/partials/footer') ?>