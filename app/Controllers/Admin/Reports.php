<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Reports extends BaseController
{
    protected $db;
    
    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }
    
    // --- DASHBOARD ---
    public function index()
    {
        if (!session()->get('admin_logged_in')) return redirect()->to('admin/login');
        return view('admin/reports/index', ['title' => 'Reports Dashboard', 'admin_name' => session()->get('admin_name')]);
    }

    // =================================================================
    // 1. MEMBERS REPORT (Includes Financial Details)
    // =================================================================
    public function members()
    {
        if (!session()->get('admin_logged_in')) return redirect()->to('admin/login');
        $request = \Config\Services::request();
        
        $builder = $this->db->table('group_members gm')
            ->join('product_groups pg', 'pg.id = gm.group_id')
            ->join('sub_admins sa', 'sa.id = pg.subadmin_id')
            ->join('group_members sponsor', 'sponsor.id = gm.sponsored_by', 'left');

        // ✅ Added Missing Columns: Months, Amounts, Dates
        $builder->select('
            gm.id, gm.member_name, gm.member_phone, gm.member_address, 
            pg.group_name, 
            pg.months, pg.monthly_amount, pg.maturity_value, pg.maturity_date,
            sa.name as subadmin_name, 
            sponsor.member_name as sponsor_name, 
            gm.created_at, gm.status
        ');

        $this->applyFilters($builder, $request, 'gm.created_at');
        $results = $builder->orderBy('gm.id', 'DESC')->get()->getResultArray();

        // Columns for Display/Export
        $columns = [
            'ID', 'Name', 'Phone', 'Address', 'Group', 
            'Months', 'Monthly Amt', 'Maturity Amt', 'Maturity Date',
            'SubAdmin', 'Sponsor', 'Date', 'Status'
        ];

        if ($request->getGet('export') == 'csv') {
            $data = [];
            foreach ($results as $r) {
                $data[] = [
                    $r['id'], $r['member_name'], $r['member_phone'], $r['member_address'], 
                    $r['group_name'], 
                    $r['months'], $r['monthly_amount'], $r['maturity_value'], $r['maturity_date'],
                    $r['subadmin_name'], $r['sponsor_name'] ?? '-', 
                    date('Y-m-d', strtotime($r['created_at'])), $r['status']
                ];
            }
            return $this->exportCSV($columns, $data, 'members_report');
        }

        return $this->loadView('Members Report', 'members', $columns, $results);
    }

    // =================================================================
    // 2. SPONSORED REPORT
    // =================================================================
    public function sponsored()
    {
        if (!session()->get('admin_logged_in')) return redirect()->to('admin/login');
        $request = \Config\Services::request();

        $builder = $this->db->table('group_members gm')
            ->join('product_groups pg', 'pg.id = gm.group_id')
            ->join('sub_admins sa', 'sa.id = pg.subadmin_id')
            ->join('group_members sponsor', 'sponsor.id = gm.sponsored_by', 'left');

        $builder->select('
            sponsor.member_name as sponsor_name,
            sponsor.member_phone as sponsor_phone,
            gm.member_name as sponsored_member,
            gm.member_phone as sponsored_phone,
            pg.group_name,
            sa.name as subadmin_name,
            gm.created_at
        ');

        $builder->where("gm.sponsored_by != '' AND gm.sponsored_by IS NOT NULL");
        $this->applyFilters($builder, $request, 'gm.created_at');
        $results = $builder->orderBy('sponsor.member_name', 'ASC')->get()->getResultArray();

        $columns = ['Sponsor Name', 'Sponsor Phone', 'Sponsored Member', 'Member Phone', 'Group', 'SubAdmin', 'Date'];

        if ($request->getGet('export') == 'csv') {
            return $this->exportCSV($columns, $results, 'sponsored_report'); // $results maps directly here
        }

        return $this->loadView('Sponsored Report', 'sponsored', $columns, $results);
    }

    // =================================================================
    // 3. WALLET REPORT
    // =================================================================
    public function wallet()
    {
        if (!session()->get('admin_logged_in')) return redirect()->to('admin/login');
        $request = \Config\Services::request();

        $amt = 0;
        $setting = $this->db->table('settings')->where('setting_key', 'sponsored_amount')->get()->getRowArray();
        if ($setting) $amt = $setting['setting_value'];

        $builder = $this->db->table('group_members gm')
            ->join('product_groups pg', 'pg.id = gm.group_id')
            ->join('group_members sponsor', 'sponsor.id = gm.sponsored_by', 'left');

        $builder->select('gm.sponsored_by, sponsor.member_name as sponsor_name, sponsor.member_phone, COUNT(gm.id) as total_sponsored');
        $builder->where("gm.sponsored_by != ''");
        
        $builder->groupBy('gm.sponsored_by');
        $builder->groupBy('sponsor.member_name');
        $builder->groupBy('sponsor.member_phone');

        // Manual filters for grouping
        if($sub = $request->getGet('subadmin_id')) $builder->where('pg.subadmin_id', $sub);
        if($grp = $request->getGet('group_id')) $builder->where('pg.id', $grp);

        $results = $builder->get()->getResultArray();

        $columns = ['Sponsor Name', 'Phone', 'Total Count', 'Per Head', 'Wallet Balance'];
        $rows = [];
        foreach ($results as $r) {
            $rows[] = [
                'sponsor_name' => $r['sponsor_name'] ?? 'ID: '.$r['sponsored_by'],
                'member_phone' => $r['member_phone'],
                'total_sponsored' => $r['total_sponsored'],
                'per_head' => number_format($amt, 2),
                'balance' => number_format($r['total_sponsored'] * $amt, 2)
            ];
        }

        if ($request->getGet('export') == 'csv') {
            return $this->exportCSV($columns, $rows, 'wallet_report');
        }

        return $this->loadView('Wallet Report', 'wallet', $columns, $rows);
    }

    // =================================================================
    // 4. EARNINGS REPORT
    // =================================================================
    public function earnings()
    {
        if (!session()->get('admin_logged_in')) return redirect()->to('admin/login');
        $request = \Config\Services::request();

        $builder = $this->db->table('group_members gm')
            ->join('product_groups pg', 'pg.id = gm.group_id')
            ->join('sub_admins sa', 'sa.id = pg.subadmin_id');

        $builder->select('gm.id, gm.member_name, gm.member_phone, pg.group_name');
        $builder->select('(SELECT SUM(paid_amount) FROM payment_schedule WHERE member_id = gm.id) as total_paid');
        $builder->select('(SELECT SUM(pending_amount) FROM payment_schedule WHERE member_id = gm.id) as total_pending');

        $this->applyFilters($builder, $request);
        $results = $builder->get()->getResultArray();

        $columns = ['Member', 'Phone', 'Group', 'Paid', 'Pending', 'Action'];
        $rows = [];
        foreach ($results as $r) {
            $link = '<a href="'.base_url("admin/reports/earnings-detail/".$r['id']).'" class="btn btn-sm btn-info">View</a>';
            $rows[] = [
                'member_name' => $r['member_name'],
                'member_phone' => $r['member_phone'],
                'group_name' => $r['group_name'],
                'total_paid' => number_format($r['total_paid'] ?? 0, 2),
                'total_pending' => number_format($r['total_pending'] ?? 0, 2),
                'action' => $link
            ];
        }

        if ($request->getGet('export') == 'csv') {
            // Remove Action for CSV
            $csvRows = array_map(function($r) { array_pop($r); return $r; }, $rows);
            return $this->exportCSV(['Member', 'Phone', 'Group', 'Paid', 'Pending'], $csvRows, 'earnings_report');
        }

        return $this->loadView('Earnings Report', 'earnings', $columns, $rows);
    }

    // =================================================================
    // 5. WINNERS REPORT
    // =================================================================
    public function winners()
    {
        if (!session()->get('admin_logged_in')) return redirect()->to('admin/login');
        $request = \Config\Services::request();

        $builder = $this->db->table('payment_schedule ps')
            ->join('group_members gm', 'gm.id = ps.member_id')
            ->join('product_groups pg', 'pg.id = gm.group_id')
            ->join('sub_admins sa', 'sa.id = pg.subadmin_id')
            ->where('ps.is_winner', 1);

        $builder->select('gm.member_name, gm.member_phone, pg.group_name, sa.name as subadmin_name, ps.schedule_month, ps.winner_selected_date');
        
        $this->applyFilters($builder, $request, 'ps.winner_selected_date');
        $results = $builder->orderBy('ps.schedule_month', 'DESC')->get()->getResultArray();

        $columns = ['Winner', 'Phone', 'Group', 'SubAdmin', 'Month', 'Date'];

        if ($request->getGet('export') == 'csv') {
            return $this->exportCSV($columns, $results, 'winners_report');
        }

        return $this->loadView('Winners Report', 'winners', $columns, $results);
    }

    // =================================================================
    // 6. DEFAULTERS REPORT
    // =================================================================
    public function defaulters()
    {
        if (!session()->get('admin_logged_in')) return redirect()->to('admin/login');
        $request = \Config\Services::request();

        $builder = $this->db->table('payment_schedule ps')
            ->join('group_members gm', 'gm.id = ps.member_id')
            ->join('product_groups pg', 'pg.id = gm.group_id')
            ->join('sub_admins sa', 'sa.id = pg.subadmin_id')
            ->where('ps.status !=', 'Paid')
            ->where('ps.status !=', 'Waived')
            ->where('ps.schedule_month <', date('Y-m-01'));

        $builder->select('gm.member_name, gm.member_phone, pg.group_name, ps.schedule_month, ps.pending_amount');
        
        $this->applyFilters($builder, $request);
        $results = $builder->orderBy('ps.schedule_month', 'ASC')->get()->getResultArray();

        $columns = ['Member', 'Phone', 'Group', 'Due Month', 'Pending'];
        $rows = [];
        $total = 0;
        foreach ($results as $r) {
            $total += $r['pending_amount'];
            $rows[] = [
                'member_name' => $r['member_name'],
                'member_phone' => $r['member_phone'],
                'group_name' => $r['group_name'],
                'schedule_month' => date('M Y', strtotime($r['schedule_month'])),
                'pending_amount' => number_format($r['pending_amount'], 2)
            ];
        }
        $rows[] = ['TOTAL', '', '', '', '<strong>'.number_format($total, 2).'</strong>'];

        if ($request->getGet('export') == 'csv') {
            return $this->exportCSV($columns, $rows, 'defaulters_report');
        }

        return $this->loadView('Defaulters Report', 'defaulters', $columns, $rows);
    }

    // --- HELPER: EARNING DETAIL ---
    public function earningDetail($memberId)
    {
        if (!session()->get('admin_logged_in')) return redirect()->to('admin/login');
        
        $member = $this->db->table('group_members')->where('id', $memberId)->get()->getRowArray();
        $schedule = $this->db->table('payment_schedule')->where('member_id', $memberId)->get()->getResultArray();
        
        if ($this->request->getGet('export') == 'csv') {
            $data = [];
            foreach ($schedule as $s) {
                $data[] = [$s['schedule_month'], $s['expected_amount'], $s['paid_amount'], $s['pending_amount'], $s['status'], $s['updated_at']];
            }
            return $this->exportCSV(['Month', 'Expected', 'Paid', 'Pending', 'Status', 'Date'], $data, 'member_ledger');
        }

        return view('admin/reports/earning_detail', [
            'title' => 'Earning Detail: ' . $member['member_name'],
            'member' => $member,
            'schedule' => $schedule,
            'admin_name' => session()->get('admin_name')
        ]);
    }

    // --- SHARED FUNCTIONS ---
    private function loadView($title, $type, $columns, $rows)
    {
        $subAdmins = $this->db->table('sub_admins')->select('id, name')->orderBy('name')->get()->getResultArray();
        
        // Pointing everything to ONE View File
        return view('admin/reports/view_report', [
            'title' => $title,
            'report_type' => $type,
            'columns' => $columns,
            'rows' => $rows,
            'subAdmins' => $subAdmins,
            'filters' => \Config\Services::request()->getGet(),
            'admin_name' => session()->get('admin_name'),
            'current_page' => 'reports'
        ]);
    }

    private function applyFilters($builder, $request, $dateField = 'gm.created_at') 
    {
        $subId = $request->getGet('subadmin_id');
        $grpId = $request->getGet('group_id');
        $from  = $request->getGet('date_from');
        $to    = $request->getGet('date_to');
        $month = $request->getGet('month');

        if ($subId) $builder->where('pg.subadmin_id', $subId);
        if ($grpId) $builder->where('pg.id', $grpId);
        if ($from)  $builder->where("$dateField >=", $from);
        if ($to)    $builder->where("$dateField <=", $to);
        if ($month) {
            $sql = $builder->getCompiledSelect(false);
            $field = (strpos($sql, 'payment_schedule') !== false) ? 'ps.schedule_month' : 'gm.created_at';
            $builder->like($field, $month);
        }
    }

    private function exportCSV($headers, $rows, $filename) {
        header("Content-Type: application/csv");
        header("Content-Disposition: attachment; filename={$filename}_" . date('Ymd') . ".csv");
        $f = fopen('php://output', 'w');
        fputcsv($f, array_values($headers));
        foreach ($rows as $row) {
            $clean = array_map(function($v) { return strip_tags($v ?? ''); }, array_values($row));
            fputcsv($f, $clean);
        }
        fclose($f);
        exit;
    }
}