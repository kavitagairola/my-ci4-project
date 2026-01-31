<?php 
$current_page = 'product';
?>

<?= view('admin/partials/header', ['title' => $title]) ?>

<!-- Sidebar -->
<?= view('admin/partials/sidebar', ['current_page' => $current_page]) ?>

<!-- Main Content -->
<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-box"></i> Products</h5>
        <div>
            <strong><?= esc($admin_name) ?></strong>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger ms-3">
                <i class="fas fa-sign-out-alt"></i> Logout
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
    
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="fas fa-list"></i> Product List</h4>
            <a href="<?= base_url('admin/product/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Product
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Package Name</th>
                        <th>Product List</th>
                        <th>Value</th>
                        <th>Assigned To</th>
                        <th>Created At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($products)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                No products found. <a href="<?= base_url('admin/product/create') ?>">Add one now</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($products as $index => $product): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td><strong><?= esc($product['product_package_name']) ?></strong></td>
                                <td><?= substr(esc($product['product_list']), 0, 50) ?>...</td>
                                <td><span class="badge bg-success"><?= esc($product['product_value']) ?></span></td>
                                <td><i class="fas fa-user text-primary"></i> <?= esc($product['subadmin_name']) ?></td>
                                <td><?= date('d M Y', strtotime($product['created_at'])) ?></td>
                                <td>
                                    <a href="<?= base_url('admin/product/edit/' . $product['id']) ?>" 
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="<?= base_url('admin/product/delete/' . $product['id']) ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this product?')">
                                        <i class="fas fa-trash"></i> Delete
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