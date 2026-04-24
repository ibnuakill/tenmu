<!-- Admin Navbar -->
<nav class="admin-navbar">
    <div class="d-flex align-items-center">
        <!-- Hamburger for Mobile Sidebar -->
        <button class="btn btn-sm btn-light border d-md-none me-3" data-sidebar-toggle aria-label="Toggle Sidebar">
            <i class="fas fa-bars text-dark"></i>
        </button>
        <div class="admin-navbar-brand">
            <i class="fas fa-gauge-high text-primary"></i>
            <span class="d-none d-sm-inline">Admin Dashboard</span>
        </div>
    </div>

    <div class="admin-navbar-user">
        <span class="text-muted me-2 d-none d-sm-inline">
            <i class="fas fa-user-circle"></i>
            <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?>
        </span>
        <div class="dropdown">
            <a class="dropdown-toggle text-dark" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-cog"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?php echo APP_URL; ?>/public/logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Mobile Sidebar Toggle Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleBtn = document.querySelector('[data-sidebar-toggle]');
    const sidebar   = document.getElementById('adminSidebar');
    const overlay   = document.getElementById('sidebarOverlay');
    const closeBtn  = document.getElementById('sidebarCloseBtn');

    function openSidebar() {
        if (!sidebar) return;
        sidebar.classList.add('show');
        if (overlay) overlay.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        if (!sidebar) return;
        sidebar.classList.remove('show');
        if (overlay) overlay.classList.remove('show');
        document.body.style.overflow = '';
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar && sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
        });
    }

    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (overlay)  overlay.addEventListener('click', closeSidebar);

    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) closeSidebar();
    });
});
</script>