<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'product_package_name', 
        'product_list', 
        'product_value', 
        'subadmin_id'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    
    // Get product with subadmin details
    public function getProductsWithSubAdmin()
    {
        return $this->select('products.*, sub_admins.name as subadmin_name')
                    ->join('sub_admins', 'sub_admins.id = products.subadmin_id')
                    ->orderBy('products.id', 'DESC')
                    ->findAll();
    }
}