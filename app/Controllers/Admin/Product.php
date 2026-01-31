<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\SubAdminModel;

class Product extends BaseController
{
    protected $productModel;
    protected $subAdminModel;
    
    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->subAdminModel = new SubAdminModel();
    }
    
    // List all products
    public function index()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $data = [
            'title' => 'Products',
            'admin_name' => session()->get('admin_name'),
            'products' => $this->productModel->getProductsWithSubAdmin()
        ];
        
        return view('admin/product/list', $data);
    }
    
    // Add new product form
    public function create()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $data = [
            'title' => 'Add Product',
            'admin_name' => session()->get('admin_name'),
            'subAdmins' => $this->subAdminModel->findAll()
        ];
        
        return view('admin/product/create', $data);
    }
    
    // Save new product
    public function store()
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        // Validation rules
        $rules = [
            'product_package_name' => 'required|min_length[3]|max_length[255]',
            'product_list' => 'required|min_length[10]',
            'product_value' => 'required',
            'subadmin_id' => 'required|numeric'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        // Prepare data
        $data = [
            'product_package_name' => $this->request->getPost('product_package_name'),
            'product_list' => $this->request->getPost('product_list'),
            'product_value' => $this->request->getPost('product_value'),
            'subadmin_id' => $this->request->getPost('subadmin_id')
        ];
        
        // Insert data
        if ($this->productModel->insert($data)) {
            return redirect()->to(base_url('admin/product'))
                ->with('success', 'Product created successfully!');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create product!');
        }
    }
    
    // Edit product form
    public function edit($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $product = $this->productModel->find($id);
        
        if (!$product) {
            return redirect()->to(base_url('admin/product'))
                ->with('error', 'Product not found!');
        }
        
        $data = [
            'title' => 'Edit Product',
            'admin_name' => session()->get('admin_name'),
            'product' => $product,
            'subAdmins' => $this->subAdminModel->findAll()
        ];
        
        return view('admin/product/edit', $data);
    }
    
    // Update product
    public function update($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        $rules = [
            'product_package_name' => 'required|min_length[3]|max_length[255]',
            'product_list' => 'required|min_length[10]',
            'product_value' => 'required',
            'subadmin_id' => 'required|numeric'
        ];
        
        if (!$this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'product_package_name' => $this->request->getPost('product_package_name'),
            'product_list' => $this->request->getPost('product_list'),
            'product_value' => $this->request->getPost('product_value'),
            'subadmin_id' => $this->request->getPost('subadmin_id')
        ];
        
        if ($this->productModel->update($id, $data)) {
            return redirect()->to(base_url('admin/product'))
                ->with('success', 'Product updated successfully!');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update product!');
        }
    }
    
    // Delete product
    public function delete($id)
    {
        if (!session()->get('admin_logged_in')) {
            return redirect()->to(base_url('admin/login'));
        }
        
        if ($this->productModel->delete($id)) {
            return redirect()->to(base_url('admin/product'))
                ->with('success', 'Product deleted successfully!');
        } else {
            return redirect()->to(base_url('admin/product'))
                ->with('error', 'Failed to delete product!');
        }
    }
}