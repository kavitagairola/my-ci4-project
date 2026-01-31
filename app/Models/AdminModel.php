<?php
namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table = 'admins';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'password', 'created_at', 'updated_at'];
    protected $useTimestamps = true;
    
    public function getAdminByEmail($email)
    {
        $admin = $this->where('email', $email)->first();
        
        // Debug log
        if ($admin) {
            log_message('info', 'Admin found: ' . $email);
        } else {
            log_message('error', 'Admin NOT found: ' . $email);
        }
        
        return $admin;
    }
    
    public function verifyLogin($email, $password)
    {
        $admin = $this->getAdminByEmail($email);
        
        if (!$admin) {
            log_message('error', 'Login failed - Admin not found');
            return false;
        }
        
        log_message('info', 'Testing password for: ' . $email);
        
        $isValid = password_verify($password, $admin['password']);
        
        if ($isValid) {
            log_message('info', 'Password verified - Login SUCCESS');
            return $admin;
        } else {
            log_message('error', 'Password verification FAILED');
            return false;
        }
    }
}