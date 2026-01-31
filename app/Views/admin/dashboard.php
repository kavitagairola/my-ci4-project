<?php 
$current_page = 'dashboard';
?>

<?= view('admin/partials/header', ['title' => $title]) ?>

<?= view('admin/partials/sidebar', ['current_page' => $current_page]) ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-tachometer-alt"></i> Dashboard</h5>
        <div class="user-info">
            <div class="user-avatar">
                <?= strtoupper(substr($admin_name, 0, 1)) ?>
            </div>
            <div>
                <strong><?= esc($admin_name) ?></strong>
                <br>
                <small class="text-muted"><?= esc($admin_email) ?></small>
            </div>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Logout?')">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
    
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="content-card mb-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <h2>Welcome back, <?= esc($admin_name) ?>! 👋</h2>
        <p class="mb-0">Here's what's happening with your system today.</p>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="dashboard-card">
                <div class="card-icon blue">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3><?= $total_area_managers ?></h3>
                <p>Total Area Managers</p>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="dashboard-card">
                <div class="card-icon orange">
                    <i class="fas fa-layer-group"></i>
                </div>
                <h3><?= $total_groups ?></h3>
                <p>Total Groups</p>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="dashboard-card">
                <div class="card-icon pink">
                    <i class="fas fa-users"></i>
                </div>
                <h3><?= $total_members ?></h3>
                <p>Total Members</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="dashboard-card border-bottom border-primary border-4">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 me-3 text-primary">
                        <i class="fas fa-file-invoice-dollar fa-2x"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 text-uppercase fw-bold" style="font-size: 0.8rem;">Total Receivable</p>
                        <h3 class="mb-0 text-dark fw-bold">₹<?= number_format($total_expected, 2) ?></h3>
                    </div>
                </div>
                <small class="text-muted">Total value of all schedules</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="dashboard-card border-bottom border-success border-4">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 me-3 text-success">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 text-uppercase fw-bold" style="font-size: 0.8rem;">Total Collected</p>
                        <h3 class="mb-0 text-success fw-bold">₹<?= number_format($total_paid, 2) ?></h3>
                    </div>
                </div>
                <small class="text-muted">Amount received so far</small>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="dashboard-card border-bottom border-danger border-4">
                <div class="d-flex align-items-center mb-2">
                    <div class="rounded-circle bg-danger bg-opacity-10 p-3 me-3 text-danger">
                        <i class="fas fa-exclamation-circle fa-2x"></i>
                    </div>
                    <div>
                        <p class="text-muted mb-0 text-uppercase fw-bold" style="font-size: 0.8rem;">Total Due Amount</p>
                        <h3 class="mb-0 text-danger fw-bold">₹<?= number_format($total_due, 2) ?></h3>
                    </div>
                </div>
                <small class="text-muted">Remaining pending payments</small>
            </div>
        </div>
    </div>
    
</div>

<?= view('admin/partials/footer') ?>