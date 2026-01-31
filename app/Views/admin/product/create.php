<?php 
$current_page = 'product';
?>

<?= view('admin/partials/header', ['title' => $title]) ?>

<!-- Sidebar -->
<?= view('admin/partials/sidebar', ['current_page' => $current_page]) ?>

<!-- Main Content -->
<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-plus"></i> Add Product</h5>
        <div>
            <strong><?= esc($admin_name) ?></strong>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger ms-3">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
    
    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <h5>Please fix the following errors:</h5>
            <ul class="mb-0">
                <?php foreach(session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    
    <div class="content-card">
        <h4 class="mb-4"><i class="fas fa-box"></i> Add New Product</h4>
        
        <form action="<?= base_url('admin/product/store') ?>" method="POST">
            
            <div class="row">
                <!-- Product Package Name -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Product Package Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="product_package_name" 
                           value="<?= old('product_package_name') ?>" 
                           placeholder="Enter package name" required>
                </div>
                
                <!-- Product Value -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Product Value <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="product_value" 
                           value="<?= old('product_value') ?>" 
                           placeholder="e.g., ₹5000 or $100" required>
                </div>
                
                <!-- Product List -->
                <div class="col-md-12 mb-3">
                    <label class="form-label">Product List <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="product_list" rows="5" 
                              placeholder="Enter product details (one per line or comma separated)" required><?= old('product_list') ?></textarea>
                    <small class="text-muted">Example: Item 1, Item 2, Item 3</small>
                </div>
                
                <!-- Select Sub Admin -->
                <div class="col-md-12 mb-3">
                    <label class="form-label">Assign to Sub Admin <span class="text-danger">*</span></label>
                    <select class="form-select" name="subadmin_id" required>
                        <option value="">-- Select Sub Admin --</option>
                        <?php foreach($subAdmins as $subAdmin): ?>
                            <option value="<?= $subAdmin['id'] ?>" <?= old('subadmin_id') == $subAdmin['id'] ? 'selected' : '' ?>>
                                <?= esc($subAdmin['name']) ?> (<?= esc($subAdmin['username']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <hr>
            
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('admin/product') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Product
                </button>
            </div>
            
        </form>
    </div>
    
</div>

<?= view('admin/partials/footer') ?>