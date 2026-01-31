<!-- Sidebar Component -->
<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-user-shield"></i>
        <h4>Admin Panel</h4>
    </div>
    
    <ul class="sidebar-menu">
        <li>
            <a href="<?= base_url('admin/dashboard') ?>" class="<?= (isset($current_page) && $current_page == 'dashboard') ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li>
            <a href="#" class="submenu-toggle <?= (isset($current_page) && in_array($current_page, ['branch', 'subadmin', 'product', 'configuration'])) ? 'active' : '' ?>" onclick="toggleSubmenu(event)">
                <i class="fas fa-cog"></i>
                <span>Configuration</span>
            </a>
            <ul class="submenu <?= (isset($current_page) && in_array($current_page, ['branch', 'subadmin', 'product', 'configuration'])) ? 'show' : '' ?>">
                <li>
                    <a href="<?= base_url('admin/branch') ?>" class="<?= (isset($current_page) && $current_page == 'branch') ? 'active' : '' ?>">
                        <i class="fas fa-code-branch"></i> Branch
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/subadmin') ?>" class="<?= (isset($current_page) && $current_page == 'subadmin') ? 'active' : '' ?>">
                        <i class="fas fa-user-tie"></i> Sub Admin
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/product') ?>" class="<?= (isset($current_page) && $current_page == 'product') ? 'active' : '' ?>">
                        <i class="fas fa-box"></i> Product
                    </a>
                </li>
              <li>
    <a href="<?= base_url('admin/configuration') ?>" class="<?= (isset($current_page) && $current_page == 'configuration') ? 'active' : '' ?>">
        <i class="fas fa-hand-holding-usd"></i> Sponsored Amount
    </a>
</li>
            </ul>
        </li>
        
        <!-- ✅ NEW: Groups Menu -->
        <li>
            <a href="<?= base_url('admin/groups') ?>" class="<?= (isset($current_page) && $current_page == 'groups') ? 'active' : '' ?>">
                <i class="fas fa-users"></i>
                <span>Groups</span>
            </a>
        </li>
        
        <!-- Winner Selection Menu -->
       <li>
            <a href="#" class="submenu-toggle <?= (isset($current_page) && in_array($current_page, ['select-winner', 'winners-list'])) ? 'active' : '' ?>" onclick="toggleSubmenu(event)">
                <i class="fas fa-trophy"></i>
                <span>Winners</span>
            </a>
            <ul class="submenu <?= (isset($current_page) && in_array($current_page, ['select-winner', 'winners-list'])) ? 'show' : '' ?>">
                <li>
                    <a href="<?= base_url('admin/group/select-winner') ?>" class="<?= (isset($current_page) && $current_page == 'select-winner') ? 'active' : '' ?>">
                        <i class="fas fa-crown"></i> Select Winner
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/group/winners') ?>" class="<?= (isset($current_page) && $current_page == 'winners-list') ? 'active' : '' ?>">
                        <i class="fas fa-list-ol"></i> Winners List
                    </a>
                </li>
            </ul>
        </li>
        
        <li>
            <a href="<?= base_url('admin/reports') ?>" class="<?= (isset($current_page) && $current_page == 'reports') ? 'active' : '' ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Reports</span>
            </a>
        </li>
        
        <li>
            <a href="<?= base_url('admin/logout') ?>" onclick="return confirm('Are you sure you want to logout?')">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>