<?= view('areamanager/partials/header', ['title' => $title]) ?>
<?= view('areamanager/partials/sidebar', ['current_page' => $current_page]) ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-plus-circle"></i> Create New Group</h5>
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
        <h4 class="mb-4"><i class="fas fa-users"></i> Create New Group</h4>
        
        <form action="<?= base_url('areamanager/groups/store') ?>" method="post">
            <?= csrf_field() ?>
            
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Group Name *</label>
                    <input type="text" 
                           name="group_name" 
                           class="form-control" 
                           placeholder="Enter group name" 
                           value="<?= old('group_name') ?>"
                           required>
                </div>
                
                <div class="col-md-6">
                    <label class="form-label">Select Product *</label>
                    <select name="product_id" class="form-select" required>
                        <option value="">Choose a product</option>
                        <?php foreach($products as $product): ?>
                            <option value="<?= $product['id'] ?>" <?= old('product_id') == $product['id'] ? 'selected' : '' ?>>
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
                           id="months"
                           class="form-control" 
                           placeholder="e.g., 12" 
                           min="1"
                           value="<?= old('months') ?>"
                           required>
                    <small class="text-muted">How many months will this group run?</small>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Monthly Amount *</label>
                    <input type="number" 
                           name="monthly_amount" 
                           class="form-control" 
                           placeholder="e.g., 2000" 
                           step="0.01"
                           min="0"
                           value="<?= old('monthly_amount') ?>"
                           required>
                    <small class="text-muted">Amount to be paid each month</small>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Maturity Value *</label>
                    <input type="number" 
                           name="maturity_value" 
                           class="form-control" 
                           placeholder="e.g., 25000" 
                           step="0.01"
                           min="0"
                           value="<?= old('maturity_value') ?>"
                           required>
                    <small class="text-muted">Final maturity amount</small>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">Total Slots *</label>
                    <input type="number" 
                           name="total_slots" 
                           class="form-control" 
                           placeholder="e.g., 100" 
                           min="1"
                           value="<?= old('total_slots', 100) ?>"
                           required>
                    <small class="text-muted">Maximum members allowed</small>
                </div>
            </div>
            
            <!-- Auto-Calculated Dates Display -->
            <div class="alert alert-info">
                <h6 class="mb-2"><i class="fas fa-info-circle"></i> Auto-Calculated Dates:</h6>
                <div class="row">
                    <div class="col-md-4">
                        <strong>Created Date:</strong><br>
                        <span id="createdDate"><?= date('d M Y') ?></span>
                    </div>
                    <div class="col-md-4">
                        <strong>Closing Date:</strong><br>
                        <span id="closingDate" class="text-danger">
                            <?php
                            $closing = new DateTime();
                            $closing->modify('+60 days');
                            echo $closing->format('d M Y');
                            ?>
                        </span>
                        <small class="d-block text-muted">(Created Date + 60 days)</small>
                    </div>
                    <div class="col-md-4">
                        <strong>Maturity Date:</strong><br>
                        <span id="maturityDate" class="text-success">-</span>
                        <small class="d-block text-muted">(Based on duration)</small>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="group_description" 
                          class="form-control" 
                          rows="3" 
                          placeholder="Optional description about this group"><?= old('group_description') ?></textarea>
            </div>
            
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Group
                </button>
                <a href="<?= base_url('areamanager/groups') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-update maturity date when months change
document.getElementById('months').addEventListener('input', function() {
    const months = parseInt(this.value) || 0;
    
    if (months > 0) {
        const today = new Date();
        const maturityDate = new Date(today);
        maturityDate.setMonth(maturityDate.getMonth() + months);
        
        const options = { year: 'numeric', month: 'short', day: '2-digit' };
        document.getElementById('maturityDate').textContent = maturityDate.toLocaleDateString('en-GB', options);
    } else {
        document.getElementById('maturityDate').textContent = '-';
    }
});
</script>

<?= view('areamanager/partials/footer') ?>