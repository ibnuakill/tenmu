<?php
session_start();
require_once '../../config/paths.php';
require_once APP_CONFIG . '/config.php';
require_once APP_INCLUDES . '/auth.php';
require_once APP_ROOT . '/security.php';

requireAdmin();
generateCSRFToken();

$title = "Kelola Users - TenMu Admin";

// Fetch all Users
$user_list = [];
$stmt = $conn->query("SELECT id, username, role, created_at FROM users ORDER BY created_at DESC");
if ($stmt) {
    while ($row = $stmt->fetch_assoc()) {
        $user_list[] = $row;
    }
}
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
    <!-- Global CSS -->
    <link href="<?php echo APP_URL; ?>/css/main.css" rel="stylesheet">
    <!-- Admin CSS (loads last to override) -->
    <link href="<?php echo APP_URL; ?>/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="admin-layout">
        <!-- Sidebar -->
        <?php $page = 'users-list'; include '../includes/sidebar.php'; ?>

        <div class="admin-main">
            <!-- Navbar -->
            <?php include '../includes/navbar.php'; ?>

            <div class="admin-content">
                <div class="page-header mb-4">
                    <div>
                        <h1>Daftar Pengguna</h1>
                        <p class="text-muted mb-0">Semua akun yang terdaftar di aplikasi</p>
                    </div>
                </div>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <div class="table-card shadow-sm border-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Username</th>
                                        <th>Role</th>
                                        <th>Tgl Mendaftar</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($user_list) > 0): ?>
                                        <?php foreach ($user_list as $index => $u): ?>
                                            <tr>
                                                <td><?php echo $index + 1; ?></td>
                                                <td>
                                                    <i class="fas fa-user-circle fs-4 text-secondary me-2 align-middle"></i>
                                                    <strong><?php echo htmlspecialchars($u['username']); ?></strong>
                                                </td>
                                                <td>
                                                    <?php if($u['role'] === 'admin'): ?>
                                                        <span class="badge bg-danger"><i class="fas fa-crown"></i> Admin</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-primary">User</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        // Format Date softly
                                                        $ts = strtotime($u['created_at']);
                                                        echo ($ts) ? date('d M Y, H:i', $ts) : '-'; 
                                                    ?>
                                                </td>
                                                <td>
                                                    <div class="table-actions">
                                                        <?php if($u['id'] !== $_SESSION['user_id'] && $u['role'] !== 'admin'): ?>
                                                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete-user" data-id="<?php echo $u['id']; ?>" title="Blokir/Hapus Akses">
                                                            <i class="fas fa-user-times"></i> Hapus
                                                        </button>
                                                        <?php else: ?>
                                                            <span class="text-muted small">No Action</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data pendaftar.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Delete confirmation
            const deleteButtons = document.querySelectorAll('.btn-delete-user');
            deleteButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const url = 'delete.php?id=' + this.dataset.id + '&token=<?php echo $_SESSION['csrf_token']; ?>';
                    Swal.fire({
                        title: 'Hapus User Secara Permanen?',
                        text: "Mereka tidak akan bisa memposting rating/ulasan lagi!",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Blokir!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = url;
                        }
                    })
                });
            });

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
