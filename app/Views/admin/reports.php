<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Admin Panel</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
        }
        
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 260px;
            background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%);
            padding: 20px 0;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 20px;
            text-align: center;
            color: white;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        
        .sidebar-header i {
            font-size: 40px;
            margin-bottom: 10px;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
        }
        
        .sidebar-menu li a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu li a:hover,
        .sidebar-menu li a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            padding-left: 30px;
        }
        
        .sidebar-menu li a i {
            margin-right: 12px;
            width: 20px;
        }
        
        .sidebar-menu li .submenu {
            display: none;
            background: rgba(0,0,0,0.2);
            padding-left: 0;
            list-style: none;
        }
        
        .sidebar-menu li .submenu.show {
            display: block;
        }
        
        .sidebar-menu li .submenu li a {
            padding-left: 60px;
            font-size: 14px;
        }
        
        .submenu-toggle::after {
            content: '\f107';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 20px;
            transition: transform 0.3s;
        }
        
        .submenu-toggle.active::after {
            transform: rotate(180deg);
        }
        
        .main-content {
            margin-left: 260px;
            padding: 20px;
        }
        
        .top-navbar {
            background: white;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .content-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .report-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .report-card h5 {
            color: #2c3e50;
            margin-bottom: 15px;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead {
            background: #f8f9fa;
        }
    </style>
</head>
<body>
    
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <i class="fas fa-user-shield"></i>
            <h4>Admin Panel</h4>
        </div>
        
        <ul class="sidebar-menu">
            <li>
                <a href="<?= base_url('admin/dashboard') ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <li>
                <a href="#" class="submenu-toggle" onclick="toggleSubmenu(event)">
                    <i class="fas fa-cog"></i>
                    <span>Configuration</span>
                </a>
                <ul class="submenu">
                    <li><a href="<?= base_url('admin/configuration') ?>">
                        <i class="fas fa-sliders-h"></i> General Settings
                    </a></li>
                    <li><a href="#">
                        <i class="fas fa-database"></i> Database
                    </a></li>
                    <li><a href="#">
                        <i class="fas fa-envelope"></i> Email Settings
                    </a></li>
                </ul>
            </li>
            
            <li>
                <a href="<?= base_url('admin/reports') ?>" class="active">
                    <i class="fas fa-chart-bar"></i>
                    <span>Reports</span>
                </a>
            </li>
            
            <li>
                <a href="#">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
            </li>
            
            <li>
                <a href="<?= base_url('admin/logout') ?>">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        
        <div class="top-navbar">
            <h5><i class="fas fa-chart-bar"></i> Reports</h5>
            <div>
                <strong><?= esc($admin_name) ?></strong>
                <a href="<?= base_url('admin/logout') ?>" class="btn btn-sm btn-outline-danger ms-3">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="report-card">
                    <h6 class="text-muted">Total Sales</h6>
                    <h3>$45,230</h3>
                    <small class="text-success">
                        <i class="fas fa-arrow-up"></i> 12% from last month
                    </small>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="report-card">
                    <h6 class="text-muted">Total Orders</h6>
                    <h3>1,234</h3>
                    <small class="text-success">
                        <i class="fas fa-arrow-up"></i> 8% from last month
                    </small>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="report-card">
                    <h6 class="text-muted">New Customers</h6>
                    <h3>567</h3>
                    <small class="text-danger">
                        <i class="fas fa-arrow-down"></i> 3% from last month
                    </small>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="report-card">
                    <h6 class="text-muted">Revenue</h6>
                    <h3>$89.5K</h3>
                    <small class="text-success">
                        <i class="fas fa-arrow-up"></i> 15% from last month
                    </small>
                </div>
            </div>
        </div>
        
        <!-- Sales Report Table -->
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5><i class="fas fa-table"></i> Sales Report</h5>
                <div>
                    <button class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-download"></i> Export PDF
                    </button>
                    <button class="btn btn-outline-success btn-sm ms-2">
                        <i class="fas fa-file-excel"></i> Export Excel
                    </button>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Nov 22, 2025</td>
                            <td>John Doe</td>
                            <td>Product A</td>
                            <td>$120.00</td>
                            <td><span class="badge bg-success">Completed</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Nov 21, 2025</td>
                            <td>Jane Smith</td>
                            <td>Product B</td>
                            <td>$250.00</td>
                            <td><span class="badge bg-warning">Pending</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td>Nov 20, 2025</td>
                            <td>Mike Johnson</td>
                            <td>Product C</td>
                            <td>$180.00</td>
                            <td><span class="badge bg-success">Completed</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>4</td>
                            <td>Nov 19, 2025</td>
                            <td>Sarah Williams</td>
                            <td>Product D</td>
                            <td>$95.00</td>
                            <td><span class="badge bg-danger">Cancelled</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                        <tr>
                            <td>5</td>
                            <td>Nov 18, 2025</td>
                            <td>David Brown</td>
                            <td>Product E</td>
                            <td>$320.00</td>
                            <td><span class="badge bg-success">Completed</span></td>
                            <td>
                                <button class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <nav class="mt-4">
                <ul class="pagination justify-content-end">
                    <li class="page-item disabled">
                        <a class="page-link" href="#">Previous</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
        
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSubmenu(event) {
            event.preventDefault();
            const link = event.currentTarget;
            const submenu = link.nextElementSibling;
            submenu.classList.toggle('show');
            link.classList.toggle('active');
        }
    </script>
</body>
</html>