<?= view('areamanager/partials/header', ['title' => $title]) ?>
<?= view('areamanager/partials/sidebar', ['current_page' => $current_page]) ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-users"></i> View Groups</h5>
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
    
    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="fas fa-list"></i> Group List</h4>
            <a href="<?= base_url('areamanager/groups/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Group
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Group Name</th>
                        <th>Created Date</th>
                        <th>Closing Date</th>
                        <th>Members</th>
                        <th>Maturity Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($groups)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fas fa-users fa-3x mb-3 d-block"></i>
                                No groups found. <a href="<?= base_url('areamanager/groups/create') ?>">Add one now</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($groups as $index => $group): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <strong><?= esc($group['group_name']) ?></strong>
                                </td>
                                <td><?= date('d M Y', strtotime($group['created_at'])) ?></td>
                                <td class="text-danger fw-bold">
                                    <?= $group['closing_date'] ? date('d M Y', strtotime($group['closing_date'])) : 'N/A' ?>
                                </td>
                                <td>
                                    <span class="badge bg-info" style="font-size: 0.9rem;">
                                        <?= $group['member_count'] ?? 0 ?>
                                    </span>
                                </td>
                                <td class="text-primary">
                                    <i class="fas fa-calendar-alt"></i>
                                    <?= $group['maturity_date'] ? date('d M Y', strtotime($group['maturity_date'])) : 'N/A' ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('areamanager/groups/view/' . $group['id']) ?>" 
                                       class="btn btn-sm btn-primary">
                                        <i class="fas fa-users"></i> Members
                                    </a>
                                    <a href="<?= base_url('areamanager/groups/edit/' . $group['id']) ?>" 
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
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

<?= view('areamanager/partials/footer') ?>