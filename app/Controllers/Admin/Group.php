<?php
namespace App\Controllers\Admin;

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
    
    // --- 1. LIST GROUPS ---
    public function index()
    {
        if (!session()->get('admin_logged_in')) return redirect()->to(base_url('admin/login'));
        
        $data = [
            'title' => 'All Groups',
            'admin_name' => session()->get('admin_name'),
            'groups' => $this->groupModel->getGroupsWithProduct()
        ];
        
        return view('admin/group/list', $data);
    }

    // --- 2. VIEW GROUP MEMBERS (Fixed Error) ---
    public function view($id)
    {
        if (!session()->get('admin_logged_in')) return redirect()->to(base_url('admin/login'));
        
        $group = $this->groupModel->find($id);
        if (!$group) {
            return redirect()->to(base_url('admin/groups'))->with('error', 'Group not found!');
        }
        
        $db = \Config\Database::connect();
        
        // यह क्वेरी total_months की एरर को ठीक करती है
        $members = $db->query("
            SELECT 
                gm.*,
                (SELECT COUNT(*) FROM payment_schedule WHERE member_id = gm.id) as total_months,
                (SELECT COUNT(*) FROM payment_schedule WHERE member_id = gm.id AND status = 'Paid') as paid_months,
                (SELECT SUM(paid_amount) FROM payment_schedule WHERE member_id = gm.id) as total_paid,
                (SELECT SUM(pending_amount) FROM payment_schedule WHERE member_id = gm.id) as total_pending,
                (SELECT schedule_month FROM payment_schedule WHERE member_id = gm.id AND is_winner = 1 LIMIT 1) as winner_month
            FROM group_members gm
            WHERE gm.group_id = ?
            ORDER BY gm.id DESC
        ", [$id])->getResultArray();
        
        $data = [
            'title' => 'Group Members',
            'admin_name' => session()->get('admin_name'),
            'group' => $group,
            'members' => $members
        ];
        
        return view('admin/group/view_members', $data);
    }

    // --- 3. MEMBER DETAILS ---
    public function memberDetail($memberId)
    {
        if (!session()->get('admin_logged_in')) return redirect()->to(base_url('admin/login'));
        
        $db = \Config\Database::connect();
        $member = $db->query("
            SELECT gm.*, pg.group_name 
            FROM group_members gm 
            JOIN product_groups pg ON gm.group_id = pg.id 
            WHERE gm.id = ?
        ", [$memberId])->getRowArray();
        
        if (!$member) return redirect()->back()->with('error', 'Member not found!');
        
        $group = $this->groupModel->find($member['group_id']);
        
        return view('admin/group/member_detail', [
            'title' => 'Member Details',
            'admin_name' => session()->get('admin_name'),
            'member' => $member,
            'group' => $group
        ]);
    }

    // --- 4. SHOW WINNER PAGE ---
    public function selectWinner()
    {
        if (!session()->get('admin_logged_in')) return redirect()->to(base_url('admin/login'));
        
        $db = \Config\Database::connect();
        $subAdmins = $db->table('sub_admins')->select('id, name, email')->orderBy('name', 'ASC')->get()->getResultArray();
        
        return view('admin/group/select_winner', [
            'title' => 'Select Monthly Winner',
            'current_page' => 'select-winner',
            'admin_name' => session()->get('admin_name'),
            'subAdmins' => $subAdmins
        ]);
    }
    
    // --- 5. AJAX FUNCTIONS ---
  

    // Existing: Get Groups by SubAdmin
  public function getGroupsBySubAdmin($subAdminId)
    {
        // 1. Check Login
        if (!session()->get('admin_logged_in')) {
            return $this->response->setJSON(['groups' => []]);
        }

        // 2. Fetch Data
        $db = \Config\Database::connect();
        
        // Ensure 'subadmin_id' column exists in your 'product_groups' table
        $groups = $db->table('product_groups')
                     ->select('id, group_name, created_at')
                     ->where('subadmin_id', $subAdminId)
                     ->orderBy('group_name', 'ASC')
                     ->get()
                     ->getResultArray();
        
        // 3. Format Response
        $formatted = [];
        foreach ($groups as $g) {
            $formatted[] = [
                'id' => $g['id'], 
                'label' => $g['group_name']
            ];
        }
        
        return $this->response->setJSON(['groups' => $formatted]);
    }

    // ✅ NEW: Get Months where a winner exists for a specific Group
    public function getWinnerMonthsByGroup($groupId)
    {
        if (!session()->get('admin_logged_in')) return $this->response->setJSON(['months' => []]);
        $db = \Config\Database::connect();
        
        // Fetch months present in payment_schedule for this group where is_winner = 1
        $months = $db->query("
            SELECT DISTINCT ps.schedule_month 
            FROM payment_schedule ps
            JOIN group_members gm ON gm.id = ps.member_id
            WHERE gm.group_id = ? AND ps.is_winner = 1
            ORDER BY ps.schedule_month DESC
        ", [$groupId])->getResultArray();
        
        $formatted = [];
        foreach ($months as $m) {
            $formatted[] = [
                'value' => date('Y-m', strtotime($m['schedule_month'])),
                'label' => date('F Y', strtotime($m['schedule_month']))
            ];
        }
        return $this->response->setJSON(['months' => $formatted]);
    }
    
    public function getAvailableMonths($groupId)
    {
        if (!session()->get('admin_logged_in')) return $this->response->setJSON(['months' => []]);
        $db = \Config\Database::connect();
        
        // केवल वो महीने लाएं जिनका विनर अभी नहीं बना
        $months = $db->query("
            SELECT DISTINCT schedule_month FROM payment_schedule 
            WHERE member_id IN (SELECT id FROM group_members WHERE group_id = ?)
            AND schedule_month NOT IN (
                SELECT DISTINCT schedule_month FROM payment_schedule 
                WHERE is_winner = 1 AND member_id IN (SELECT id FROM group_members WHERE group_id = ?)
            ) ORDER BY schedule_month ASC
        ", [$groupId, $groupId])->getResultArray();
        
        $formatted = [];
        foreach ($months as $m) {
            $formatted[] = ['value' => $m['schedule_month'], 'label' => date('F Y', strtotime($m['schedule_month']))];
        }
        return $this->response->setJSON(['months' => $formatted]);
    }
    
    public function getEligibleMembers($groupId, $month)
    {
        if (!session()->get('admin_logged_in')) return $this->response->setJSON(['members' => []]);
        $db = \Config\Database::connect();
        
        // केवल वो मेंबर्स लाएं जो पहले विनर नहीं बने
        $members = $db->query("
            SELECT gm.id, gm.member_name, gm.member_phone, gm.member_address, ps.status 
            FROM group_members gm JOIN payment_schedule ps ON gm.id = ps.member_id
            WHERE gm.group_id = ? AND ps.schedule_month = ?
            AND gm.id NOT IN (SELECT DISTINCT member_id FROM payment_schedule WHERE is_winner = 1)
            ORDER BY gm.member_name ASC
        ", [$groupId, $month])->getResultArray();
        
        return $this->response->setJSON(['members' => $members]);
    }
    
    // --- 6. PROCESS WINNER (MAIN LOGIC) ---
  // --- 6. PROCESS WINNER (MAIN LOGIC) ---
    public function processWinnerSelection()
    {
        if (!session()->get('admin_logged_in')) return redirect()->to(base_url('admin/login'));
        
        $groupId = $this->request->getPost('group_id');
        $month = $this->request->getPost('month');
        $memberId = $this->request->getPost('member_id');
        
        if (!$groupId || !$month || !$memberId) {
            return redirect()->back()->with('error', 'All fields required!');
        }
        
        $db = \Config\Database::connect();
        $db->transStart(); // Start Transaction

        // 1. Mark the Selected Month as Winner
        $db->table('payment_schedule')
            ->where('member_id', $memberId)
            ->where('schedule_month', $month)
            ->update([
                'is_winner' => 1,
                'winner_selected_date' => date('Y-m-d'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

        // 2. Handle Future Months -> Set to 'Waived'
        $futureSchedules = $db->table('payment_schedule')
            ->where('member_id', $memberId)
            ->where('schedule_month >', $month)
            ->get()->getResultArray();

        foreach($futureSchedules as $row) {
            // A. Update Schedule Table
            $db->table('payment_schedule')->where('id', $row['id'])->update([
                'paid_amount' => 0.00,        // ✅ No money collected
                'pending_amount' => 0.00,     // ✅ No pending amount
                'status' => 'Waived',         // ✅ New Status
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            
            // B. Add Record to Payments Table (Optional, for tracking)
            $db->table('member_payments')->insert([
                'member_id' => $memberId,
                'schedule_id' => $row['id'],
                'payment_amount' => 0.00,
                'payment_date' => date('Y-m-d'),
                'payment_method' => 'Winner Waiver',
                'remarks' => 'Waived off: Winner of ' . date('M Y', strtotime($month)),
                'added_by' => session()->get('admin_id'),
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }

        $db->transComplete(); // End Transaction

        if ($db->transStatus() === FALSE) {
            return redirect()->back()->with('error', 'Database Error! Winner not updated.');
        }
        
        return redirect()->back()->with('success', 'Winner Declared Successfully! Future payments waived.');
    }

   public function winnersList()
    {
        if (!session()->get('admin_logged_in')) return redirect()->to(base_url('admin/login'));

        $db = \Config\Database::connect();
        $request = \Config\Services::request();

        // Filters
        $subAdminId = $request->getGet('subadmin_id');
        $groupId    = $request->getGet('group_id');
        $month      = $request->getGet('month');

        // Build Query
        $builder = $db->table('payment_schedule ps')
            ->select('ps.*, gm.member_name, gm.member_phone, pg.group_name, sa.name as subadmin_name')
            ->join('group_members gm', 'gm.id = ps.member_id')
            ->join('product_groups pg', 'pg.id = gm.group_id')
            ->join('sub_admins sa', 'sa.id = pg.subadmin_id')
            ->where('ps.is_winner', 1);

        if ($subAdminId) $builder->where('pg.subadmin_id', $subAdminId);
        if ($groupId)    $builder->where('pg.id', $groupId);
        if ($month)      $builder->where('ps.schedule_month', $month . '-01'); 

        $winners = $builder->orderBy('ps.winner_selected_date', 'DESC')->get()->getResultArray();

        // Only fetch SubAdmins initially. Groups and Months will be fetched via AJAX.
        $subAdmins = $db->table('sub_admins')->select('id, name')->orderBy('name')->get()->getResultArray();

        $data = [
            'title' => 'Winners Report',
            'current_page' => 'winners-list',
            'admin_name' => session()->get('admin_name'),
            'winners' => $winners,
            'subAdmins' => $subAdmins,
            'filters' => [
                'subadmin_id' => $subAdminId,
                'group_id' => $groupId,
                'month' => $month
            ]
        ];

        return view('admin/group/winners_list', $data);
    }

    // Export function remains the same...
    public function exportWinners() {
        // ... (Keep previous export logic) ...
        if (!session()->get('admin_logged_in')) return redirect()->to(base_url('admin/login'));

        $db = \Config\Database::connect();
        $request = \Config\Services::request();

        $subAdminId = $request->getGet('subadmin_id');
        $groupId    = $request->getGet('group_id');
        $month      = $request->getGet('month');

        $builder = $db->table('payment_schedule ps')
            ->select('gm.member_name, gm.member_phone, pg.group_name, sa.name as subadmin_name, ps.schedule_month, ps.winner_selected_date')
            ->join('group_members gm', 'gm.id = ps.member_id')
            ->join('product_groups pg', 'pg.id = gm.group_id')
            ->join('sub_admins sa', 'sa.id = pg.subadmin_id')
            ->where('ps.is_winner', 1);

        if ($subAdminId) $builder->where('pg.subadmin_id', $subAdminId);
        if ($groupId)    $builder->where('pg.id', $groupId);
        if ($month)      $builder->where('ps.schedule_month', $month . '-01');

        $winners = $builder->orderBy('ps.winner_selected_date', 'DESC')->get()->getResultArray();

        // Export CSV
        $filename = 'winners_report_' . date('Ymd_His') . '.csv';
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");

        $file = fopen('php://output', 'w');
        $header = ['Member Name', 'Phone', 'Group Name', 'Sub Admin', 'Winning Month', 'Declared Date'];
        fputcsv($file, $header);

        foreach ($winners as $row) {
            fputcsv($file, [
                $row['member_name'],
                $row['member_phone'],
                $row['group_name'],
                $row['subadmin_name'],
                date('F Y', strtotime($row['schedule_month'])),
                date('d M Y', strtotime($row['winner_selected_date']))
            ]);
        }
        fclose($file);
        exit;
    }

    
}