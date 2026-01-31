<?= view('areamanager/partials/header', ['title' => $title]) ?>

<?= view('areamanager/partials/sidebar') ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-tachometer-alt"></i> Dashboard</h5>
        <div class="d-flex align-items-center">
            <div class="me-3 text-end">
                <strong><?= esc($areamanager_name) ?></strong>
                <br>
                <small class="text-muted"><?= esc($areamanager_email) ?></small>
            </div>
            <a href="<?= base_url('areamanager/logout') ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Logout?')">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
    
    <div class="content-card mb-4" style="background: linear-gradient(135deg, #81c784 0%, #64b5f6 100%); color: white;">
        <h2>Welcome back, <?= esc($areamanager_name) ?>! 👋</h2>
        <p class="mb-0">Overview for <strong><?= $current_month_name ?></strong></p>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="content-card text-center mb-3">
                <div class="mb-2">
                    <i class="fas fa-layer-group fa-3x text-primary"></i>
                </div>
                <h3><?= $total_groups ?></h3>
                <p class="text-muted mb-0">Total Groups</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card text-center mb-3">
                <div class="mb-2">
                    <i class="fas fa-users fa-3x text-info"></i>
                </div>
                <h3><?= $total_members ?></h3>
                <p class="text-muted mb-0">Total Members</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card text-center mb-3">
                <div class="mb-2">
                    <i class="fas fa-box fa-3x text-success"></i>
                </div>
                <h3><?= $total_products ?></h3>
                <p class="text-muted mb-0">Assigned Products</p>
            </div>
        </div>
    </div>

    <h5 class="mb-3 text-secondary">
        <i class="fas fa-calendar-alt"></i> Collections for <?= $current_month_name ?>
    </h5>
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="content-card mb-3 border-start border-5 border-primary">
                <h6 class="text-muted text-uppercase mb-2">Total Expected</h6>
                <h3 class="text-primary fw-bold">₹<?= number_format($month_expected, 2) ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card mb-3 border-start border-5 border-success">
                <h6 class="text-muted text-uppercase mb-2">Total Paid</h6>
                <h3 class="text-success fw-bold">₹<?= number_format($month_paid, 2) ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card mb-3 border-start border-5 border-danger">
                <h6 class="text-muted text-uppercase mb-2">Total Due</h6>
                <h3 class="text-danger fw-bold">₹<?= number_format($month_due, 2) ?></h3>
            </div>
        </div>
    </div>
    
    <div class="content-card">
        <h5 class="mb-4"><i class="fas fa-list"></i> My Assigned Products</h5>
        <hr>
        
        <?php if(empty($products)): ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> No products assigned yet.
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach($products as $product): ?>
                    <div class="col-md-6 mb-3">
                        <div class="product-card p-3 border rounded shadow-sm">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1">
                                        <i class="fas fa-box-open text-primary me-2"></i> 
                                        <?= esc($product['product_package_name']) ?>
                                    </h6>
                                    <p class="text-muted mb-2 small">
                                        <?= nl2br(esc($product['product_list'])) ?>
                                    </p>
                                    <small class="text-muted" style="font-size: 0.75rem;">
                                        <i class="fas fa-calendar"></i> 
                                        <?= date('d M Y', strtotime($product['created_at'])) ?>
                                    </small>
                                </div>
                                <span class="badge bg-success">
                                    ₹<?= esc($product['product_value']) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
</div>

<?= view('areamanager/partials/footer') ?>