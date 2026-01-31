<?php
namespace App\Controllers\AreaManager;

use App\Controllers\BaseController;
use App\Models\SubAdminModel;

class Auth extends BaseController
{
    public function login()
    {
        // If already logged in, redirect to dashboard
        if (session()->get('areamanager_logged_in')) {
            return redirect()->to(base_url('areamanager/dashboard'));
        }
        
        return view('areamanager/auth/login');
    }
    
    public function loginProcess()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        if (empty($username) || empty($password)) {
            return redirect()->back()->with('error', 'All fields required!');
        }
        
        $subAdminModel = new SubAdminModel();
        
        // Find sub admin by username or email
        $subAdmin = $subAdminModel->where('username', $username)
                                   ->orWhere('email', $username)
                                   ->first();
        
        if (!$subAdmin) {
            return redirect()->back()->with('error', 'Invalid credentials!');
        }
        
        // Verify password
        if (password_verify($password, $subAdmin['password'])) {
            // Set session
            session()->set([
                'areamanager_id' => $subAdmin['id'],
                'areamanager_name' => $subAdmin['name'],
                'areamanager_email' => $subAdmin['email'],
                'areamanager_username' => $subAdmin['username'],
                'areamanager_branch_id' => $subAdmin['branch_id'],
                'areamanager_logged_in' => true
            ]);
            
            return redirect()->to(base_url('areamanager/dashboard'));
        }
        
        return redirect()->back()->with('error', 'Invalid credentials!');
    }
    
    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('/'));
    }
}