<?= view('areamanager/partials/header', ['title' => $title]) ?>
<?= view('areamanager/partials/sidebar', ['current_page' => $current_page]) ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-edit"></i> Edit Group</h5>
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
    
    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach(session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="content-card">
        <h4 class="mb-4"><i class="fas fa-users"></i> Edit Group: <?= esc($group['group_name']) ?></h4>
        
        <form action="<?= base_url('areamanager/groups/update/' . $group['id']) ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Group Name *</label>
                    <input type="text" 
                           name="group_name" 
                           class="form-control" 
                           placeholder="Enter group name" 
                           value="<?= old('group_name', $group['group_name']) ?>"
                           required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Select Product *</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">Choose a product</option>
                        <?php foreach($products as $product): ?>
                            <option value="<?= $product['id'] ?>" 
                                    <?= old('product_id', $group['product_id']) == $product['id'] ? 'selected' : '' ?>>
                                <?= esc($product['product_package_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label">Duration (Months) *</label>
                    <input type="number" 
                           name="months" 
                           class="form-control" 
                           placeholder="Enter months" 
                           min="1"
                           value="<?= old('months', $group['months']) ?>"
                           required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Monthly Amount *</label>
                    <input type="number" 
                           name="monthly_amount" 
                           class="form-control" 
                           placeholder="Enter monthly amount" 
                           step="0.01"
                           min="0"
                           value="<?= old('monthly_amount', $group['monthly_amount']) ?>"
                           required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Maturity Value *</label>
                    <input type="number" 
                           name="maturity_value" 
                           class="form-control" 
                           placeholder="Enter maturity value" 
                           step="0.01"
                           min="0"
                           value="<?= old('maturity_value', $group['maturity_value']) ?>"
                           required>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Total Slots *</label>
                    <input type="number" 
                           name="total_slots" 
                           class="form-control" 
                           placeholder="e.g., 100" 
                           min="1"
                           value="<?= old('total_slots', $group['total_slots']) ?>"
                           required>
                    <small class="text-muted">Current: <?= $group['filled_slots'] ?? 0 ?> members</small>
                </div>
            </div>
            
            <!-- Show Current Dates -->
            <div class="alert alert-info">
                <h6 class="mb-2"><i class="fas fa-calendar"></i> Group Dates:</h6>
                <div class="row">
                    <div class="col-md-4">
                        <strong>Created Date:</strong><br>
                        <?= date('d M Y', strtotime($group['created_at'])) ?>
                    </div>
                    <div class="col-md-4">
                        <strong>Closing Date:</strong><br>
                        <span class="text-danger">
                            <?= isset($group['closing_date']) ? date('d M Y', strtotime($group['closing_date'])) : 'Not set' ?>
                        </span>
                    </div>
                    <div class="col-md-4">
                        <strong>Maturity Date:</strong><br>
                        <span class="text-success">
                            <?= date('d M Y', strtotime($group['maturity_date'])) ?>
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="group_description" 
                          class="form-control" 
                          rows="3" 
                          placeholder="Optional description about this group"><?= old('group_description', $group['group_description']) ?></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Group
                </button>
                <a href="<?= base_url('areamanager/groups') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Groups
                </a>
            </div>
        </form>
    </div>
</div>

<?= view('areamanager/partials/footer') ?>