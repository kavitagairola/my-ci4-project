<?= view('areamanager/partials/header', ['title' => $title]) ?>
<?= view('areamanager/partials/sidebar', ['current_page' => $current_page]) ?>

<div class="main-content">
    
    <div class="top-navbar">
        <h5><i class="fas fa-info-circle"></i> Group Details</h5>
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
    
    <div class="row">
        <!-- Left Side: Group Info -->
        <div class="col-md-5">
            <div class="content-card">
                <h5 class="mb-4">
                    <i class="fas fa-info-circle"></i> Group Info
                </h5>
                
                <table class="table table-borderless">
                    <tr>
                        <th style="width: 50%;">Group Name:</th>
                        <td><strong><?= esc($group['group_name']) ?></strong></td>
                    </tr>
                    <tr>
                        <th>Months:</th>
                        <td><?= $group['months'] ?></td>
                    </tr>
                    <tr>
                        <th>Monthly Amount:</th>
                        <td>
                            <span class="badge bg-success" style="font-size: 0.9rem; padding: 6px 12px;">
                                ₹<?= number_format($group['monthly_amount'], 2) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Maturity Value:</th>
                        <td>
                            <span class="badge bg-primary" style="font-size: 0.9rem; padding: 6px 12px;">
                                ₹<?= number_format($group['maturity_value'], 2) ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Closing Date:</th>
                        <td class="text-danger">
                            <i class="fas fa-calendar-times"></i>
                            <?= date('d M Y', strtotime($group['closing_date'])) ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Maturity Date:</th>
                        <td class="text-primary">
                            <i class="fas fa-calendar-check"></i>
                            <?= date('d M Y', strtotime($group['maturity_date'])) ?>
                        </td>
                    </tr>
                    
                    <!-- Members Created -->
                    <tr>
                        <th>Members Created:</th>
                        <td>
                            <span class="badge bg-info" style="font-size: 0.9rem; padding: 6px 12px;">
                                <?= $group['filled_slots'] ?? 0 ?> / <?= $group['total_slots'] ?? 100 ?>
                            </span>
                        </td>
                    </tr>
                    
                    <!-- Slots Left -->
                    <tr>
                        <th>Slots Left:</th>
                        <td>
                            <?php 
                                $totalSlots = $group['total_slots'] ?? 100;
                                $filledSlots = $group['filled_slots'] ?? 0;
                                $slotsLeft = $totalSlots - $filledSlots;
                                $badgeColor = $slotsLeft > 50 ? 'bg-success' : ($slotsLeft > 20 ? 'bg-warning' : 'bg-danger');
                            ?>
                            <span class="badge <?= $badgeColor ?>" style="font-size: 0.9rem; padding: 6px 12px;">
                                <?= $slotsLeft ?>
                            </span>
                        </td>
                    </tr>
                </table>
                
                <!-- Days Remaining Warning -->
                <?php 
                    $today = new DateTime();
                    $closingDate = new DateTime($group['closing_date']);
                    $daysLeft = $today->diff($closingDate)->days;
                ?>
                
                <?php if($daysLeft <= 60 && $slotsLeft > 0): ?>
                    <div class="alert alert-warning" style="border-radius: 10px; border-left: 4px solid #ffc107;">
                        <i class="fas fa-exclamation-triangle"></i>
                        <strong>Only <?= $daysLeft ?> days left</strong> to fill <?= $slotsLeft ?> remaining slots!
                    </div>
                <?php endif; ?>
                
                <a href="<?= base_url('areamanager/groups') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>

        <!-- Right Side: Members Table -->
        <div class="col-md-7">
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>
                        <i class="fas fa-users"></i> Members (<?= count($members) ?>)
                    </h5>
                    
                    <?php if($slotsLeft > 0): ?>
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                            <i class="fas fa-user-plus"></i> Add Member
                        </button>
                    <?php else: ?>
                        <button class="btn btn-sm btn-secondary" disabled>
                            <i class="fas fa-lock"></i> Slots Full
                        </button>
                    <?php endif; ?>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>State</th>
                                <th>Joined</th>
                                <th>Maturity</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                       <tbody>
    <?php if(empty($members)): ?>
        <tr>
            <td colspan="7" class="text-center text-muted py-4">
                <i class="fas fa-users fa-3x mb-3 d-block"></i>
                No members found
            </td>
        </tr>
    <?php else: ?>
        <?php foreach($members as $index => $member): ?>
            <tr>
                <td><?= $index + 1 ?></td>
                <td>
                    <strong><?= esc($member['member_name']) ?></strong>
                    <br>
                    <small class="text-muted"><?= esc($member['member_email']) ?></small>
                </td>
                <td><?= esc($member['member_phone']) ?></td>
                <td><small><?= esc($member['member_state']) ?></small></td>
                <td><small><?= date('d M Y', strtotime($member['created_at'])) ?></small></td>
                <td>
                    <?php if(isset($member['member_maturity_date']) && !empty($member['member_maturity_date'])): ?>
                        <span class="badge bg-success">
                            <?= date('d M Y', strtotime($member['member_maturity_date'])) ?>
                        </span>
                    <?php else: ?>
                        <span class="badge bg-secondary">N/A</span>
                    <?php endif; ?>
                </td>
                <td>
                    <!-- ✅ Only View Button (No Delete) -->
                   <td>
    <!-- ✅ Link to Member Detail Page -->
    <a href="<?= base_url('areamanager/groups/member/' . $member['id']) ?>" 
       class="btn btn-sm btn-info">
        <i class="fas fa-eye"></i> View
    </a>
</td>
                </td>
            </tr>
            
            <!-- View Member Details Modal (same as before) -->
            <div class="modal fade" id="viewMemberModal<?= $member['id'] ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header" style="background: linear-gradient(135deg, #81c784 0%, #64b5f6 100%); color: white;">
                            <h5 class="modal-title">
                                <i class="fas fa-user-circle"></i> Member Details
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Full Name</label>
                                    <div class="fw-bold"><?= esc($member['member_name']) ?></div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Email Address</label>
                                    <div class="fw-bold"><?= esc($member['member_email']) ?></div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Phone Number</label>
                                    <div class="fw-bold"><?= esc($member['member_phone']) ?></div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Status</label>
                                    <div>
                                        <span class="badge bg-success">
                                            <?= esc($member['status'] ?? 'Active') ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="col-md-12 mb-3">
                                    <label class="text-muted small">Address</label>
                                    <div class="fw-bold"><?= esc($member['member_address']) ?: 'Not provided' ?></div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Joined Date</label>
                                    <div class="fw-bold">
                                        <i class="fas fa-calendar text-primary"></i>
                                        <?= date('d M Y, h:i A', strtotime($member['created_at'])) ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="text-muted small">Maturity Date</label>
                                    <div class="fw-bold">
                                        <?php if(isset($member['member_maturity_date']) && !empty($member['member_maturity_date'])): ?>
                                            <i class="fas fa-calendar-check text-success"></i>
                                            <?= date('d M Y', strtotime($member['member_maturity_date'])) ?>
                                        <?php else: ?>
                                            <span class="text-muted">Not set</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                <div class="col-md-12">
                                    <div class="alert alert-info" style="border-radius: 10px;">
                                        <i class="fas fa-info-circle"></i>
                                        <strong>Group:</strong> <?= esc($group['group_name']) ?>
                                        <br>
                                        <strong>Monthly Amount:</strong> ₹<?= number_format($group['monthly_amount'], 2) ?>
                                        <br>
                                        <strong>Total Maturity:</strong> ₹<?= number_format($group['maturity_value'], 2) ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="fas fa-times"></i> Close
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Member Modal -->
<!-- Add Member Modal -->
<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus"></i> Add New Member
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('areamanager/groups/add-member/' . $group['id']) ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Member Name *</label>
                            <input type="text" 
                                   name="member_name" 
                                   class="form-control" 
                                   placeholder="Enter full name" 
                                   required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email *</label>
                            <input type="email" 
                                   name="member_email" 
                                   class="form-control" 
                                   placeholder="Enter email address" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone Number *</label>
                            <input type="text" 
                                   name="member_phone" 
                                   class="form-control" 
                                   placeholder="Enter phone number" 
                                   required>
                        </div>
                        
                        <!-- ✅ CHANGED: member_state to member_state -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">State *</label>
                            <input type="text" 
                                   name="member_state" 
                                   class="form-control" 
                                   placeholder="Enter state" 
                                   required>
                        </div>
                    </div>
                    
                    <!-- ✅ ADDED: Address field -->
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Address *</label>
                            <textarea 
                                name="member_address" 
                                class="form-control" 
                                placeholder="Enter full address" 
                                rows="2" 
                                required></textarea>
                        </div>
                    </div>
                    
                    <!-- Sponsored By Dropdown -->
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                <i class="fas fa-user-tag"></i> Sponsored By
                            </label>
                            <select name="sponsored_by" class="form-select">
                                <option value="" selected>
                                    <?= esc($areamanager_name) ?> (Area Manager)
                                </option>
                                <?php if(!empty($members)): ?>
                                    <optgroup label="Existing Members">
                                        <?php foreach($members as $existingMember): ?>
                                            <option value="<?= $existingMember['id'] ?>">
                                                <?= esc($existingMember['member_name']) ?> 
                                                (<?= esc($existingMember['member_phone']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    </optgroup>
                                <?php endif; ?>
                            </select>
                            <small class="text-muted">
                                Select who referred this member. Default is Area Manager.
                            </small>
                        </div>
                    </div>
                    
                    <!-- Display Maturity Date -->
                    <div class="alert alert-info">
                        <i class="fas fa-calendar-alt"></i>
                        <strong>Maturity Date:</strong> 
                        <?= date('d M Y', strtotime($group['maturity_date'])) ?> 
                        (will be auto-assigned)
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-user-plus"></i> Add Member
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= view('areamanager/partials/footer') ?>