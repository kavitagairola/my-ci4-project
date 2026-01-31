<?= view('admin/partials/header') ?>
<?= view('admin/partials/sidebar', ['current_page' => 'reports']) ?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5><i class="fas fa-table"></i> <?= $title ?></h5>
        <a href="<?= base_url('admin/reports') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="content-card mb-4">
        <form method="get">
            <div class="row g-3 align-items-end">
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
                
                <?php if(in_array($report_type, ['winners', 'defaulters'])): ?>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Month</label>
                        <input type="month" name="month" class="form-control" value="<?= $filters['month'] ?? '' ?>">
                    </div>
                <?php else: ?>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">From</label>
                        <input type="date" name="date_from" class="form-control" value="<?= $filters['date_from'] ?? '' ?>">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-bold">To</label>
                        <input type="date" name="date_to" class="form-control" value="<?= $filters['date_to'] ?? '' ?>">
                    </div>
                <?php endif; ?>

                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary flex-grow-1" title="Filter"><i class="fas fa-filter"></i></button>
                    <button type="submit" name="export" value="csv" class="btn btn-success flex-grow-1" title="Export"><i class="fas fa-file-csv"></i></button>
                </div>
            </div>
        </form>
    </div>

    <div class="content-card">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <?php foreach($columns as $col): ?>
                            <th><?= esc($col) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($rows)): ?>
                        <tr><td colspan="<?= count($columns) ?>" class="text-center py-4 text-muted">No records found.</td></tr>
                    <?php else: ?>
                        <?php foreach($rows as $row): ?>
                            <tr>
                                <?php foreach($row as $cell): ?>
                                    <td><?= $cell // HTML allowed ?></td>
                                <?php endforeach; ?>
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
        const selectedGroup = "<?= $filters['group_id'] ?? '' ?>";

        function loadGroups(saId) {
            groupSelect.innerHTML = '<option value="">Loading...</option>';
            groupSelect.disabled = true;
            if(!saId) { groupSelect.innerHTML = '<option value="">-- All --</option>'; groupSelect.disabled = false; return; }

            fetch('<?= base_url('admin/group/get-groups-by-subadmin/') ?>' + saId)
                .then(res => res.json())
                .then(data => {
                    groupSelect.innerHTML = '<option value="">-- All --</option>';
                    if(data.groups) {
                        data.groups.forEach(g => {
                            const isSel = (g.id == selectedGroup) ? 'selected' : '';
                            groupSelect.innerHTML += `<option value="${g.id}" ${isSel}>${g.label}</option>`;
                        });
                    }
                    groupSelect.disabled = false;
                });
        }

        if(subAdminSelect) {
            subAdminSelect.addEventListener('change', function() { loadGroups(this.value); });
            if(subAdminSelect.value) { loadGroups(subAdminSelect.value); }
        }
    });
</script>

<?= view('admin/partials/footer') ?>