<?= view('admin/partials/header') ?>
<?= view('admin/partials/sidebar', ['current_page' => 'reports']) ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5><i class="fas fa-users"></i> <?= $title ?></h5>
        <a href="<?= base_url('admin/reports') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="content-card mb-4">
        <form method="get">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Sub Admin</label>
                    <select name="subadmin_id" class="form-select" id="subAdminSelect">
                        <option value="">-- All --</option>
                        <?php foreach($subAdmins as $sa): ?>
                            <option value="<?= $sa['id'] ?>" <?= ($filters['subadmin_id'] ?? '') == $sa['id'] ? 'selected' : '' ?>>
                                <?= esc($sa['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Group</label>
                    <select name="group_id" class="form-select" id="groupSelect">
                        <option value="">-- All --</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">From Date</label>
                    <input type="date" name="date_from" class="form-control" value="<?= $filters['date_from'] ?? '' ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">To Date</label>
                    <input type="date" name="date_to" class="form-control" value="<?= $filters['date_to'] ?? '' ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 me-2" title="Filter"><i class="fas fa-filter"></i></button>
                    <button type="submit" name="export" value="csv" class="btn btn-success w-100" title="Export CSV"><i class="fas fa-download"></i></button>
                </div>
            </div>
        </form>
    </div>

    <div class="content-card">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
          <thead>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Phone</th>
        <th>Group</th>
        <th>Months</th> <th>Monthly Amt</th> <th>Maturity Amt</th> <th>Sub Admin</th>
        <th>Sponsor</th>
        <th>Date</th>
        <th>Status</th>
    </tr>
</thead>

<tbody>
    <?php foreach($results as $r): ?>
    <tr>
        <td><?= $r['id'] ?></td>
        <td><?= esc($r['member_name']) ?></td>
        <td><?= esc($r['member_phone']) ?></td>
        <td><?= esc($r['group_name']) ?></td>
        
        <td><?= esc($r['months']) ?></td>
        <td><?= esc($r['monthly_amount']) ?></td>
        <td><?= esc($r['maturity_value']) ?></td>
        
        <td><?= esc($r['subadmin_name']) ?></td>
        <td><?= esc($r['sponsor_name'] ?? '-') ?></td>
        <td><?= date('Y-m-d', strtotime($r['created_at'])) ?></td>
        <td><span class="badge bg-<?= ($r['status']=='Active')?'success':'danger' ?>"><?= $r['status'] ?></span></td>
    </tr>
    <?php endforeach; ?>
</tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const subAdminSelect = document.getElementById('subAdminSelect');
        const groupSelect = document.getElementById('groupSelect');
        
        // Check if pre-selected (for page reload)
        const selectedSubAdmin = "<?= $filters['subadmin_id'] ?? '' ?>";
        const selectedGroup = "<?= $filters['group_id'] ?? '' ?>";

        if(subAdminSelect) {
            // Load on change
            subAdminSelect.addEventListener('change', function() {
                const saId = this.value;
                loadGroups(saId, null);
            });

            // Load on init (if filter was applied)
            if(selectedSubAdmin) {
                loadGroups(selectedSubAdmin, selectedGroup);
            }
        }

        function loadGroups(subAdminId, preSelectedId) {
            // Reset dropdown
            groupSelect.innerHTML = '<option value="">Loading...</option>';
            groupSelect.disabled = true;

            if(!subAdminId) {
                groupSelect.innerHTML = '<option value="">-- All --</option>';
                groupSelect.disabled = false;
                return;
            }

            // Fetch Data
            fetch('<?= base_url('admin/group/get-groups-by-subadmin/') ?>' + subAdminId)
                .then(response => response.json())
                .then(data => {
                    groupSelect.innerHTML = '<option value="">-- All --</option>';
                    
                    if(data.groups && data.groups.length > 0) {
                        data.groups.forEach(g => {
                            // Check if this group should be selected
                            const isSelected = (preSelectedId && preSelectedId == g.id) ? 'selected' : '';
                            groupSelect.innerHTML += `<option value="${g.id}" ${isSelected}>${g.label}</option>`;
                        });
                    } else {
                        groupSelect.innerHTML = '<option value="">No Groups Found</option>';
                    }
                    groupSelect.disabled = false;
                })
                .catch(error => {
                    console.error('Error:', error);
                    groupSelect.innerHTML = '<option value="">Error Loading</option>';
                    groupSelect.disabled = false;
                });
        }
    });
</script>

<?= view('admin/partials/footer') ?>