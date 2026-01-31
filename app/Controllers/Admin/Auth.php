<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/dashboard'));
        }
        
        return view('admin/auth/login');
    }
    
    public function loginProcess()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        
        if (empty($email) || empty($password)) {
            return redirect()->back()->with('error', 'All fields required!');
        }
        
        $adminModel = new AdminModel();
        $admin = $adminModel->verifyLogin($email, $password);
        
        if ($admin) {
            session()->set([
                'admin_id' => $admin['id'],
                'admin_name' => $admin['name'],
                'admin_email' => $admin['email'],
                'admin_logged_in' => true
            ]);
            
            return redirect()->to(base_url('admin/dashboard'));
        }
        
        return redirect()->back()->with('error', 'Invalid credentials!');
    }
    
    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('admin/login'));
    }
}