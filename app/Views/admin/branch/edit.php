<?php 
$current_page = 'branch';
?>

<?= view('admin/partials/header', ['title' => $title]) ?>

<!-- Sidebar -->
<?= view('admin/partials/sidebar', ['current_page' => $current_page]) ?>

<!-- Main Content -->
<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-edit"></i> Edit Branch</h5>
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
        <h4 class="mb-4"><i class="fas fa-edit"></i> Edit Branch</h4>
        
        <form action="<?= base_url('admin/branch/update/' . $branch['id']) ?>" method="POST">
            
            <div class="row">
                <!-- Branch Name -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Branch Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="branch_name" 
                           value="<?= old('branch_name', $branch['branch_name']) ?>" 
                           placeholder="Enter branch name" required>
                </div>
                
                <!-- Branch Location -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Branch Location <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="branch_location" 
                           value="<?= old('branch_location', $branch['branch_location']) ?>" 
                           placeholder="Enter branch location" required>
                </div>
            </div>
            
            <hr>
            
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('admin/branch') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Branch
                </button>
            </div>
            
        </form>
    </div>
    
</div>

<?= view('admin/partials/footer') ?>