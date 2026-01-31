<?= view('areamanager/partials/header', ['title' => $title]) ?>

<?= view('areamanager/partials/sidebar', ['current_page' => $current_page]) ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-box"></i> My Assigned Products</h5>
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
    
    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4><i class="fas fa-list"></i> Product List</h4>
            <span class="badge bg-primary" style="font-size: 1rem;">
                Total: <?= count($products) ?>
            </span>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Package Name</th>
                        <th>Product Details</th>
                        <th>Value</th>
                        <th>Date Assigned</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($products)): ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="fas fa-box-open fa-3x mb-3 d-block"></i>
                                No products have been assigned to you yet.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($products as $index => $product): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>
                                <td>
                                    <span class="fw-bold text-primary">
                                        <?= esc($product['product_package_name']) ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="max-height: 100px; overflow-y: auto;">
                                        <?= nl2br(esc($product['product_list'])) ?>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-success" style="font-size: 0.9em">
                                        <?= esc($product['product_value']) ?>
                                    </span>
                                </td>
                                <td>
                                    <small>
                                        <i class="fas fa-calendar"></i>
                                        <?= date('d M Y, h:i A', strtotime($product['created_at'])) ?>
                                    </small>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        <i class="fas fa-check-circle"></i> Assigned
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <?php if(!empty($products)): ?>
            <div class="mt-3">
                <small class="text-muted">
                    <i class="fas fa-info-circle"></i> 
                    Showing all products assigned to you
                </small>
            </div>
        <?php endif; ?>
    </div>
    
</div>

<?= view('areamanager/partials/footer') ?>