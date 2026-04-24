<?php
session_start();
require_once '../../config/paths.php';
require_once APP_CONFIG . '/config.php';
require_once APP_INCLUDES . '/auth.php';
require_once APP_ROOT . '/security.php';

requireAdmin();
generateCSRFToken();

$title = "Kelola UMKM - TenMu Admin";

// Fetch all UMKM
$umkm_list = [];
$stmt = $conn->query("SELECT * FROM umkm ORDER BY created_at DESC");
if ($stmt) {
    while ($row = $stmt->fetch_assoc()) {
        $umkm_list[] = $row;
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
        <?php $page = 'umkm-list'; include '../includes/sidebar.php'; ?>

        <div class="admin-main">
            <!-- Navbar -->
            <?php include '../includes/navbar.php'; ?>

            <!-- Content -->
            <div class="admin-content">
                <div class="page-header">
                    <div>
                        <h1>Kelola UMKM</h1>
                    </div>
                    <div class="page-header-actions">
                        <a href="create.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah UMKM
                        </a>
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

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($umkm_list) > 0): ?>
                                    <?php foreach ($umkm_list as $index => $u): ?>
                                        <tr>
                                            <td><?php echo $index + 1; ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <?php $img = !empty($u['image_path']) ? APP_URL . '/' . $u['image_path'] : APP_URL . '/img/placeholder.jpg'; ?>
                                                    <img src="<?php echo $img; ?>" width="50" height="50" class="rounded object-fit-cover me-3" alt="Image">
                                                    <strong><?php echo htmlspecialchars($u['name']); ?></strong>
                                                </div>
                                            </td>
                                            <td><?php echo htmlspecialchars($u['category'] ?? '-'); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $u['status'] == 'active' ? 'success' : 'secondary'; ?>">
                                                    <?php echo ucfirst($u['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="table-actions">
                                                    <a href="../../public/umkm_detail.php?id=<?php echo $u['id']; ?>" target="_blank" class="btn btn-sm btn-info text-white" title="View"><i class="fas fa-eye"></i></a>
                                                    <a href="edit.php?id=<?php echo $u['id']; ?>" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                                    <button type="button" class="btn btn-sm btn-danger btn-delete-umkm" data-id="<?php echo $u['id']; ?>" title="Delete"><i class="fas fa-trash"></i></button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data UMKM.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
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
            const deleteButtons = document.querySelectorAll('.btn-delete-umkm');
            deleteButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const url = 'delete.php?id=' + this.dataset.id + '&token=<?php echo $_SESSION['csrf_token']; ?>';
                    Swal.fire({
                        title: 'Hapus UMKM ini?',
                        text: "Data beserta fotonya tidak dapat dikembalikan!",
                        icon: 'error',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Hapus!',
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
                        text: 'Sesi admin akan diakhiri.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Ya, Logout',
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
