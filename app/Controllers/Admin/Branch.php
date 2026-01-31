<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BranchModel;

class Branch extends BaseController
{
    protected $branchModel;
    
    public function __construct()
    {
        $this->branchModel = new BranchModel();
    }
    
    // List all branches
    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $data = [
            'title' => 'Branches',
            'admin_name' => session()->get('admin_name'),
            'branches' => $this->branchModel->orderBy('id', 'DESC')->findAll()
        ];
        
        return view('admin/branch/list', $data);
    }
    
    // Add new branch form
    public function create()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $data = [
            'title' => 'Add Branch',
            'admin_name' => session()->get('admin_name')
        ];
        
        return view('admin/branch/create', $data);
    }
    
    // Save new branch
    public function store()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        // Validation rules
        $rules = [
            'branch_name' => 'required|min_length[3]|max_length[255]',
            'branch_location' => 'required|min_length[3]|max_length[255]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        // Prepare data
        $data = [
            'branch_name' => $this->request->getPost('branch_name'),
            'branch_location' => $this->request->getPost('branch_location')
        ];
        
        // Insert data
        if ($this->branchModel->insert($data)) {
            return redirect()->to(base_url('admin/branch'))
                ->with('success', 'Branch created successfully!');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create branch!');
        }
    }
    
    // Edit branch form
    public function edit($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $branch = $this->branchModel->find($id);
        
        if (!$branch) {
            return redirect()->to(base_url('admin/branch'))
                ->with('error', 'Branch not found!');
        }
        
        $data = [
            'title' => 'Edit Branch',
            'admin_name' => session()->get('admin_name'),
            'branch' => $branch
        ];
        
        return view('admin/branch/edit', $data);
    }
    
    // Update branch
    public function update($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $rules = [
            'branch_name' => 'required|min_length[3]|max_length[255]',
            'branch_location' => 'required|min_length[3]|max_length[255]'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'branch_name' => $this->request->getPost('branch_name'),
            'branch_location' => $this->request->getPost('branch_location')
        ];
        
        if ($this->branchModel->update($id, $data)) {
            return redirect()->to(base_url('admin/branch'))
                ->with('success', 'Branch updated successfully!');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update branch!');
        }
    }
    
    // Delete branch
    public function delete($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        if ($this->branchModel->delete($id)) {
            return redirect()->to(base_url('admin/branch'))
                ->with('success', 'Branch deleted successfully!');
        } else {
            return redirect()->to(base_url('admin/branch'))
                ->with('error', 'Failed to delete branch!');
        }
    }
}