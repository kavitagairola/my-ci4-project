<?php
namespace App\Controllers\AreaManager;

use App\Controllers\BaseController;
use App\Models\GroupModel;
use App\Models\ProductModel;
use App\Models\GroupMemberModel;

class Group extends BaseController
{
    protected $groupModel;
    protected $productModel;
    protected $memberModel;

    public function __construct()
    {
        $this->groupModel = new GroupModel();
        $this->productModel = new ProductModel();
        $this->memberModel = new GroupMemberModel();
    }

    // List Groups
    public function index()
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $areaManagerId = session()->get('areamanager_id');

        $groups = $this->groupModel
            ->select('product_groups.*, COUNT(DISTINCT group_members.id) as member_count')
            ->join('group_members', 'group_members.group_id = product_groups.id', 'left')
            ->where('product_groups.subadmin_id', $areaManagerId)
            ->groupBy('product_groups.id')
            ->orderBy('product_groups.id', 'DESC')
            ->findAll();

        $data = [
            'title' => 'My Groups',
            'current_page' => 'groups',
            'areamanager_name' => session()->get('areamanager_name'),
            'areamanager_email' => session()->get('areamanager_email'),
            'groups' => $groups
        ];

        return view('areamanager/group/list', $data);
    }

    // Create Group Form
    public function create()
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $areaManagerId = session()->get('areamanager_id');
        $products = $this->productModel->where('subadmin_id', $areaManagerId)->findAll();

        $data = [
            'title' => 'Add Group',
            'current_page' => 'groups',
            'areamanager_name' => session()->get('areamanager_name'),
            'areamanager_email' => session()->get('areamanager_email'),
            'products' => $products
        ];

        return view('areamanager/group/create', $data);
    }

    // Store New Group
    public function store()
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        // Validation rules
        $rules = [
            'group_name' => 'required|min_length[3]|max_length[255]',
            'product_id' => 'required|numeric',
            'months' => 'required|numeric|greater_than[0]',
            'monthly_amount' => 'required|numeric|greater_than[0]',
            'maturity_value' => 'required|numeric|greater_than[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $areaManagerId = session()->get('areamanager_id');
        $groupName = trim($this->request->getPost('group_name'));
        $months = (int) $this->request->getPost('months');

        // ✅ Auto-calculate dates
        $createdDate = new \DateTime(); // Today's date

        // Closing date = Created date + 60 days
        $closingDate = clone $createdDate;
        $closingDate->modify('+60 days');

        // Maturity date = Created date + duration months
        $maturityDate = clone $createdDate;
        $maturityDate->modify('+' . $months . ' months');

        $data = [
            'group_name' => $groupName,
            'group_description' => trim($this->request->getPost('group_description')),
            'product_id' => $this->request->getPost('product_id'),
            'months' => $months,
            'monthly_amount' => $this->request->getPost('monthly_amount'),
            'maturity_value' => $this->request->getPost('maturity_value'),
            'closing_date' => $closingDate->format('Y-m-d'),  // ✅ Auto-calculated
            'maturity_date' => $maturityDate->format('Y-m-d'), // ✅ Auto-calculated
            'subadmin_id' => $areaManagerId
        ];

        if ($this->groupModel->insert($data)) {
            return redirect()->to(base_url('areamanager/groups'))
                ->with('success', 'Group created successfully! Closing date: ' . $closingDate->format('d M Y'));
        } else {
            return redirect()->back()->withInput()
                ->with('errors', ['Failed to create group. Please try again.']);
        }
    }

    // View Group Members
    public function view($id)
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $group = $this->groupModel->find($id);

        if (!$group || $group['subadmin_id'] != session()->get('areamanager_id')) {
            return redirect()->to(base_url('areamanager/groups'))
                ->with('error', 'Group not found!');
        }

        $memberCount = $this->memberModel->where('group_id', $id)->countAllResults();
        $this->groupModel->update($id, ['filled_slots' => $memberCount]);

        $group = $this->groupModel->find($id);
        $members = $this->memberModel->getMembersByGroup($id);

        $data = [
            'title' => 'Group Members',
            'current_page' => 'groups',
            'areamanager_name' => session()->get('areamanager_name'),
            'areamanager_email' => session()->get('areamanager_email'),
            'group' => $group,
            'members' => $members
        ];

        return view('areamanager/group/view', $data);
    }

    // Add Member
    public function addMember($groupId)
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $group = $this->groupModel->find($groupId);

        if (!$group || $group['subadmin_id'] != session()->get('areamanager_id')) {
            return redirect()->back()->with('error', 'Group not found!');
        }

        // Check if slots are full
        $currentMembers = $this->memberModel->where('group_id', $groupId)->countAllResults();
        if ($currentMembers >= $group['total_slots']) {
            return redirect()->back()->with('error', 'Group is full! No more slots available.');
        }

        // Validation rules
        $rules = [
            'member_name' => 'required|min_length[3]|max_length[255]',
            'member_email' => 'required|valid_email',
            'member_phone' => 'required|min_length[10]|max_length[15]',
            'member_state' => 'required|min_length[2]|max_length[100]',
            'member_address' => 'required|min_length[10]|max_length[500]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Get sponsored_by value
        $sponsoredBy = $this->request->getPost('sponsored_by');
        if (empty($sponsoredBy)) {
            $sponsoredBy = null;
        }

        $addedBy = session()->get('areamanager_id');

        $data = [
            'group_id' => $groupId,
            'member_name' => trim($this->request->getPost('member_name')),
            'member_email' => trim($this->request->getPost('member_email')),
            'member_phone' => trim($this->request->getPost('member_phone')),
            'member_state' => trim($this->request->getPost('member_state')),
            'member_address' => trim($this->request->getPost('member_address')),
            'sponsored_by' => $sponsoredBy,
            'member_maturity_date' => $group['maturity_date'],
            'added_by' => $addedBy
        ];

        $db = \Config\Database::connect();

        // Start transaction
        $db->transStart();

        // Insert member
        $memberId = $this->memberModel->insert($data);

        if (!$memberId) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Failed to add member!');
        }

        // Update filled_slots count
        $db->table('product_groups')
            ->where('id', $groupId)
            ->set('filled_slots', 'filled_slots + 1', false)
            ->update();

        // ---------------------------------------------------------
        // ✅ NEW LOGIC: Fetch Sponsored Amount & Generate Schedule
        // ---------------------------------------------------------

        // 1. Fetch Sponsored Amount from Settings
        $settingsModel = new \App\Models\SettingsModel();
        $sponsoredAmount = (float) $settingsModel->get_value('sponsored_amount');

        // 2. Prepare Loop Variables
        $startDate = new \DateTime();
        $endDate = new \DateTime($group['maturity_date']);
        $monthlyAmount = (float) $group['monthly_amount'];

        $scheduleData = [];
        $currentDate = clone $startDate;
        $monthIndex = 0; // Counter to track the first month

        // 3. Loop through months
        while ($currentDate <= $endDate) {

            // Add sponsored amount ONLY to the first month (index 0)
            $currentExpected = ($monthIndex === 0) ? ($monthlyAmount + $sponsoredAmount) : $monthlyAmount;

            $scheduleData[] = [
                'member_id' => $memberId,
                'schedule_month' => $currentDate->format('Y-m-01'),
                'expected_amount' => $currentExpected, // Adjusted amount
                'paid_amount' => 0.00,
                'pending_amount' => $currentExpected, // Pending matches expected initially
                'status' => 'Pending',
                'is_winner' => 0,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $currentDate->modify('+1 month');
            $monthIndex++;
        }

        if (!empty($scheduleData)) {
            $db->table('payment_schedule')->insertBatch($scheduleData);
        }

        // Complete transaction
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Transaction failed!');
        }

        return redirect()->back()->with('success', 'Member added successfully!');
    }

    // Delete Member
    public function deleteMember($memberId)
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $member = $this->memberModel->find($memberId);

        if (!$member) {
            return redirect()->back()->with('error', 'Member not found!');
        }

        $groupId = $member['group_id'];

        if ($this->memberModel->delete($memberId)) {
            $newMemberCount = $this->memberModel->where('group_id', $groupId)->countAllResults();
            $this->groupModel->update($groupId, ['filled_slots' => $newMemberCount]);

            return redirect()->to(base_url('areamanager/groups/view/' . $groupId))
                ->with('success', 'Member deleted successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to delete member!');
        }
    }

    // Edit Group
    public function edit($id)
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $group = $this->groupModel->find($id);

        if (!$group || $group['subadmin_id'] != session()->get('areamanager_id')) {
            return redirect()->to(base_url('areamanager/groups'))
                ->with('error', 'Group not found!');
        }

        $areaManagerId = session()->get('areamanager_id');
        $products = $this->productModel->where('subadmin_id', $areaManagerId)->findAll();

        $data = [
            'title' => 'Edit Group',
            'current_page' => 'groups',
            'areamanager_name' => session()->get('areamanager_name'),
            'areamanager_email' => session()->get('areamanager_email'),
            'group' => $group,
            'products' => $products
        ];

        return view('areamanager/group/edit', $data);
    }

    // Update Group
    public function update($id)
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $group = $this->groupModel->find($id);

        if (!$group || $group['subadmin_id'] != session()->get('areamanager_id')) {
            return redirect()->to(base_url('areamanager/groups'))
                ->with('error', 'Group not found!');
        }

        $currentMembers = $this->memberModel->where('group_id', $id)->countAllResults();

        $rules = [
            'group_name' => 'required|min_length[3]|max_length[255]',
            'product_id' => 'required|numeric',
            'months' => 'required|numeric|greater_than[0]',
            'monthly_amount' => 'required|decimal|greater_than[0]',
            'maturity_value' => 'required|decimal|greater_than[0]',
            'total_slots' => "required|numeric|greater_than_equal_to[{$currentMembers}]",
            'group_description' => 'permit_empty|max_length[500]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $months = (int) $this->request->getPost('months');
        $closingDate = new \DateTime();
        $closingDate->modify("+{$months} months");
        $maturityDate = clone $closingDate;
        $maturityDate->modify("+10 years");

        $data = [
            'group_name' => $this->request->getPost('group_name'),
            'group_description' => $this->request->getPost('group_description'),
            'product_id' => $this->request->getPost('product_id'),
            'months' => $months,
            'monthly_amount' => $this->request->getPost('monthly_amount'),
            'maturity_value' => $this->request->getPost('maturity_value'),
            'closing_date' => $closingDate->format('Y-m-d'),
            'maturity_date' => $maturityDate->format('Y-m-d'),
            'total_slots' => $this->request->getPost('total_slots'),
            'filled_slots' => $currentMembers
        ];

        if ($this->groupModel->update($id, $data)) {
            return redirect()->to(base_url('areamanager/groups'))
                ->with('success', 'Group updated successfully!');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update group!');
        }
    }

    // Delete Group
    public function delete($id)
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $group = $this->groupModel->find($id);

        if (!$group || $group['subadmin_id'] != session()->get('areamanager_id')) {
            return redirect()->to(base_url('areamanager/groups'))
                ->with('error', 'Group not found!');
        }

        if ($this->groupModel->delete($id)) {
            return redirect()->to(base_url('areamanager/groups'))
                ->with('success', 'Group deleted successfully!');
        } else {
            return redirect()->to(base_url('areamanager/groups'))
                ->with('error', 'Failed to delete group!');
        }
    }

    // ✅ View Member Detail Page
    // View individual member details with sponsorship info
    public function memberDetail($memberId)
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $db = \Config\Database::connect();

        // Get member details with sponsor info
        $member = $db->query("
        SELECT 
            gm.*,
            pg.group_name,
            pg.monthly_amount,
            pg.maturity_value,
            pg.maturity_date as group_maturity_date,
            sponsor.member_name as sponsor_name,
            sponsor.member_email as sponsor_email,
            sponsor.member_phone as sponsor_phone
        FROM group_members gm
        INNER JOIN product_groups pg ON pg.id = gm.group_id
        LEFT JOIN group_members sponsor ON sponsor.id = gm.sponsored_by
        WHERE gm.id = ?
    ", [$memberId])->getFirstRow('array');

        if (!$member) {
            return redirect()->back()->with('error', 'Member not found!');
        }

        // Get members sponsored by this member (referrals)
        $sponsoredMembers = $db->query("
        SELECT 
            id,
            member_name,
            member_email,
            member_phone,
            member_state,
            created_at,
            member_maturity_date
        FROM group_members
        WHERE sponsored_by = ?
        ORDER BY created_at DESC
    ", [$memberId])->getResultArray();

        // Debug logs
        log_message('debug', '=== MEMBER DETAIL DEBUG ===');
        log_message('debug', 'Member ID: ' . $memberId);
        log_message('debug', 'Member Name: ' . $member['member_name']);
        log_message('debug', 'Sponsored By ID: ' . ($member['sponsored_by'] ?? 'NULL'));
        log_message('debug', 'Sponsor Name: ' . ($member['sponsor_name'] ?? 'No Sponsor'));
        log_message('debug', 'Sponsored Members Count: ' . count($sponsoredMembers));
        log_message('debug', 'Sponsored Members Data: ' . print_r($sponsoredMembers, true));

        // Get group details
        $group = $db->table('product_groups')
            ->where('id', $member['group_id'])
            ->get()
            ->getFirstRow('array');

        // Get payment schedule
        $schedule = $db->table('payment_schedule')
            ->where('member_id', $memberId)
            ->orderBy('schedule_month', 'ASC')
            ->get()
            ->getResultArray();

        // Calculate payment summary
        $totalExpected = 0;
        $totalPaid = 0;
        $totalPending = 0;
        $paidCount = 0;

        foreach ($schedule as $item) {
            $totalExpected += $item['expected_amount'];
            $totalPaid += $item['paid_amount'];
            $totalPending += $item['pending_amount'];
            if ($item['status'] == 'Paid')
                $paidCount++;
        }

        $data = [
            'title' => 'Member Details - ' . $member['member_name'],
            'current_page' => 'groups',
            'areamanager_name' => session()->get('areamanager_name'),
            'areamanager_email' => session()->get('areamanager_email'),
            'member' => $member,
            'group' => $group,
            'sponsoredMembers' => $sponsoredMembers,
            'schedule' => $schedule,
            'totalExpected' => $totalExpected,
            'totalPaid' => $totalPaid,
            'totalPending' => $totalPending,
            'paidCount' => $paidCount
        ];

        return view('areamanager/group/member_detail', $data);
    }
 public function addPayment($memberId)
{
    if (!session()->get('areamanager_logged_in')) {
        return redirect()->to(base_url('/'));
    }
    
    $member = $this->memberModel->find($memberId);
    if (!$member) {
        return redirect()->back()->with('error', 'Member not found!');
    }
    
    $group = $this->groupModel->find($member['group_id']);
    if (!$group) {
        return redirect()->back()->with('error', 'Group not found!');
    }
    
    $db = \Config\Database::connect();
    
    // Get schedule details
    $scheduleId = $this->request->getPost('schedule_id');
    $schedule = $db->table('payment_schedule')
        ->where('id', $scheduleId)
        ->where('member_id', $memberId)
        ->get()
        ->getFirstRow('array');
    
    if (!$schedule) {
        return redirect()->back()->with('error', 'Schedule not found!');
    }
    
    $paymentAmount = (float)$this->request->getPost('payment_amount');
    $pendingAmount = $schedule['pending_amount'];
    
    // Validation: Check Pending Amount
    if ($paymentAmount > $pendingAmount) {
        return redirect()->back()
            ->withInput()
            ->with('error', "Payment amount exceeds pending amount.");
    }
    
    // Validate fields
    $rules = [
        'payment_amount' => 'required|decimal|greater_than[0]',
        'payment_date' => 'required|valid_date',
        'payment_method' => 'required',
        'remarks' => 'permit_empty|max_length[500]'
    ];
    
    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }
    
    $paymentDate = $this->request->getPost('payment_date');
    
    // Insert Payment Record
    $paymentData = [
        'member_id' => $memberId,
        'schedule_id' => $scheduleId,
        'payment_amount' => $paymentAmount,
        'payment_date' => $paymentDate,
        'payment_method' => $this->request->getPost('payment_method'),
        'remarks' => $this->request->getPost('remarks'),
        'added_by' => session()->get('areamanager_id'),
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    // Start Transaction to ensure Wallet and Schedule update together
    $db->transStart();

    if ($db->table('member_payments')->insert($paymentData)) {
        
        // Calculate New Status
        $newPaidAmount = $schedule['paid_amount'] + $paymentAmount;
        $newPendingAmount = $schedule['pending_amount'] - $paymentAmount;
        
        $status = 'Pending';
        if ($newPendingAmount <= 0) {
            $status = 'Paid';
        } elseif ($newPaidAmount > 0) {
            $status = 'Partial';
        }
        
        // Update Schedule Table
        $db->table('payment_schedule')
            ->where('id', $scheduleId)
            ->update([
                'paid_amount' => $newPaidAmount,
                'pending_amount' => $newPendingAmount,
                'status' => $status,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

        // ------------------------------------------------------------------
        // ✅ NEW LOGIC: Credit Sponsor Wallet (Only if fully PAID)
        // ------------------------------------------------------------------
        // We check if the status BECAME 'Paid' just now
        if ($status === 'Paid' && $schedule['status'] != 'Paid') {
            
            $groupMonthly = (float)$group['monthly_amount'];
            $scheduleExpected = (float)$schedule['expected_amount'];

            // If Expected Amount is GREATER than standard monthly amount, 
            // it means this month includes the "Sponsored Amount"
            if ($scheduleExpected > $groupMonthly) {
                
                // Calculate Commission (e.g., 1200 - 1000 = 200)
                $commission = $scheduleExpected - $groupMonthly;

                // Check if the member has a valid Sponsor
                if (!empty($member['sponsored_by'])) {
                    $sponsorId = $member['sponsored_by'];

                    // 1. Add money to Sponsor's Wallet
                    $db->table('group_members')
                       ->where('id', $sponsorId)
                       ->set('wallet_balance', "wallet_balance + $commission", false)
                       ->update();

                    // 2. Record the transaction history
                    $db->table('wallet_transactions')->insert([
                        'member_id' => $sponsorId,          // Sponsor gets money
                        'source_member_id' => $memberId,    // From this member
                        'amount' => $commission,
                        'type' => 'Credit',
                        'description' => 'Sponsorship Commission from ' . $member['member_name'],
                        'created_at' => date('Y-m-d H:i:s')
                    ]);
                }
            }
        }
        // ------------------------------------------------------------------

        $db->transComplete(); // End Transaction

        if ($db->transStatus() === FALSE) {
            return redirect()->back()->withInput()->with('error', 'Database Error occurred.');
        }
        
        return redirect()->to(base_url('areamanager/groups/member/' . $memberId))
            ->with('success', 'Payment added successfully!');
            
    } else {
        return redirect()->back()->withInput()->with('error', 'Failed to add payment!');
    }
}

    // ✅ Check and extend maturity if needed
    private function checkAndExtendMaturity($memberId)
    {
        $db = \Config\Database::connect();

        $member = $this->memberModel->find($memberId);
        $group = $this->groupModel->find($member['group_id']);

        // Get last schedule month
        $lastSchedule = $db->table('payment_schedule')
            ->where('member_id', $memberId)
            ->orderBy('schedule_month', 'DESC')
            ->get()
            ->getFirstRow('array');

        if (!$lastSchedule) {
            return;
        }

        $currentDate = new \DateTime();
        $lastScheduleDate = new \DateTime($lastSchedule['schedule_month']);

        // Check if last schedule month has passed and still has pending amount
        if ($currentDate > $lastScheduleDate && $lastSchedule['status'] != 'Paid') {
            // Add new month at the end
            $newMonth = clone $lastScheduleDate;
            $newMonth->modify('+1 month');

            $scheduleData = [
                'member_id' => $memberId,
                'schedule_month' => $newMonth->format('Y-m-01'),
                'expected_amount' => $lastSchedule['pending_amount'],
                'paid_amount' => 0.00,
                'pending_amount' => $lastSchedule['pending_amount'],
                'status' => 'Pending'
            ];

            $db->table('payment_schedule')->insert($scheduleData);

            // Update member maturity date
            $this->memberModel->update($memberId, [
                'member_maturity_date' => $newMonth->format('Y-m-d')
            ]);
        }
    }
    // Generate Payment Schedule
    public function generateSchedule($memberId)
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $member = $this->memberModel->find($memberId);

        if (!$member) {
            return redirect()->back()->with('error', 'Member not found!');
        }

        $group = $this->groupModel->find($member['group_id']);

        if (!$group || $group['subadmin_id'] != session()->get('areamanager_id')) {
            return redirect()->back()->with('error', 'Unauthorized access!');
        }

        $db = \Config\Database::connect();

        // Check if schedule already exists
        $existingSchedule = $db->table('payment_schedule')
            ->where('member_id', $memberId)
            ->countAllResults();

        if ($existingSchedule == 0) {
            // Generate schedule from joining date to maturity date
            $startDate = new \DateTime($member['created_at']);
            $endDate = new \DateTime($member['member_maturity_date']);
            $monthlyAmount = $group['monthly_amount'];

            $scheduleData = [];
            $currentDate = clone $startDate;

            while ($currentDate <= $endDate) {
                $scheduleData[] = [
                    'member_id' => $memberId,
                    'schedule_month' => $currentDate->format('Y-m-01'), // First day of month
                    'expected_amount' => $monthlyAmount,
                    'paid_amount' => 0.00,
                    'pending_amount' => $monthlyAmount,
                    'status' => 'Pending'
                ];

                $currentDate->modify('+1 month');
            }

            if (!empty($scheduleData)) {
                $db->table('payment_schedule')->insertBatch($scheduleData);
            }
        }

        return redirect()->to(base_url('areamanager/groups/member/' . $memberId . '/schedule'))
            ->with('success', 'Payment schedule generated successfully!');
    }

    // View Payment Schedule
    public function viewSchedule($memberId)
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $member = $this->memberModel->find($memberId);

        if (!$member) {
            return redirect()->back()->with('error', 'Member not found!');
        }

        $group = $this->groupModel->find($member['group_id']);

        if (!$group || $group['subadmin_id'] != session()->get('areamanager_id')) {
            return redirect()->back()->with('error', 'Unauthorized access!');
        }

        $db = \Config\Database::connect();

        // Check if schedule exists, if not generate
        $scheduleCount = $db->table('payment_schedule')
            ->where('member_id', $memberId)
            ->countAllResults();

        if ($scheduleCount == 0) {
            // Auto-generate schedule
            $this->generateScheduleData($memberId, $member, $group);
        }

        // Get schedule with payment details
        $schedule = $db->table('payment_schedule')
            ->where('member_id', $memberId)
            ->orderBy('schedule_month', 'ASC')
            ->get()
            ->getResultArray();

        $data = [
            'title' => 'Payment Schedule',
            'current_page' => 'groups',
            'areamanager_name' => session()->get('areamanager_name'),
            'areamanager_email' => session()->get('areamanager_email'),
            'member' => $member,
            'group' => $group,
            'schedule' => $schedule
        ];

        return view('areamanager/group/payment_schedule', $data);
    }

    // Helper: Generate schedule data
    private function generateScheduleData($memberId, $member, $group)
    {
        $db = \Config\Database::connect();

        $startDate = new \DateTime($member['created_at']);
        $endDate = new \DateTime($member['member_maturity_date']);
        $monthlyAmount = $group['monthly_amount'];

        $scheduleData = [];
        $currentDate = clone $startDate;

        while ($currentDate <= $endDate) {
            $scheduleData[] = [
                'member_id' => $memberId,
                'schedule_month' => $currentDate->format('Y-m-01'),
                'expected_amount' => $monthlyAmount,
                'paid_amount' => 0.00,
                'pending_amount' => $monthlyAmount,
                'status' => 'Pending'
            ];

            $currentDate->modify('+1 month');
        }

        if (!empty($scheduleData)) {
            $db->table('payment_schedule')->insertBatch($scheduleData);
        }
    }

    // Update schedule after payment
// ✅ Update schedule after payment (Smart Logic)
    private function updatePaymentSchedule($memberId, $paymentAmount, $paymentDate)
    {
        $db = \Config\Database::connect();

        // Get first pending/partial schedule in order
        $pendingSchedule = $db->table('payment_schedule')
            ->where('member_id', $memberId)
            ->where('status !=', 'Paid')
            ->orderBy('schedule_month', 'ASC')
            ->get()
            ->getFirstRow('array');

        if (!$pendingSchedule) {
            return; // No pending months
        }

        $remainingPayment = $paymentAmount;
        $scheduleId = $pendingSchedule['id'];
        $currentPending = $pendingSchedule['pending_amount'];
        $currentPaid = $pendingSchedule['paid_amount'];

        // ✅ Update this month's schedule
        if ($remainingPayment >= $currentPending) {
            // Full payment for this month
            $db->table('payment_schedule')
                ->where('id', $scheduleId)
                ->update([
                    'paid_amount' => $pendingSchedule['expected_amount'],
                    'pending_amount' => 0.00,
                    'status' => 'Paid',
                    'payment_date' => $paymentDate,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

            $remainingPayment -= $currentPending;

            // If extra amount, apply to next month
            if ($remainingPayment > 0) {
                $this->updatePaymentSchedule($memberId, $remainingPayment, $paymentDate);
            }
        } else {
            // Partial payment
            $newPaidAmount = $currentPaid + $remainingPayment;
            $newPendingAmount = $currentPending - $remainingPayment;

            $db->table('payment_schedule')
                ->where('id', $scheduleId)
                ->update([
                    'paid_amount' => $newPaidAmount,
                    'pending_amount' => $newPendingAmount,
                    'status' => 'Partial',
                    'payment_date' => $paymentDate,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
        }
    }
}