<!-- Admin Sidebar -->
<aside class="admin-sidebar" id="adminSidebar">
    <button class="sidebar-close-btn" id="sidebarCloseBtn" title="Tutup Menu">
        <i class="fas fa-times"></i>
    </button>
    <div class="admin-sidebar-header">
        <h5><i class="fas fa-cogs"></i> Admin Panel</h5>
    </div>

    <ul class="admin-sidebar-menu">
        <li>
            <a href="<?php echo APP_URL; ?>/admin/" class="<?php echo ($page ?? '') === 'dashboard' ? 'active' : ''; ?>">
                <i class="fas fa-dashboard"></i> Dashboard
            </a>
        </li>

        <li style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 1rem; padding-top: 1rem;">
            <a href="#" style="color: rgba(255,255,255,0.5); cursor: default; padding-left: 1.5rem;">
                <i class="fas fa-store"></i> UMKM Management
            </a>
        </li>
        <li>
            <a href="<?php echo APP_URL; ?>/admin/umkm/list.php" class="<?php echo ($page ?? '') === 'umkm-list' ? 'active' : ''; ?>">
                <i class="fas fa-list"></i> List UMKM
            </a>
        </li>
        <li>
            <a href="<?php echo APP_URL; ?>/admin/umkm/create.php" class="<?php echo ($page ?? '') === 'umkm-create' ? 'active' : ''; ?>">
                <i class="fas fa-plus"></i> Add UMKM
            </a>
        </li>

        <li style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 1rem; padding-top: 1rem;">
            <a href="#" style="color: rgba(255,255,255,0.5); cursor: default; padding-left: 1.5rem;">
                <i class="fas fa-users"></i> User Management
            </a>
        </li>
        <li>
            <a href="<?php echo APP_URL; ?>/admin/users/list.php" class="<?php echo ($page ?? '') === 'users-list' ? 'active' : ''; ?>">
                <i class="fas fa-list"></i> All Users
            </a>
        </li>

        <li style="border-top: 1px solid rgba(255,255,255,0.1); margin-top: 1rem; padding-top: 1rem;">
            <a href="<?php echo APP_URL; ?>/public/logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </li>
    </ul>
</aside>