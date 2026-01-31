<?php
namespace App\Models;

use CodeIgniter\Model;

class GroupModel extends Model
{
    protected $table = 'product_groups';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'group_name', 
        'group_description', 
        'product_id',
        'months',
        'monthly_amount',
        'maturity_value',
        'closing_date',
        'maturity_date',
           'sponsored_by',
               'added_by_member_id',    
        'total_slots',      // ✅ Added back
        'filled_slots',     // ✅ Added back
        'subadmin_id'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    // Get groups with product details (for Admin)
    public function getGroupsWithProduct()
    {
        return $this->select('product_groups.*, products.product_package_name, sub_admins.name as created_by_name')
                    ->join('products', 'products.id = product_groups.product_id')
                    ->join('sub_admins', 'sub_admins.id = product_groups.subadmin_id', 'left')
                    ->orderBy('product_groups.id', 'DESC')
                    ->findAll();
    }
    
    // Get groups with member count (for Area Manager)
    public function getGroupsWithMembers($subadminId)
    {
        return $this->select('product_groups.*, COUNT(DISTINCT group_members.id) as member_count, sub_admins.name as created_by_name')
                    ->join('group_members', 'group_members.group_id = product_groups.id', 'left')
                    ->join('sub_admins', 'sub_admins.id = product_groups.subadmin_id', 'left')
                    ->where('product_groups.subadmin_id', $subadminId)
                    ->groupBy('product_groups.id')
                    ->orderBy('product_groups.id', 'DESC')
                    ->findAll();
    }
}