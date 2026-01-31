<?= view('admin/partials/header', ['title' => 'Winners Report']) ?>
<?= view('admin/partials/sidebar', ['current_page' => 'winners-list']) ?>

<div class="main-content">
    <div class="top-navbar">
        <h5><i class="fas fa-list-ol"></i> Winners List</h5>
        <div class="d-flex align-items-center">
            <div class="me-3 text-end"><strong><?= esc($admin_name) ?></strong></div>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
    
    <div class="content-card mb-4">
        <form method="get" action="<?= base_url('admin/group/winners') ?>">
            <div class="row align-items-end">
                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Sub Admin</label>
                    <select id="subAdminSelect" name="subadmin_id" class="form-select">
                        <option value="">-- Select Sub Admin --</option>
                        <?php foreach($subAdmins as $sa): ?>
                            <option value="<?= $sa['id'] ?>" <?= ($filters['subadmin_id'] == $sa['id']) ? 'selected' : '' ?>>
                                <?= esc($sa['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Group</label>
                    <select id="groupSelect" name="group_id" class="form-select" disabled>
                        <option value="">-- Select Sub Admin First --</option>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label fw-bold">Month</label>
                    <select id="monthSelect" name="month" class="form-select" disabled>
                        <option value="">-- Select Group First --</option>
                    </select>
                </div>

                <div class="col-md-3 mb-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter"></i> Filter</button>
                    <a href="<?= base_url('admin/group/winners') ?>" class="btn btn-secondary" title="Reset"><i class="fas fa-undo"></i></a>
                </div>
            </div>
        </form>
    </div>
    
    <div class="content-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0 text-primary"><i class="fas fa-trophy"></i> Winners Found: <?= count($winners) ?></h5>
            
            <a href="<?= base_url('admin/group/export-winners') . '?' . http_build_query($filters) ?>" target="_blank" class="btn btn-success">
                <i class="fas fa-file-excel"></i> Export to Excel
            </a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Winner Name</th>
                        <th>Phone</th>
                        <th>Group Name</th>
                        <th>Sub Admin</th>
                        <th>Winning Month</th>
                        <th>Declared Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($winners)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-search fa-3x mb-3 opacity-25"></i>
                                <p class="mb-0">No winners found matching filters</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach($winners as $idx => $win): ?>
                            <tr>
                                <td><?= $idx + 1 ?></td>
                                <td class="fw-bold text-success"><?= esc($win['member_name']) ?></td>
                                <td><?= esc($win['member_phone']) ?></td>
                                <td><?= esc($win['group_name']) ?></td>
                                <td>
                                    <span class="badge bg-info text-dark"><?= esc($win['subadmin_name']) ?></span>
                                </td>
                                <td><?= date('F Y', strtotime($win['schedule_month'])) ?></td>
                                <td><?= date('d M Y', strtotime($win['winner_selected_date'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const subAdminSelect = document.getElementById('subAdminSelect');
        const groupSelect = document.getElementById('groupSelect');
        const monthSelect = document.getElementById('monthSelect');

        // Pre-selected values from PHP (for page reload)
        const selectedSubAdmin = "<?= $filters['subadmin_id'] ?>";
        const selectedGroup = "<?= $filters['group_id'] ?>";
        const selectedMonth = "<?= $filters['month'] ?>";

        // --- Event Listeners ---

        // 1. Sub Admin Change
        subAdminSelect.addEventListener('change', function() {
            const subAdminId = this.value;
            loadGroups(subAdminId, null);
        });

        // 2. Group Change
        groupSelect.addEventListener('change', function() {
            const groupId = this.value;
            loadMonths(groupId, null);
        });

        // --- Functions ---

        function loadGroups(subAdminId, preSelectedId) {
            groupSelect.innerHTML = '<option value="">Loading...</option>';
            groupSelect.disabled = true;
            monthSelect.innerHTML = '<option value="">-- Select Group First --</option>';
            monthSelect.disabled = true;

            if (!subAdminId) {
                groupSelect.innerHTML = '<option value="">-- Select Sub Admin First --</option>';
                return;
            }

            fetch('<?= base_url('admin/group/get-groups-by-subadmin/') ?>' + subAdminId)
                .then(res => res.json())
                .then(data => {
                    if (data.groups && data.groups.length > 0) {
                        groupSelect.innerHTML = '<option value="">-- Select Group --</option>';
                        data.groups.forEach(g => {
                            const isSelected = (preSelectedId && preSelectedId == g.id) ? 'selected' : '';
                            groupSelect.innerHTML += `<option value="${g.id}" ${isSelected}>${g.label}</option>`;
                        });
                        groupSelect.disabled = false;
                        
                        // If we pre-selected a group, trigger loading months
                        if(preSelectedId) {
                            loadMonths(preSelectedId, selectedMonth);
                        }
                    } else {
                        groupSelect.innerHTML = '<option value="">No groups found</option>';
                    }
                })
                .catch(err => console.error(err));
        }

        function loadMonths(groupId, preSelectedMonth) {
            monthSelect.innerHTML = '<option value="">Loading...</option>';
            monthSelect.disabled = true;

            if (!groupId) {
                monthSelect.innerHTML = '<option value="">-- Select Group First --</option>';
                return;
            }

            fetch('<?= base_url('admin/group/get-winner-months-by-group/') ?>' + groupId)
                .then(res => res.json())
                .then(data => {
                    if (data.months && data.months.length > 0) {
                        monthSelect.innerHTML = '<option value="">-- Select Month --</option>';
                        data.months.forEach(m => {
                            const isSelected = (preSelectedMonth && preSelectedMonth == m.value) ? 'selected' : '';
                            monthSelect.innerHTML += `<option value="${m.value}" ${isSelected}>${m.label}</option>`;
                        });
                        monthSelect.disabled = false;
                    } else {
                        monthSelect.innerHTML = '<option value="">No winners yet</option>';
                    }
                })
                .catch(err => console.error(err));
        }

        // --- Initialization on Load ---
        if (selectedSubAdmin) {
            loadGroups(selectedSubAdmin, selectedGroup);
        }
    });
</script>

<?= view('admin/partials/footer') ?>