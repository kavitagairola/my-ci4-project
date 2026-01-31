<?= view('admin/partials/header', ['title' => 'Reports Dashboard']) ?>
<?= view('admin/partials/sidebar', ['current_page' => 'reports']) ?>

<div class="main-content">
    <div class="top-navbar">
        <h5><i class="fas fa-chart-line"></i> Reports Dashboard</h5>
        <div class="d-flex align-items-center">
            <strong><?= esc($admin_name) ?></strong>
        </div>
    </div>
    
    <div class="row">
        <?php 
        $reports = [
            ['title' => 'Members Report', 'link' => 'members', 'icon' => 'fa-users', 'color' => 'primary'],
            ['title' => 'Sponsored Report', 'link' => 'sponsored', 'icon' => 'fa-handshake', 'color' => 'success'],
            ['title' => 'Wallet Report', 'link' => 'wallet', 'icon' => 'fa-wallet', 'color' => 'warning'],
            ['title' => 'Full Earning Report', 'link' => 'earnings', 'icon' => 'fa-coins', 'color' => 'info'],
            ['title' => 'Winner Report', 'link' => 'winners', 'icon' => 'fa-trophy', 'color' => 'danger'],
            ['title' => 'Defaulter Report', 'link' => 'defaulters', 'icon' => 'fa-user-times', 'color' => 'secondary'],
        ];
        ?>
        
        <?php foreach($reports as $rpt): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="fas <?= $rpt['icon'] ?> fa-3x text-<?= $rpt['color'] ?>"></i>
                    </div>
                    <h5 class="card-title"><?= $rpt['title'] ?></h5>
                    <p class="card-text text-muted">View detailed records and export to Excel.</p>
                    <a href="<?= base_url('admin/reports/' . $rpt['link']) ?>" class="btn btn-outline-<?= $rpt['color'] ?> stretched-link">View Report</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?= view('admin/partials/footer') ?>