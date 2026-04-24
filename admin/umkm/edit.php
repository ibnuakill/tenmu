<?php
session_start();
require_once '../../config/paths.php';
require_once APP_CONFIG . '/config.php';
require_once APP_INCLUDES . '/auth.php';
require_once APP_ROOT . '/security.php';

requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header("Location: list.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $error = "Token CSRF tidak valid.";
    } else {
        $name = sanitizeInput($_POST['name']);
        $category = sanitizeInput($_POST['category']);
        $description = sanitizeInput($_POST['description']);
        $latitude = (float)$_POST['latitude'];
        $longitude = (float)$_POST['longitude'];
        $status = $_POST['status'] == 'inactive' ? 'inactive' : 'active';
        
        $image_path = sanitizeInput($_POST['current_image'] ?? '');
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['image']['tmp_name'];
            $fileName = basename($_FILES['image']['name']);
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            if (!in_array($fileExt, ['jpg', 'jpeg', 'png', 'gif'])) {
                $error = "Ekstensi gambar tidak valid.";
            } else if ($_FILES['image']['size'] > MAX_UPLOAD_SIZE) {
                $error = "Ukuran gambar terlalu besar.";
            } else {
                $newFileName = uniqid('umkm_') . '.' . $fileExt;
                $destDir = UPLOAD_DIR;
                if (!is_dir($destDir)) {
                    mkdir($destDir, 0777, true);
                }
                $destPath = $destDir . $newFileName;
                
                if (move_uploaded_file($fileTmp, $destPath)) {
                    if (!empty($image_path) && file_exists(APP_ROOT . '/' . $image_path)) {
                        unlink(APP_ROOT . '/' . $image_path);
                    }
                    $image_path = 'img/uploads/' . $newFileName;
                } else {
                    $error = "Gagal mengupload gambar.";
                }
            }
        }

        if (!$error) {
            $stmt = $conn->prepare("UPDATE umkm SET name=?, category=?, description=?, latitude=?, longitude=?, status=?, image_path=? WHERE id=?");
            if ($stmt) {
                $stmt->bind_param("sssdsssi", $name, $category, $description, $latitude, $longitude, $status, $image_path, $id);
                if ($stmt->execute()) {
                    $_SESSION['success'] = "UMKM berhasil diperbarui.";
                    header("Location: list.php");
                    exit;
                } else {
                    $error = "Gagal menyimpan: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $error = "Prepare failed: " . $conn->error;
            }
        }
    }
}

// Fetch existing data
$stmt = $conn->prepare("SELECT * FROM umkm WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$umkm = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$umkm) {
    header("Location: list.php");
    exit;
}

generateCSRFToken();
$title = "Edit UMKM - TenMu Admin";
$page = 'umkm-list';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="<?php echo APP_URL; ?>/css/main.css" rel="stylesheet">
    <link href="<?php echo APP_URL; ?>/css/admin.css" rel="stylesheet">
</head>
<body class="admin-body">
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <div class="admin-layout">
        <!-- Sidebar -->
        <?php include '../includes/sidebar.php'; ?>

        <div class="admin-main">
            <!-- Navbar -->
            <?php include '../includes/navbar.php'; ?>

            <div class="admin-content">
                <div class="page-header">
                    <div>
                        <h1>Edit UMKM</h1>
                        <p class="text-muted mb-0">Ubah data UMKM yang sudah ada</p>
                    </div>
                    <div class="page-header-actions">
                        <a href="list.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger mb-3">
                        <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <div class="form-card">
                    <form method="POST" enctype="multipart/form-data">
                        <?php echo csrfField(); ?>
                        <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($umkm['image_path'] ?? ''); ?>">

                        <div class="mb-3">
                            <label class="form-label">Nama Tempat <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required value="<?php echo htmlspecialchars($umkm['name']); ?>">
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori</label>
                                <input type="text" name="category" class="form-control" value="<?php echo htmlspecialchars($umkm['category'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" <?php echo $umkm['status'] == 'active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="inactive" <?php echo $umkm['status'] == 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($umkm['description'] ?? ''); ?></textarea>
                        </div>

                        <!-- Google Maps Link Extractor -->
                        <div class="row align-items-end mb-4 bg-light p-3 rounded border mx-0 shadow-sm">
                            <div class="col-md-9 mb-2 mb-md-0">
                                <label class="form-label text-primary fw-bold"><i class="fas fa-map-marked-alt"></i> Deteksi Cepat via Link Google Maps</label>
                                <input type="text" id="gmapsUrl" class="form-control" placeholder="Paste link di sini (contoh: https://maps.app.goo.gl/...)">
                            </div>
                            <div class="col-md-3">
                                <button type="button" id="btnExtract" class="btn btn-outline-primary w-100">Ekstrak Koordinat</button>
                            </div>
                            <div class="col-12 mt-2">
                                <small id="extractStatus" class="fw-medium"></small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Latitude <span class="text-danger">*</span></label>
                                <input type="number" step="any" name="latitude" class="form-control" required value="<?php echo htmlspecialchars($umkm['latitude']); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Longitude <span class="text-danger">*</span></label>
                                <input type="number" step="any" name="longitude" class="form-control" required value="<?php echo htmlspecialchars($umkm['longitude']); ?>">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Ubah Foto Tempat (Biarkan kosong jika tidak diubah)</label>
                            <?php if(!empty($umkm['image_path'])): ?>
                                <div class="mb-2">
                                    <img src="<?php echo APP_URL . '/' . $umkm['image_path']; ?>" width="100" class="rounded object-fit-cover shadow-sm" alt="Foto saat ini">
                                    <small class="d-block text-muted mt-1">Foto saat ini</small>
                                </div>
                            <?php endif; ?>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <button type="submit" class="btn btn-warning w-100 fw-bold mt-2">
                            <i class="fas fa-save"></i> Update Data UMKM
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Google Maps extractor
        document.getElementById('btnExtract').addEventListener('click', function() {
            var urlInfo = document.getElementById('gmapsUrl').value.trim();
            var statusText = document.getElementById('extractStatus');
            if(!urlInfo) {
                statusText.innerHTML = '<span class="text-danger">Masukkan link Google Maps terlebih dahulu!</span>';
                return;
            }
            statusText.innerHTML = '<span class="text-info"><i class="fas fa-spinner fa-spin"></i> Memproses...</span>';
            var formData = new FormData();
            formData.append('url', urlInfo);
            fetch('extract_gmaps.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if(data.success) {
                    document.querySelector('input[name="latitude"]').value = data.lat;
                    document.querySelector('input[name="longitude"]').value = data.lng;
                    statusText.innerHTML = '<span class="text-success"><i class="fas fa-check-circle"></i> Koordinat berhasil diisi!</span>';
                } else {
                    statusText.innerHTML = '<span class="text-danger"><i class="fas fa-exclamation-triangle"></i> ' + data.message + '</span>';
                }
            });
        });

        // Logout confirmation
        document.querySelectorAll('a[href$="logout.php"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const url = this.href;
                Swal.fire({
                    title: 'Keluar Sekarang?',
                    text: 'Sesi admin Anda akan diakhiri.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal'
                }).then(r => { if(r.isConfirmed) window.location.href = url; });
            });
        });
    </script>
</body>
</html>
