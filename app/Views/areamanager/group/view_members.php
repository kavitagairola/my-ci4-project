<?= view('admin/partials/header', ['title' => $title]) ?>
<?= view('admin/partials/sidebar', ['current_page' => 'groups']) ?>

<div class="main-content">
    <div class="top-navbar">
        <h5><i class="fas fa-users"></i> Group Members</h5>
        <div class="d-flex align-items-center">
            <div class="me-3 text-end"><strong><?= esc($admin_name) ?></strong></div>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
    
    <div class="content-card mb-4">
        <div class="row">
            <div class="col-md-12">
                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 2rem; border-radius: 10px; color: white;">
                    <h4 class="mb-3"><i class="fas fa-users"></i> <?= esc($group['group_name']) ?></h4>
                    <div class="row">
                        <div class="col-md-3"><strong>Monthly:</strong> ₹<?= number_format($group['monthly_amount'], 2) ?></div>
                        <div class="col-md-3"><strong>Maturity:</strong> ₹<?= number_format($group['maturity_value'], 2) ?></div>
                        <div class="col-md-3"><strong>Closing:</strong> <?= date('d M Y', strtotime($group['closing_date'])) ?></div>
                        <div class="col-md-3"><strong>Total Members:</strong> <?= count($members) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5><i class="fas fa-list"></i> All Members</h5>
            <a href="<?= base_url('admin/groups') ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Name</th><th>Phone</th><th>Status</th><th>Paid</th><th>Pending</th><th>Winner</th><th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($members)): ?>
                        <tr><td colspan="8" class="text-center py-4">No members found</td></tr>
                    <?php else: ?>
                        <?php foreach($members as $index => $member): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= esc($member['member_name']) ?></strong></td>
                                <td><?= esc($member['member_phone']) ?></td>
                                <td>
                                    <?php 
                                        $total = isset($member['total_months']) ? $member['total_months'] : 0;
                                        $paid = isset($member['paid_months']) ? $member['paid_months'] : 0;
                                        $percent = ($total > 0) ? round(($paid / $total) * 100) : 0;
                                    ?>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: <?= $percent ?>%">
                                            <?= $paid ?>/<?= $total ?>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-success">₹<?= number_format($member['total_paid'] ?? 0, 2) ?></td>
                                <td class="text-danger">₹<?= number_format($member['total_pending'] ?? 0, 2) ?></td>
                                <td>
                                    <?php if(isset($member['winner_month']) && $member['winner_month']): ?>
                                        <span class="badge bg-warning text-dark"><i class="fas fa-trophy"></i> <?= date('M Y', strtotime($member['winner_month'])) ?></span>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/groups/member/' . $member['id']) ?>" class="btn btn-sm btn-info"><i class="fas fa-eye"></i> Details</a>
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