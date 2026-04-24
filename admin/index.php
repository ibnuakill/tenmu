<?php
session_start();
require_once '../config/paths.php';
require_once APP_CONFIG . '/config.php';
require_once APP_INCLUDES . '/auth.php';
require_once APP_ROOT . '/security.php';

// Check admin authentication
requireAdmin();

// Generate CSRF token
generateCSRFToken();

$title = "Admin Dashboard - Tenmu";
$page = 'dashboard';

// Get admin statistics from database
$total_umkm_res = $conn->query("SELECT COUNT(*) FROM umkm");
$total_umkm = $total_umkm_res ? $total_umkm_res->fetch_row()[0] : 0;

$total_users_res = $conn->query("SELECT COUNT(*) FROM users");
$total_users = $total_users_res ? $total_users_res->fetch_row()[0] : 0;

$total_visits_res = $conn->query("SELECT COUNT(*) FROM umkm_visits");
$total_visits = $total_visits_res ? $total_visits_res->fetch_row()[0] : 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Global CSS -->
    <link href="<?php echo APP_URL; ?>/css/main.css" rel="stylesheet">
    <!-- Admin CSS (must load LAST to override main.css) -->
    <link href="<?php echo APP_URL; ?>/css/admin.css" rel="stylesheet">
</head>

<body class="admin-body">
    <!-- Mobile Sidebar Overlay (must be OUTSIDE .admin-layout flex container) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="admin-layout">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>

        <div class="admin-main">
            <!-- Navbar -->
            <?php include 'includes/navbar.php'; ?>

            <!-- Content -->
            <div class="admin-content">
                <!-- Page Header -->
                <div class="page-header">
                    <div>
                        <h1>Dashboard</h1>
                        <p class="text-muted mb-0">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>
                    </div>
                    <div class="page-header-actions">
                        <a href="umkm/create.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add UMKM
                        </a>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-store"></i>
                        </div>
                        <p class="stat-label">Total UMKM</p>
                        <h2 class="stat-value"><?php echo $total_umkm; ?></h2>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <p class="stat-label">Total Users</p>
                        <h2 class="stat-value"><?php echo $total_users; ?></h2>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <p class="stat-label">Total Visits</p>
                        <h2 class="stat-value"><?php echo $total_visits; ?></h2>
                    </div>
                </div>

                <!-- Welcome Message -->
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle"></i>
                    <strong>Welcome to Admin Dashboard!</strong> Use the sidebar to manage UMKM and users. The database integration is coming next!
                </div>

                <!-- Quick Links -->
                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-store"></i> Manage UMKM
                                </h5>
                                <p class="card-text">Add, edit, or delete UMKM information</p>
                                <a href="umkm/list.php" class="btn btn-sm btn-primary">Go to UMKM</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <i class="fas fa-users"></i> Manage Users
                                </h5>
                                <p class="card-text">View and manage registered users</p>
                                <a href="users/list.php" class="btn btn-sm btn-primary">Go to Users</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Global JS -->
    <script src="<?php echo APP_URL; ?>/js/main.js"></script>
    <!-- Admin JS -->
    <script src="<?php echo APP_URL; ?>/js/admin.js"></script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Logout confirmation in sidebar
            const logoutLinks = document.querySelectorAll('a[href$="logout.php"]');
            logoutLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const redirectUrl = this.href;
                    Swal.fire({
                        title: 'Keluar Sekarang?',
                        text: 'Sesi admin Anda akan diakhiri.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="fas fa-sign-out-alt"></i> Ya, Logout',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = redirectUrl;
                        }
                    })
                });
            });
        });
    </script>
</body>

</html>