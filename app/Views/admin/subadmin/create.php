<?php 
$current_page = 'subadmin';
?>

<?= view('admin/partials/header', ['title' => $title]) ?>

<!-- Sidebar -->
<?= view('admin/partials/sidebar', ['current_page' => $current_page]) ?>

<!-- Main Content -->
<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-user-plus"></i> Add Sub Admin</h5>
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
        <h4 class="mb-4"><i class="fas fa-user-plus"></i> Add New Sub Admin</h4>
        
        <form action="<?= base_url('admin/subadmin/store') ?>" method="POST">
            
            <div class="row">
                <!-- Name -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" 
                           value="<?= old('name') ?>" required>
                </div>
                
                <!-- Email -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" name="email" 
                           value="<?= old('email') ?>" required>
                </div>
                
                <!-- Phone -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="phone" 
                           value="<?= old('phone') ?>" required>
                </div>
                
                <!-- Address -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Address <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="address" rows="1" required><?= old('address') ?></textarea>
                </div>
                
                <!-- City -->
                <div class="col-md-4 mb-3">
                    <label class="form-label">City <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="city" 
                           value="<?= old('city') ?>" required>
                </div>
                
                <!-- State -->
                <div class="col-md-4 mb-3">
                    <label class="form-label">State <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="state" 
                           value="<?= old('state') ?>" required>
                </div>
                
                <!-- Pincode -->
                <div class="col-md-4 mb-3">
                    <label class="form-label">Pincode <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="pincode" 
                           value="<?= old('pincode') ?>" maxlength="6" required>
                </div>
                
                <!-- Branch Dropdown -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Select Branch <span class="text-danger">*</span></label>
                    <select class="form-select" name="branch_id" required>
                        <option value="">-- Select Branch --</option>
                        <?php foreach($branches as $branch): ?>
                            <option value="<?= $branch['id'] ?>" <?= old('branch_id') == $branch['id'] ? 'selected' : '' ?>>
                                <?= esc($branch['branch_name']) ?> - <?= esc($branch['branch_location']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Username -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="username" 
                           value="<?= old('username') ?>" required>
                    <small class="text-muted">Must be unique (alphanumeric only)</small>
                </div>
                
                <!-- Password -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="password" required>
                    <small class="text-muted">Min 8 characters</small>
                </div>
                
                <!-- Confirm Password -->
                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" name="confirm_password" required>
                </div>
            </div>
            
            <hr>
            
            <div class="d-flex justify-content-between">
                <a href="<?= base_url('admin/subadmin') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Sub Admin
                </button>
            </div>
            
        </form>
    </div>
    
</div>

<?= view('admin/partials/footer') ?>