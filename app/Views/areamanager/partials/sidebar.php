<div class="sidebar">
    <div class="sidebar-header">
        <i class="fas fa-user-tie"></i>
        <h4>Area Manager</h4>
    </div>
    
    <ul class="sidebar-menu">
        <li>
            <a href="<?= base_url('areamanager/dashboard') ?>" class="<?= (isset($current_page) && $current_page == 'dashboard') ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li>
            <a href="<?= base_url('areamanager/my-products') ?>" class="<?= (isset($current_page) && $current_page == 'my-products') ? 'active' : '' ?>">
                <i class="fas fa-box"></i>
                <span>My Products</span>
            </a>
        </li>
        
        <!-- ✅ Groups Menu -->
        <li>
            <a href="<?= base_url('areamanager/groups') ?>" class="<?= (isset($current_page) && $current_page == 'groups') ? 'active' : '' ?>">
                <i class="fas fa-users"></i>
                <span>Groups</span>
            </a>
        </li>
        
        <li>
            <a href="<?= base_url('areamanager/logout') ?>" onclick="return confirm('Logout?')">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>
    </ul>
</div>