<?= view('admin/partials/header', ['title' => 'Select Monthly Winner']) ?>
<?= view('admin/partials/sidebar', ['current_page' => 'select-winner']) ?>

<div class="main-content">
    <div class="top-navbar">
        <h5><i class="fas fa-trophy"></i> Select Monthly Winner</h5>
        <div class="d-flex align-items-center">
            <div class="me-3 text-end"><strong><?= esc($admin_name) ?></strong></div>
            <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-sign-out-alt"></i></a>
        </div>
    </div>
    
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="content-card">
        <h5 class="mb-4 text-primary"><i class="fas fa-crown"></i> Winner Selection Process</h5>
        
        <div class="mb-4">
            <label class="form-label fw-bold">Step 1: Select Sub-Admin</label>
            <select id="subAdminSelect" class="form-select form-select-lg shadow-sm">
                <option value="">-- Choose a sub-admin --</option>
                <?php foreach($subAdmins as $subAdmin): ?>
                    <option value="<?= $subAdmin['id'] ?>"><?= esc($subAdmin['name']) ?> (<?= esc($subAdmin['email']) ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div id="groupSection" style="display:none;" class="mb-4">
            <label class="form-label fw-bold">Step 2: Select Group</label>
            <select id="groupSelect" class="form-select form-select-lg shadow-sm">
                <option value="">-- First select a sub-admin --</option>
            </select>
        </div>
        
        <div id="monthSection" style="display:none;" class="mb-4">
            <label class="form-label fw-bold">Step 3: Select Month for Winner</label>
            <select id="monthSelect" class="form-select form-select-lg shadow-sm">
                <option value="">-- First select a group --</option>
            </select>
        </div>
        
        <div id="loading" style="display:none;" class="text-center my-4">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2 text-muted">Loading data...</p>
        </div>
        
        <div id="membersSection" style="display:none;">
            <hr>
            <h5 class="mb-3 text-info">
                <i class="fas fa-users"></i> Step 4: Select Winner from Eligible Members
            </h5>
            <p class="text-muted small">Click on a member card to select them as the winner.</p>
            
            <div class="row" id="membersGrid">
                </div>
            
            <div id="noMembersMsg" class="alert alert-warning mt-3" style="display:none;">
                <i class="fas fa-exclamation-triangle"></i> No eligible members found for this month (or all are already winners).
            </div>
            
            <div id="submitArea" class="mt-5 text-center p-4 bg-light rounded border" style="display:none;">
                <h5 class="mb-3">Selected Winner: <span id="selectedMemberNameDisplay" class="text-primary fw-bold"></span></h5>
                <button type="button" class="btn btn-success btn-lg px-5 shadow" onclick="openConfirmModal()">
                    <i class="fas fa-check-circle"></i> Submit Winner Declaration
                </button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark border-0">
                <h5 class="modal-title fw-bold"><i class="fas fa-crown"></i> Confirm Winner Declaration</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <i class="fas fa-trophy fa-5x text-warning drop-shadow"></i>
                </div>
                <h4 class="fw-bold mb-3">Are you sure?</h4>
                <p class="lead mb-4">
                    You are about to declare <br>
                    <strong class="text-primary fs-4"><span id="popupMemberName"></span></strong> <br>
                    as the winner for <strong><span id="popupMonth"></span></strong>.
                </p>
                <div class="alert alert-info text-start small border-info">
                    <i class="fas fa-info-circle fa-lg me-2"></i>
                    <strong>Automated Action:</strong> All future payments for this member will be automatically marked as <u>PAID (Waived)</u>. This action cannot be undone easily.
                </div>
            </div>
            <div class="modal-footer justify-content-center border-0 pb-4">
                <button type="button" class="btn btn-secondary px-4 me-2" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success px-5 fw-bold" onclick="submitWinnerForm()">Yes, Declare Winner</button>
            </div>
        </div>
    </div>
</div>

<form id="winnerForm" action="<?= base_url('admin/group/process-winner-selection') ?>" method="POST">
    <?= csrf_field() ?>
    <input type="hidden" name="group_id" id="formGroupId">
    <input type="hidden" name="month" id="formMonth">
    <input type="hidden" name="member_id" id="formMemberId">
</form>

<script>
    // --- Variables ---
    const subAdminSelect = document.getElementById('subAdminSelect');
    const groupSelect = document.getElementById('groupSelect');
    const monthSelect = document.getElementById('monthSelect');
    const membersGrid = document.getElementById('membersGrid');
    const submitArea = document.getElementById('submitArea');
    const loading = document.getElementById('loading');
    
    let selectedMemberId = null;
    let selectedMemberName = '';

    // --- Step 1: Sub-Admin Change ---
    subAdminSelect.addEventListener('change', function() {
        const id = this.value;
        resetStep(2); // Clear subsequent steps
        
        if(!id) return;
        
        loading.style.display = 'block';
        fetch('<?= base_url('admin/group/get-groups-by-subadmin/') ?>' + id)
            .then(res => res.json())
            .then(data => {
                loading.style.display = 'none';
                document.getElementById('groupSection').style.display = 'block';
                groupSelect.innerHTML = '<option value="">-- Select Group --</option>';
                
                if(data.groups && data.groups.length > 0){
                    data.groups.forEach(g => {
                        groupSelect.innerHTML += `<option value="${g.id}">${g.label}</option>`;
                    });
                } else {
                    groupSelect.innerHTML = '<option value="">No groups found</option>';
                }
            })
            .catch(err => { loading.style.display = 'none'; console.error(err); });
    });

    // --- Step 2: Group Change ---
    groupSelect.addEventListener('change', function() {
        const id = this.value;
        resetStep(3); // Clear subsequent steps
        
        if(!id) return;
        
        loading.style.display = 'block';
        fetch('<?= base_url('admin/group/get-available-months/') ?>' + id)
            .then(res => res.json())
            .then(data => {
                loading.style.display = 'none';
                document.getElementById('monthSection').style.display = 'block';
                monthSelect.innerHTML = '<option value="">-- Select Month --</option>';
                
                if(data.months && data.months.length > 0){
                    data.months.forEach(m => {
                        monthSelect.innerHTML += `<option value="${m.value}">${m.label}</option>`;
                    });
                } else {
                    monthSelect.innerHTML = '<option value="">No eligible months</option>';
                }
            })
            .catch(err => { loading.style.display = 'none'; console.error(err); });
    });

    // --- Step 3: Month Change ---
    monthSelect.addEventListener('change', function() {
        const month = this.value;
        const groupId = groupSelect.value;
        
        document.getElementById('membersSection').style.display = 'none';
        membersGrid.innerHTML = '';
        submitArea.style.display = 'none';
        selectedMemberId = null;
        
        if(!month) return;
        
        loading.style.display = 'block';
        fetch(`<?= base_url('admin/group/get-eligible-members/') ?>${groupId}/${month}`)
            .then(res => res.json())
            .then(data => {
                loading.style.display = 'none';
                document.getElementById('membersSection').style.display = 'block';
                
                if(!data.members || data.members.length === 0) {
                    document.getElementById('noMembersMsg').style.display = 'block';
                } else {
                    document.getElementById('noMembersMsg').style.display = 'none';
                    data.members.forEach(m => {
                        // Badge logic
                        let badgeClass = m.status === 'Paid' ? 'bg-success' : (m.status === 'Partial' ? 'bg-warning' : 'bg-secondary');
                        let statusText = m.status;

                        let cardHtml = `
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="card h-100 shadow-sm member-card border-0" id="card-${m.id}" onclick="selectMember(${m.id}, '${m.member_name}')">
                                <div class="card-body position-relative">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="card-title fw-bold mb-0 text-dark">${m.member_name}</h6>
                                        <span class="badge ${badgeClass}">${statusText}</span>
                                    </div>
                                    <p class="card-text small text-muted mb-1"><i class="fas fa-phone me-1"></i> ${m.member_phone}</p>
                                    <p class="card-text small text-muted mb-0"><i class="fas fa-map-marker-alt me-1"></i> ${m.member_address || 'N/A'}</p>
                                    
                                    <div class="selection-indicator position-absolute top-0 start-0 w-100 h-100 border border-3 border-primary rounded" style="display:none; background-color: rgba(13, 110, 253, 0.05); pointer-events: none;">
                                        <span class="position-absolute top-0 end-0 badge bg-primary m-2"><i class="fas fa-check"></i> Selected</span>
                                    </div>
                                </div>
                            </div>
                        </div>`;
                        membersGrid.innerHTML += cardHtml;
                    });
                }
            })
            .catch(err => { loading.style.display = 'none'; console.error(err); });
    });

    // --- Helper Functions ---
    function resetStep(step) {
        if(step <= 2) {
            document.getElementById('groupSection').style.display = 'none';
            groupSelect.innerHTML = '';
        }
        if(step <= 3) {
            document.getElementById('monthSection').style.display = 'none';
            monthSelect.innerHTML = '';
        }
        document.getElementById('membersSection').style.display = 'none';
        membersGrid.innerHTML = '';
        submitArea.style.display = 'none';
        selectedMemberId = null;
    }

    // --- Step 4: Member Selection Logic ---
    function selectMember(id, name) {
        // 1. Remove active style from all cards
        document.querySelectorAll('.member-card').forEach(el => {
            el.querySelector('.selection-indicator').style.display = 'none';
        });

        // 2. Set new selection
        selectedMemberId = id;
        selectedMemberName = name;
        
        // 3. Highlight selected card
        const selectedCard = document.getElementById(`card-${id}`);
        if(selectedCard) {
            selectedCard.querySelector('.selection-indicator').style.display = 'block';
        }

        // 4. Show Submit Button with Name
        submitArea.style.display = 'block';
        document.getElementById('selectedMemberNameDisplay').innerText = name;
        
        // Smooth scroll to submit button
        submitArea.scrollIntoView({behavior: "smooth", block: "nearest"});
    }

    // --- Step 5: Modal & Submit ---
    function openConfirmModal() {
        if(!selectedMemberId) {
            alert('Please select a member first.');
            return;
        }
        
        // Fill modal details
        document.getElementById('popupMemberName').innerText = selectedMemberName;
        document.getElementById('popupMonth').innerText = monthSelect.options[monthSelect.selectedIndex].text;
        
        // Show modal
        var myModal = new bootstrap.Modal(document.getElementById('confirmModal'));
        myModal.show();
    }

    function submitWinnerForm() {
        // Fill hidden inputs
        document.getElementById('formGroupId').value = groupSelect.value;
        document.getElementById('formMonth').value = monthSelect.value;
        document.getElementById('formMemberId').value = selectedMemberId;
        
        // Submit form
        document.getElementById('winnerForm').submit();
    }
</script>

<style>
    .member-card {
        cursor: pointer;
        transition: transform 0.2s, box-shadow 0.2s;
        background-color: #fff;
    }
    .member-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
</style>

<?= view('admin/partials/footer') ?>