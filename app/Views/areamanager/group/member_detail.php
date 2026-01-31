<?= view('areamanager/partials/header', ['title' => $title]) ?>
<?= view('areamanager/partials/sidebar', ['current_page' => 'groups']) ?>

<style>
    .icon-box {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 1.2rem;
    }
    .card-hover:hover {
        transform: translateY(-2px);
        transition: transform 0.2s ease;
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.1)!important;
    }
    .table-responsive {
        border-radius: 8px;
    }
</style>

<div class="main-content bg-light">
    
    <div class="top-navbar bg-white shadow-sm mb-4 rounded-3 p-3">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-dark"><i class="fas fa-user-circle text-primary me-2"></i> Member Details</h5>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-md-block">
                    <strong class="text-dark d-block"><?= esc($areamanager_name) ?></strong>
                    <small class="text-muted"><?= esc($areamanager_email) ?></small>
                </div>
                <a href="<?= base_url('areamanager/logout') ?>" class="btn btn-sm btn-outline-danger">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </div>
    
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0">
            <i class="fas fa-check-circle me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-center text-center text-md-start gap-4">
                <div class="member-avatar">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 80px; height: 80px; font-size: 2rem;">
                        <?= strtoupper(substr($member['member_name'], 0, 1)) ?>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <h3 class="mb-1 fw-bold text-dark"><?= esc($member['member_name']) ?></h3>
                    <div class="text-muted">
                        <i class="fas fa-envelope me-1"></i> <?= esc($member['member_email']) ?>
                        <span class="mx-2">|</span>
                        <i class="fas fa-phone me-1"></i> <?= esc($member['member_phone']) ?>
                        <?php if(!empty($member['member_state'])): ?>
                            <span class="mx-2">|</span>
                            <i class="fas fa-map-marker-alt me-1"></i> <?= esc($member['member_state']) ?>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="d-flex flex-column align-items-center align-items-md-end gap-2">
                    <span class="badge bg-<?= ($member['status'] == 'Active') ? 'success' : 'secondary' ?> px-3 py-2 rounded-pill">
                        <?= esc($member['status'] ?? 'Active') ?>
                    </span>
                    <div class="bg-success bg-opacity-10 px-3 py-2 rounded-3 border border-success border-opacity-25 text-center" style="min-width: 140px;">
                        <small class="text-success text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                            <i class="fas fa-wallet me-1"></i> Wallet Balance
                        </small>
                        <div class="fs-4 fw-bold text-success">
                            ₹<?= number_format($member['wallet_balance'] ?? 0, 2) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center p-3">
                    <div class="icon-box bg-light text-primary me-3">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Group</small>
                        <h6 class="mb-0 fw-bold"><?= esc($group['group_name']) ?></h6>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center p-3">
                    <div class="icon-box bg-light text-success me-3">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Joining Date</small>
                        <h6 class="mb-0 fw-bold"><?= date('d M Y', strtotime($member['created_at'])) ?></h6>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center p-3">
                    <div class="icon-box bg-light text-warning me-3">
                        <i class="fas fa-calendar-times"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Maturity Date</small>
                        <h6 class="mb-0 fw-bold"><?= date('d M Y', strtotime($member['member_maturity_date'])) ?></h6>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex align-items-center p-3">
                    <div class="icon-box bg-light text-info me-3">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Maturity Value</small>
                        <h6 class="mb-0 fw-bold">₹<?= number_format($group['maturity_value'], 2) ?></h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
                    <h6 class="fw-bold mb-0 text-muted"><i class="fas fa-user-tag me-2"></i>Sponsored By</h6>
                </div>
                <div class="card-body">
                    <?php if(empty($member['sponsored_by'])): ?>
                        <div class="d-flex align-items-center p-3 rounded bg-light">
                            <div class="icon-box bg-white text-secondary shadow-sm me-3">
                                <i class="fas fa-user-shield"></i>
                            </div>
                            <div>
                                <h6 class="mb-0 text-dark">Area Manager</h6>
                                <small class="text-muted"><?= esc($areamanager_name) ?></small>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="d-flex align-items-center p-3 rounded bg-light">
                            <div class="icon-box bg-white text-primary shadow-sm me-3 fw-bold">
                                <?= strtoupper(substr($member['sponsor_name'] ?? 'S', 0, 1)) ?>
                            </div>
                            <div>
                                <h6 class="mb-1 text-dark"><?= esc($member['sponsor_name'] ?? 'Unknown') ?></h6>
                                <div class="small text-muted">
                                    <i class="fas fa-envelope me-1"></i> <?= esc($member['sponsor_email'] ?? '') ?>
                                    <span class="mx-1">|</span>
                                    <i class="fas fa-phone me-1"></i> <?= esc($member['sponsor_phone'] ?? '') ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-muted"><i class="fas fa-users me-2"></i>Sponsored Members</h6>
                    <span class="badge bg-light text-dark border"><?= isset($sponsoredMembers) ? count($sponsoredMembers) : 0 ?></span>
                </div>
                <div class="card-body">
                    <?php if(empty($sponsoredMembers)): ?>
                        <div class="text-center py-3 text-muted">
                            <i class="fas fa-user-plus fa-2x mb-2 opacity-50"></i>
                            <p class="mb-0 small">No referrals yet</p>
                        </div>
                    <?php else: ?>
                        <div style="max-height: 200px; overflow-y: auto;">
                            <?php foreach($sponsoredMembers as $sponsored): ?>
                                <div class="d-flex justify-content-between align-items-center p-2 mb-2 rounded bg-light hover-bg">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-box bg-white text-info shadow-sm me-3" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                            <?= strtoupper(substr($sponsored['member_name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark small"><?= esc($sponsored['member_name']) ?></div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                <?= date('d M Y', strtotime($sponsored['created_at'])) ?>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="<?= base_url('areamanager/groups/member/' . $sponsored['id']) ?>" 
                                       class="btn btn-sm btn-white border shadow-sm text-muted">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php 
    $db = \Config\Database::connect();
    
    // Auto-generate schedule if missing (Safety check)
    $scheduleCount = $db->table('payment_schedule')->where('member_id', $member['id'])->countAllResults();
    if ($scheduleCount == 0) {
        $settingsModel = new \App\Models\SettingsModel();
        $sponsoredAmount = (float) $settingsModel->get_value('sponsored_amount');
        $startDate = new \DateTime($member['created_at']);
        $endDate = new \DateTime($member['member_maturity_date']);
        $monthlyAmount = (float) $group['monthly_amount'];
        $scheduleData = [];
        $currentDate = clone $startDate;
        $monthIndex = 0; 
        
        while ($currentDate <= $endDate) {
            $expectedAmount = ($monthIndex === 0) ? ($monthlyAmount + $sponsoredAmount) : $monthlyAmount;
            $scheduleData[] = [
                'member_id' => $member['id'],
                'schedule_month' => $currentDate->format('Y-m-01'),
                'expected_amount' => $expectedAmount,
                'paid_amount' => 0.00,
                'pending_amount' => $expectedAmount,
                'status' => 'Pending'
            ];
            $currentDate->modify('+1 month');
            $monthIndex++;
        }
        if (!empty($scheduleData)) {
            $db->table('payment_schedule')->insertBatch($scheduleData);
        }
    }

    // Fetch Schedule
    $schedule = $db->table('payment_schedule')
        ->where('member_id', $member['id'])
        ->orderBy('schedule_month', 'ASC')
        ->get()
        ->getResultArray();

    // ✅ REVISED: Totals Calculation
    $totalExpected = 0;
    $totalPaid = 0;
    $totalPending = 0;
    $totalWaived = 0;
    $completedMonths = 0;
    
    foreach($schedule as $item) {
        $totalExpected += $item['expected_amount'];
        
        // If Waived, we count it as completed but don't add to Paid total
        if ($item['status'] == 'Waived') {
            $totalWaived += $item['expected_amount']; 
            $completedMonths++; 
        } else {
            // Standard Calculation
            $totalPaid += $item['paid_amount'];
            $totalPending += $item['pending_amount'];
            if($item['status'] == 'Paid') $completedMonths++;
        }
    }
    
    $completionPercent = count($schedule) > 0 ? round(($completedMonths / count($schedule)) * 100) : 0;
    ?>
    
    <div class="row g-3 mb-4">
        <div class="col">
            <div class="card border-0 shadow-sm text-center py-3 h-100 border-top border-4 border-primary">
                <div class="text-muted small text-uppercase fw-bold mb-1">Total Expected</div>
                <h5 class="text-primary fw-bold mb-0">₹<?= number_format($totalExpected, 2) ?></h5>
            </div>
        </div>
        
        <div class="col">
            <div class="card border-0 shadow-sm text-center py-3 h-100 border-top border-4 border-success">
                <div class="text-muted small text-uppercase fw-bold mb-1">Total Paid</div>
                <h5 class="text-success fw-bold mb-0">₹<?= number_format($totalPaid, 2) ?></h5>
            </div>
        </div>
        
        <div class="col">
            <div class="card border-0 shadow-sm text-center py-3 h-100 border-top border-4 border-info">
                <div class="text-muted small text-uppercase fw-bold mb-1">Total Waived</div>
                <h5 class="text-info fw-bold mb-0">₹<?= number_format($totalWaived, 2) ?></h5>
            </div>
        </div>
        
        <div class="col">
            <div class="card border-0 shadow-sm text-center py-3 h-100 border-top border-4 border-danger">
                <div class="text-muted small text-uppercase fw-bold mb-1">Total Pending</div>
                <h5 class="text-danger fw-bold mb-0">₹<?= number_format($totalPending, 2) ?></h5>
            </div>
        </div>
        
        <div class="col">
            <div class="card border-0 shadow-sm text-center py-3 h-100 border-top border-4 border-warning">
                <div class="text-muted small text-uppercase fw-bold mb-1">Completion</div>
                <h5 class="text-dark fw-bold mb-0"><?= $completionPercent ?>%</h5>
            </div>
        </div>
    </div>
    
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom pt-4 pb-3">
            <h5 class="card-title fw-bold mb-0 text-dark">
                <i class="fas fa-list text-primary me-2"></i> Monthly Payment Schedule
            </h5>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Month/Year</th>
                            <th>Expected</th>
                            <th>Paid</th>
                            <th>Pending</th>
                            <th>Status</th>
                            <th>Winner</th>
                            <th class="text-end pe-4">History</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($schedule)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">
                                    <i class="fas fa-clipboard-list fa-2x mb-3 opacity-25"></i>
                                    <p class="mb-0">No payment schedule found</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($schedule as $index => $item): ?>
                                <?php 
                                $isWinner = isset($item['is_winner']) ? $item['is_winner'] : 0;
                                $rowClass = '';
                                if ($item['status'] == 'Paid') $rowClass = ''; 
                                if ($item['status'] == 'Waived') $rowClass = 'bg-light text-muted';
                                if ($isWinner == 1) $rowClass = 'table-warning';
                                ?>
                                <tr class="<?= $rowClass ?>">
                                    <td class="ps-4 text-muted"><?= $index + 1 ?></td>
                                    <td class="fw-bold"><?= date('F Y', strtotime($item['schedule_month'])) ?></td>
                                    <td>
                                        <span class="text-dark">₹<?= number_format($item['expected_amount'], 2) ?></span>
                                    </td>
                                    <td>
                                        <?php if($item['status'] == 'Waived'): ?>
                                            <span class="text-muted small text-decoration-line-through">₹0.00</span>
                                        <?php else: ?>
                                            <span class="text-success fw-bold">
                                                ₹<?= number_format($item['paid_amount'], 2) ?>
                                            </span>
                                            
                                            <?php if($item['status'] != 'Paid'): ?>
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-primary border-0 rounded-circle ms-2" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#addPaymentModal<?= $item['id'] ?>"
                                                        style="width: 24px; height: 24px; padding: 0; line-height: 22px;"
                                                        title="Add Payment">
                                                    <i class="fas fa-plus" style="font-size: 0.7rem;"></i>
                                                </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($item['status'] == 'Waived'): ?>
                                            <span class="text-muted">-</span>
                                        <?php elseif($item['pending_amount'] > 0): ?>
                                            <span class="text-danger">
                                                ₹<?= number_format($item['pending_amount'], 2) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($item['status'] == 'Paid'): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">Paid</span>
                                        <?php elseif($item['status'] == 'Waived'): ?>
                                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">Waived</span>
                                        <?php elseif($item['status'] == 'Partial'): ?>
                                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">Partial</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill">Pending</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if($isWinner == 1): ?>
                                            <span class="badge bg-warning text-dark border border-warning rounded-pill">
                                                <i class="fas fa-crown me-1"></i> Winner
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-4">
                                        <?php
                                        $monthPayments = $db->table('member_payments')
                                            ->where('member_id', $member['id'])
                                            ->where('schedule_id', $item['id'])
                                            ->orderBy('payment_date', 'DESC')
                                            ->get()->getResultArray();
                                        ?>
                                        <?php if(!empty($monthPayments)): ?>
                                            <button class="btn btn-sm btn-light text-primary" data-bs-toggle="modal" data-bs-target="#paymentHistoryModal<?= $item['id'] ?>">
                                                <i class="fas fa-history"></i>
                                            </button>
                                        <?php else: ?>
                                            <span class="text-muted small">No history</span>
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
    
    <div class="mt-4 pb-5">
        <a href="<?= base_url('areamanager/groups/view/' . $group['id']) ?>" class="btn btn-secondary px-4">
            <i class="fas fa-arrow-left me-2"></i> Back to Group
        </a>
    </div>
    
</div>

<?php foreach($schedule as $item): ?>
    <?php if($item['status'] != 'Paid' && $item['status'] != 'Waived'): ?>
    <div class="modal fade" id="addPaymentModal<?= $item['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-white border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark">Add Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body pt-2">
                    <p class="text-muted small mb-4">
                        For Month: <span class="fw-bold text-dark"><?= date('F Y', strtotime($item['schedule_month'])) ?></span>
                    </p>
                    
                    <form action="<?= base_url('areamanager/groups/member/add-payment/' . $member['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        <input type="hidden" name="schedule_id" value="<?= $item['id'] ?>">
                        <input type="hidden" name="schedule_month" value="<?= $item['schedule_month'] ?>">
                        
                        <div class="alert alert-warning bg-opacity-10 border-0 d-flex align-items-center p-3 mb-3">
                            <i class="fas fa-info-circle text-warning me-3"></i>
                            <div>
                                <small class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem;">Pending Amount</small>
                                <div class="text-dark fw-bold fs-5">₹<?= number_format($item['pending_amount'], 2) ?></div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label small text-muted text-uppercase fw-bold">Amount (₹) *</label>
                            <input type="number" step="0.01" name="payment_amount" class="form-control form-control-lg" 
                                   placeholder="0.00" max="<?= $item['pending_amount'] ?>" required>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label small text-muted text-uppercase fw-bold">Date</label>
                                <input type="date" class="form-control" name="payment_date" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small text-muted text-uppercase fw-bold">Method</label>
                                <select name="payment_method" class="form-select" required>
                                    <option value="Cash">Cash</option>
                                    <option value="UPI">UPI</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label class="form-label small text-muted text-uppercase fw-bold">Remarks</label>
                            <textarea name="remarks" class="form-control" rows="2" placeholder="Optional notes..."></textarea>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Record Payment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <div class="modal fade" id="paymentHistoryModal<?= $item['id'] ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-light border-bottom-0">
                    <h5 class="modal-title fw-bold">History: <?= date('F Y', strtotime($item['schedule_month'])) ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <?php
                    $monthPayments = $db->table('member_payments')
                        ->where('member_id', $member['id'])
                        ->where('schedule_id', $item['id'])
                        ->orderBy('payment_date', 'DESC')
                        ->get()->getResultArray();
                    ?>
                    <table class="table table-hover mb-0">
                        <thead class="bg-white text-muted small text-uppercase">
                            <tr>
                                <th class="ps-4 py-3 font-weight-normal">Date</th>
                                <th class="py-3 font-weight-normal">Amount</th>
                                <th class="pe-4 py-3 font-weight-normal text-end">Method</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($monthPayments as $pay): ?>
                            <tr>
                                <td class="ps-4 border-bottom-0"><?= date('d M, Y', strtotime($pay['payment_date'])) ?></td>
                                <td class="text-success fw-bold border-bottom-0">₹<?= $pay['payment_amount'] ?></td>
                                <td class="pe-4 text-end border-bottom-0 text-muted"><?= $pay['payment_method'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer border-top-0 bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<?= view('areamanager/partials/footer') ?>