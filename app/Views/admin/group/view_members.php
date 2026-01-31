<?= view('admin/partials/header', ['title' => $title]) ?>
<?= view('admin/partials/sidebar', ['current_page' => 'groups']) ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-users"></i> Group Members</h5>
        <div class="d-flex align-items-center">
            <div class="me-3 text-end">
                <strong><?= esc($admin_name) ?></strong>
            </div>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
    
    <!-- Group Info Card -->
    <div class="content-card mb-4">
        <div class="row">
            <div class="col-md-12">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 2rem; border-radius: 10px; color: white;">
                    <h4 class="mb-3">
                        <i class="fas fa-users"></i> <?= esc($group['group_name']) ?>
                    </h4>
                    <div class="row">
                        <div class="col-md-3">
                            <strong>Monthly Amount:</strong>
                            <h5>₹<?= number_format($group['monthly_amount'], 2) ?></h5>
                        </div>
                        <div class="col-md-3">
                            <strong>Maturity Value:</strong>
                            <h5>₹<?= number_format($group['maturity_value'], 2) ?></h5>
                        </div>
                        <div class="col-md-3">
                            <strong>Closing Date:</strong>
                            <h5><?= date('d M Y', strtotime($group['closing_date'])) ?></h5>
                        </div>
                        <div class="col-md-3">
                            <strong>Total Members:</strong>
                            <h5><?= count($members) ?></h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Members List -->
    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5><i class="fas fa-list"></i> All Members</h5>
            <a href="<?= base_url('admin/groups') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Groups
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Member Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Joining Date</th>
                        <th>Maturity Date</th>
                        <th>Payment Status</th>
                        <th>Total Paid</th>
                        <th>Total Pending</th>
                        <th>Winner</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($members)): ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                <i class="fas fa-users fa-3x mb-3 d-block"></i>
                                No members in this group
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($members as $index => $member): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <strong><?= esc($member['member_name']) ?></strong>
                                </td>
                                <td><?= esc($member['member_email']) ?></td>
                                <td><?= esc($member['member_phone']) ?></td>
                                <td><?= date('d M Y', strtotime($member['created_at'])) ?></td>
                                <td class="text-success">
                                    <?= date('d M Y', strtotime($member['member_maturity_date'])) ?>
                                </td>
                                <td>
                                    <div class="progress" style="height: 25px;">
                                        <?php 
                                        $percentage = $member['total_months'] > 0 
                                            ? round(($member['paid_months'] / $member['total_months']) * 100) 
                                            : 0;
                                        ?>
                                        <div class="progress-bar bg-success" 
                                             role="progressbar" 
                                             style="width: <?= $percentage ?>%">
                                            <?= $member['paid_months'] ?>/<?= $member['total_months'] ?> (<?= $percentage ?>%)
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-success" style="font-size: 0.85rem;">
                                        ₹<?= number_format($member['total_paid'] ?? 0, 2) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if($member['total_pending'] > 0): ?>
                                        <span class="badge bg-danger" style="font-size: 0.85rem;">
                                            ₹<?= number_format($member['total_pending'], 2) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($member['winner_month']): ?>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-trophy"></i> 
                                            <?= date('M Y', strtotime($member['winner_month'])) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/groups/member/' . $member['id']) ?>" 
                                       class="btn btn-sm btn-info" 
                                       title="View Full Details">
                                        <i class="fas fa-eye"></i> Details
                                    </a>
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