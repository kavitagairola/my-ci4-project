<?= view('admin/partials/header', ['title' => 'All Groups']) ?>
<?= view('admin/partials/sidebar', ['current_page' => 'groups']) ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-users"></i> All Groups</h5>
        <div class="d-flex align-items-center">
            <div class="me-3 text-end">
                <strong><?= esc($admin_name) ?></strong>
            </div>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
    
    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="fas fa-list"></i> Groups List</h4>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
    <tr>
        <th>#</th>
        <th>Group Name</th>
        <th>Created Date</th>
        <th>Closing Date</th>
        <th>Maturity Date</th>
        <th>Created By</th>
        <th>Monthly Amount</th>
        <th>Maturity Value</th>
        <!-- ❌ Removed: <th>Slots</th> -->
    </tr>
</thead>
                <tbody>
                    <?php if(empty($groups)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                <i class="fas fa-users fa-3x mb-3 d-block"></i>
                                No groups found
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($groups as $index => $group): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <strong><?= esc($group['group_name']) ?></strong>
                                    <br>
                                    <small class="text-muted"><?= esc($group['product_package_name'] ?? 'N/A') ?></small>
                                </td>
                                <td><?= date('d M Y', strtotime($group['created_at'])) ?></td>
                                <td class="text-danger">
                                    <?= date('d M Y', strtotime($group['closing_date'])) ?>
                                </td>
                                <td class="text-success">
                                    <?= date('d M Y', strtotime($group['maturity_date'])) ?>
                                </td>
                                <td>
                                    <?php if(isset($group['created_by_name']) && !empty($group['created_by_name'])): ?>
                                        <span class="badge bg-primary" style="font-size: 0.85rem;">
                                            <i class="fas fa-user-tie"></i> <?= esc($group['created_by_name']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge bg-info" style="font-size: 0.85rem;">
                                        ₹<?= number_format($group['monthly_amount'] ?? 0, 2) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-success" style="font-size: 0.85rem;">
                                        ₹<?= number_format($group['maturity_value'] ?? 0, 2) ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        <?= $group['filled_slots'] ?? 0 ?> / <?= $group['total_slots'] ?? 100 ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/groups/view/' . $group['id']) ?>" 
                                       class="btn btn-sm btn-primary" 
                                       title="View Members">
                                        <i class="fas fa-users"></i> Members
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