<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SubAdminModel;
use App\Models\BranchModel;

class SubAdmin extends BaseController
{
    protected $subAdminModel;
    protected $branchModel;
    
    public function __construct()
    {
        $this->subAdminModel = new SubAdminModel();
        $this->branchModel = new BranchModel();
    }
    
    // List all sub admins
    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $data = [
            'title' => 'Sub Admins',
            'admin_name' => session()->get('admin_name'),
            'subAdmins' => $this->subAdminModel->orderBy('id', 'DESC')->findAll()
        ];
        
        return view('admin/subadmin/list', $data);
    }
    
    // Add new sub admin form
    public function create()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $data = [
            'title' => 'Add Sub Admin',
            'admin_name' => session()->get('admin_name'),
            'branches' => $this->branchModel->findAll()  // Fetch all branches
        ];
        
        return view('admin/subadmin/create', $data);
    }
    
    // Save new sub admin
    public function store()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        // Validation rules
        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[sub_admins.email]',
            'phone'    => 'required|numeric|min_length[10]',
            'address'  => 'required|min_length[5]',
            'city'     => 'required',
            'state'    => 'required',
            'pincode'  => 'required|numeric|exact_length[6]',
            'branch_id' => 'required|numeric',  // Branch validation
            'username' => 'required|alpha_numeric|min_length[4]|is_unique[sub_admins.username]',
            'password' => 'required|min_length[8]',
            'confirm_password' => 'required|matches[password]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        // Prepare data
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'phone'    => $this->request->getPost('phone'),
            'address'  => $this->request->getPost('address'),
            'city'     => $this->request->getPost('city'),
            'state'    => $this->request->getPost('state'),
            'pincode'  => $this->request->getPost('pincode'),
            'branch_id' => $this->request->getPost('branch_id'),  // Save branch_id
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ];
        
        // Insert data
        if ($this->subAdminModel->insert($data)) {
            return redirect()->to(base_url('admin/subadmin'))
                ->with('success', 'Sub Admin created successfully!');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create sub admin! Please try again.');
        }
    }
    
    // Edit sub admin form
    public function edit($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $subAdmin = $this->subAdminModel->find($id);
        
        if (!$subAdmin) {
            return redirect()->to(base_url('admin/subadmin'))
                ->with('error', 'Sub Admin not found!');
        }
        
        $data = [
            'title' => 'Edit Sub Admin',
            'admin_name' => session()->get('admin_name'),
            'subAdmin' => $subAdmin,
            'branches' => $this->branchModel->findAll()  // Fetch all branches
        ];
        
        return view('admin/subadmin/edit', $data);
    }
    
    // Update sub admin
    public function update($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $rules = [
            'name'     => 'required|min_length[3]',
            'email'    => "required|valid_email|is_unique[sub_admins.email,id,{$id}]",
            'phone'    => 'required|numeric|min_length[10]',
            'address'  => 'required',
            'city'     => 'required',
            'state'    => 'required',
            'pincode'  => 'required|numeric|exact_length[6]',
            'branch_id' => 'required|numeric',  // Branch validation
            'username' => "required|alpha_numeric|min_length[4]|is_unique[sub_admins.username,id,{$id}]"
        ];
        
        // Check if password is being updated
        if ($this->request->getPost('password')) {
            $rules['password'] = 'required|min_length[8]';
            $rules['confirm_password'] = 'required|matches[password]';
        }
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'phone'    => $this->request->getPost('phone'),
            'address'  => $this->request->getPost('address'),
            'city'     => $this->request->getPost('city'),
            'state'    => $this->request->getPost('state'),
            'pincode'  => $this->request->getPost('pincode'),
            'branch_id' => $this->request->getPost('branch_id'),  // Update branch_id
            'username' => $this->request->getPost('username')
        ];
        
        // Update password if provided
        if ($this->request->getPost('password')) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }
        
        if ($this->subAdminModel->update($id, $data)) {
            return redirect()->to(base_url('admin/subadmin'))
                ->with('success', 'Sub Admin updated successfully!');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update sub admin!');
        }
    }
    
    // Delete sub admin
    public function delete($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        if ($this->subAdminModel->delete($id)) {
            return redirect()->to(base_url('admin/subadmin'))
                ->with('success', 'Sub Admin deleted successfully!');
        } else {
            return redirect()->to(base_url('admin/subadmin'))
                ->with('error', 'Failed to delete sub admin!');
        }
    }
}