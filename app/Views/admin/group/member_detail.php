<?= view('admin/partials/header', ['title' => $title]) ?>
<?= view('admin/partials/sidebar', ['current_page' => 'groups']) ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-user"></i> Member Details</h5>
        <div class="d-flex align-items-center">
            <div class="me-3 text-end">
                <strong><?= esc($admin_name) ?></strong>
            </div>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
    
    <!-- Member Information Card -->
    <div class="content-card mb-4">
        <div class="row align-items-center mb-4">
            <div class="col-md-12">
                <div class="member-profile-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 2rem; border-radius: 10px; color: white; text-align: center;">
                    <div class="member-avatar mb-3">
                        <div style="width: 80px; height: 80px; background: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 2rem; color: #667eea; font-weight: bold;">
                            <?= strtoupper(substr($member['member_name'], 0, 1)) ?>
                        </div>
                    </div>
                    <h3 class="mb-1"><?= esc($member['member_name']) ?></h3>
                    <p class="mb-0">
                        <i class="fas fa-envelope"></i> <?= esc($member['member_email']) ?> |
                        <i class="fas fa-phone"></i> <?= esc($member['member_phone']) ?> |
                        <i class="fas fa-map-marker-alt"></i> <?= esc($member['member_state'] ?? 'N/A') ?>
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Member Details -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="info-box" style="background: #e3f2fd; padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <i class="fas fa-users" style="font-size: 2rem; color: #1976d2; margin-bottom: 0.5rem;"></i>
                    <h6 class="text-muted mb-1">Group</h6>
                    <h5 class="mb-0 text-primary"><?= esc($member['group_name']) ?></h5>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box" style="background: #e8f5e9; padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <i class="fas fa-calendar-check" style="font-size: 2rem; color: #388e3c; margin-bottom: 0.5rem;"></i>
                    <h6 class="text-muted mb-1">Joining Date</h6>
                    <h5 class="mb-0 text-success"><?= date('d M Y', strtotime($member['created_at'])) ?></h5>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box" style="background: #fff3e0; padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <i class="fas fa-calendar-times" style="font-size: 2rem; color: #f57c00; margin-bottom: 0.5rem;"></i>
                    <h6 class="text-muted mb-1">Maturity Date</h6>
                    <h5 class="mb-0 text-warning"><?= date('d M Y', strtotime($member['member_maturity_date'])) ?></h5>
                </div>
            </div>
            <div class="col-md-3">
                <div class="info-box" style="background: #f3e5f5; padding: 1.5rem; border-radius: 10px; text-align: center;">
                    <i class="fas fa-money-bill-wave" style="font-size: 2rem; color: #7b1fa2; margin-bottom: 0.5rem;"></i>
                    <h6 class="text-muted mb-1">Maturity Value</h6>
                    <h5 class="mb-0 text-purple">₹<?= number_format($group['maturity_value'], 2) ?></h5>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="<?= base_url('admin/groups/view/' . $group['id']) ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Group
            </a>
            <a href="<?= base_url('admin/groups') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-list"></i> All Groups
            </a>
        </div>
    </div>
    
    <!-- Payment Schedule Section -->
    <?php
    $db = \Config\Database::connect();
    
    // Get payment schedule
    $schedule = $db->table('payment_schedule')
        ->where('member_id', $member['id'])
        ->orderBy('schedule_month', 'ASC')
        ->get()
        ->getResultArray();
    
    // Calculate summary
    $totalExpected = 0;
    $totalPaid = 0;
    $totalPending = 0;
    $paidCount = 0;
    
    foreach($schedule as $item) {
        $totalExpected += $item['expected_amount'];
        $totalPaid += $item['paid_amount'];
        $totalPending += $item['pending_amount'];
        if($item['status'] == 'Paid') $paidCount++;
    }
    ?>
    
    <!-- Summary Cards -->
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
                        <th>Winner</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($schedule)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No payment schedule found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($schedule as $index => $item): ?>
                            <?php 
                            $isWinner = isset($item['is_winner']) ? $item['is_winner'] : 0;
                            $rowClass = '';
                            if ($item['status'] == 'Paid') {
                                $rowClass = 'table-success';
                            } elseif ($item['status'] == 'Partial') {
                                $rowClass = 'table-warning';
                            }
                            if ($isWinner == 1) {
                                $rowClass .= ' table-info';
                            }
                            ?>
                            <tr class="<?= $rowClass ?>">
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= date('F Y', strtotime($item['schedule_month'])) ?></strong></td>
                                <td>
                                    <span class="badge bg-info">
                                        ₹<?= number_format($item['expected_amount'], 2) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        ₹<?= number_format($item['paid_amount'], 2) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($item['pending_amount'] > 0): ?>
                                        <span class="badge bg-danger">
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
                                            <i class="fas fa-clock"></i> Partial
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-hourglass-half"></i> Pending
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($isWinner == 1): ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-trophy"></i> Winner
                                        </span>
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

<?= view('admin/partials/footer') ?>