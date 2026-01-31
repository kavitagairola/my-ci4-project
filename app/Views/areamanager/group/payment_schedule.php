<?= view('areamanager/partials/header', ['title' => $title]) ?>
<?= view('areamanager/partials/sidebar', ['current_page' => $current_page]) ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-calendar-check"></i> Payment Schedule</h5>
        <div class="d-flex align-items-center">
            <div class="me-3 text-end">
                <strong><?= esc($areamanager_name) ?></strong>
                <br>
                <small class="text-muted"><?= esc($areamanager_email) ?></small>
            </div>
            <a href="<?= base_url('areamanager/logout') ?>" class="btn btn-sm btn-outline-danger">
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
    
    <!-- Member Info Banner -->
    <div class="content-card mb-4" style="background: linear-gradient(135deg, #81c784 0%, #64b5f6 100%); color: white;">
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="mb-0">
                    <i class="fas fa-user-circle"></i>
                    <?= esc($member['member_name']) ?>
                </h5>
                <small><?= esc($member['member_email']) ?></small>
            </div>
            <div class="col-md-4 text-center">
                <strong>Monthly Amount:</strong> ₹<?= number_format($group['monthly_amount'], 2) ?>
            </div>
            <div class="col-md-4 text-end">
                <a href="<?= base_url('areamanager/groups/member/' . $member['id']) ?>" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to Details
                </a>
            </div>
        </div>
    </div>
    
    <!-- Schedule Summary -->
    <?php 
    $totalExpected = 0;
    $totalPaid = 0;
    $totalPending = 0;
    $paidCount = 0;
    $pendingCount = 0;
    
    foreach($schedule as $item) {
        $totalExpected += $item['expected_amount'];
        $totalPaid += $item['paid_amount'];
        $totalPending += $item['pending_amount'];
        if($item['status'] == 'Paid') $paidCount++;
        if($item['status'] == 'Pending') $pendingCount++;
    }
    ?>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="content-card text-center" style="background: #e3f2fd;">
                <h6 class="text-muted">Total Expected</h6>
                <h4 class="text-primary">₹<?= number_format($totalExpected, 2) ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="content-card text-center" style="background: #e8f5e9;">
                <h6 class="text-muted">Total Paid</h6>
                <h4 class="text-success">₹<?= number_format($totalPaid, 2) ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="content-card text-center" style="background: #fff3e0;">
                <h6 class="text-muted">Total Pending</h6>
                <h4 class="text-warning">₹<?= number_format($totalPending, 2) ?></h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="content-card text-center" style="background: #f3e5f5;">
                <h6 class="text-muted">Completion</h6>
                <h4 class="text-info">
                    <?= count($schedule) > 0 ? round(($paidCount / count($schedule)) * 100) : 0 ?>%
                </h4>
            </div>
        </div>
    </div>
    
    <!-- Payment Schedule Table -->
    <div class="content-card">
        <h5 class="mb-4">
            <i class="fas fa-list"></i> Monthly Payment Schedule
            <span class="badge bg-primary float-end">Total Months: <?= count($schedule) ?></span>
        </h5>
        
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Month/Year</th>
                        <th>Expected Amount</th>
                        <th>Paid Amount</th>
                        <th>Pending Amount</th>
                        <th>Status</th>
                        <th>Payment Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($schedule)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No schedule found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($schedule as $index => $item): ?>
                            <tr class="<?= $item['status'] == 'Paid' ? 'table-success' : ($item['status'] == 'Partial' ? 'table-warning' : '') ?>">
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <strong><?= date('F Y', strtotime($item['schedule_month'])) ?></strong>
                                </td>
                                <td>
                                    <span class="badge bg-info" style="font-size: 0.9rem;">
                                        ₹<?= number_format($item['expected_amount'], 2) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success" style="font-size: 0.9rem;">
                                        ₹<?= number_format($item['paid_amount'], 2) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($item['pending_amount'] > 0): ?>
                                        <span class="badge bg-danger" style="font-size: 0.9rem;">
                                            ₹<?= number_format($item['pending_amount'], 2) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($item['status'] == 'Paid'): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle"></i> Paid
                                        </span>
                                    <?php elseif($item['status'] == 'Partial'): ?>
                                        <span class="badge bg-warning">
                                            <i class="fas fa-exclamation-circle"></i> Partial
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-clock"></i> Pending
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($item['payment_date']): ?>
                                        <small><?= date('d M Y', strtotime($item['payment_date'])) ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= view('areamanager/partials/footer') ?>