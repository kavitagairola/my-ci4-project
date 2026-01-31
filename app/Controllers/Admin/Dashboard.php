<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingsModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Check if logged in
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login')
                ->with('error', 'Please login first!');
        }
        
        $db = \Config\Database::connect();

        // 1. Total Area Managers (Sub Admins)
        $totalAreaManagers = $db->table('sub_admins')->countAllResults();

        // 2. Total Groups
        $totalGroups = $db->table('product_groups')->countAllResults();

        // 3. Total Members
        $totalMembers = $db->table('group_members')->countAllResults();

        // 4. Financials (Total Expected, Paid & Due)
        $financials = $db->table('payment_schedule')
            ->selectSum('expected_amount', 'total_expected') // ✅ Added Total Expected
            ->selectSum('paid_amount', 'total_paid')
            ->selectSum('pending_amount', 'total_due')
            ->get()
            ->getRow();

        $data = [
            'title' => 'Admin Dashboard',
            'admin_name' => session()->get('admin_name'),
            'admin_email' => session()->get('admin_email'),
            'current_page' => 'dashboard',
            
            // Pass data to view
            'total_area_managers' => $totalAreaManagers,
            'total_groups' => $totalGroups,
            'total_members' => $totalMembers,
            'total_expected' => $financials->total_expected ?? 0, // ✅ New Variable
            'total_paid' => $financials->total_paid ?? 0,
            'total_due' => $financials->total_due ?? 0
        ];
        
        return view('admin/dashboard', $data);
    }
    
    // ... (Keep configuration, updateConfiguration, and reports methods unchanged) ...
    public function configuration()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        $settingsModel = new SettingsModel();
        $amount = $settingsModel->get_value('sponsored_amount');
        $data = [
            'title' => 'Sponsored Amount Settings',
            'admin_name' => session()->get('admin_name'),
            'current_page' => 'configuration', 
            'sponsored_amount' => $amount ?? 0
        ];
        return view('admin/configuration', $data);
    }

    public function updateConfiguration()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        $amount = $this->request->getPost('sponsored_amount');
        $settingsModel = new SettingsModel();
        $settingsModel->update_value('sponsored_amount', $amount);
        return redirect()->to(base_url('admin/configuration'))
            ->with('success', 'Sponsored Amount updated successfully!');
    }
    
    public function reports()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to('/admin/login');
        }
        $data = ['title' => 'Reports', 'admin_name' => session()->get('admin_name')];
        return view('admin/reports', $data);
    }
}