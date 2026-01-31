<?php
namespace App\Controllers\AreaManager;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }
        
        $areaManagerId = session()->get('areamanager_id');
        $db = \Config\Database::connect();

        // 1. Get Total Groups
        $totalGroups = $db->table('product_groups')
            ->where('subadmin_id', $areaManagerId)
            ->countAllResults();

        // 2. Get Total Members
        $totalMembers = $db->table('group_members')
            ->join('product_groups', 'product_groups.id = group_members.group_id')
            ->where('product_groups.subadmin_id', $areaManagerId)
            ->countAllResults();

        // 3. Get Current Month Financials
        $currentMonth = date('Y-m-01'); // First day of current month
        
        $financials = $db->table('payment_schedule')
            ->selectSum('payment_schedule.expected_amount', 'total_expected')
            ->selectSum('payment_schedule.paid_amount', 'total_paid')
            ->selectSum('payment_schedule.pending_amount', 'total_due')
            ->join('group_members', 'group_members.id = payment_schedule.member_id')
            ->join('product_groups', 'product_groups.id = group_members.group_id')
            ->where('product_groups.subadmin_id', $areaManagerId)
            ->where('payment_schedule.schedule_month', $currentMonth)
            ->get()
            ->getRow();

        // Existing Product Logic
        $productModel = new ProductModel();
        $products = $productModel->where('subadmin_id', $areaManagerId)->findAll();
        
        $data = [
            'title' => 'Area Manager Dashboard',
            'current_page' => 'dashboard',
            'areamanager_name' => session()->get('areamanager_name'),
            'areamanager_email' => session()->get('areamanager_email'),
            'products' => $products,
            'total_products' => count($products),
            // New Data
            'total_groups' => $totalGroups,
            'total_members' => $totalMembers,
            'month_expected' => $financials->total_expected ?? 0,
            'month_paid' => $financials->total_paid ?? 0,
            'month_due' => $financials->total_due ?? 0,
            'current_month_name' => date('F Y')
        ];
        
        return view('areamanager/dashboard', $data);
    }

    // ... (Keep myProducts function as is) ...
    public function myProducts()
    {
        if (!session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('/'));
        }

        $productModel = new ProductModel();
        $areaManagerId = session()->get('areamanager_id');

        $products = $productModel->where('subadmin_id', $areaManagerId)
                                 ->orderBy('id', 'DESC')
                                 ->findAll();

        $data = [
            'title' => 'My Products',
            'current_page' => 'my-products',
            'areamanager_name' => session()->get('areamanager_name'),
            'areamanager_email' => session()->get('areamanager_email'),
            'products' => $products
        ];

        return view('areamanager/product_list', $data);
    }
}