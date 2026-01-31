<?php
namespace App\Models;

use CodeIgniter\Model;

class SubAdminModel extends Model
{
    protected $table = 'sub_admins';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name', 'email', 'phone', 'address', 'city', 
        'state', 'pincode', 'branch_id', 'username', 'password'
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}