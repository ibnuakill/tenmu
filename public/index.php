<?php
session_start();
require_once '../config/paths.php';
require_once APP_CONFIG . '/config.php';
require_once APP_INCLUDES . '/auth.php';
require_once APP_ROOT . '/security.php';

// Remove requireLogin to make page public
// requireLogin();
generateCSRFToken();

$title = "Tenmu - Tempat Nongkrongmu";
$page = 'index';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Global CSS -->
    <link href="<?php echo APP_URL; ?>/css/main.css" rel="stylesheet">
    <!-- Dashboard CSS -->
    <link href="<?php echo APP_URL; ?>/css/dashboard.css" rel="stylesheet">
</head>

<body class="d-flex flex-column">
    <?php include APP_INCLUDES . '/header.php'; ?>

    <main class="dashboard-container flex-grow-1">
        <div class="container dashboard-content">
            <div class="row mb-5">
                <div class="col-md-12">
                    <div class="dashboard-header">
                        <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
                            <h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>!</h2>
                        <?php else: ?>
                            <h2>Selamat Datang di TenMu!</h2>
                        <?php endif; ?>
                        <p>Temukan tempat nongkrong terbaik di sekitarmu.</p>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <!-- UMKM Cards will be populated here -->
                    <div class="umkm-grid" id="umkm-container">
                        <?php
                        // Fetch UMKMs from database
                        try {
                            $stmt = $conn->query("SELECT * FROM umkm WHERE status = 'active' ORDER BY created_at DESC");
                            if ($stmt && $stmt->num_rows > 0) {
                                while ($row = $stmt->fetch_assoc()) {
                                    $img_src = !empty($row['image_path']) ? APP_URL . '/' . htmlspecialchars($row['image_path']) : APP_URL . '/img/placeholder.jpg';
                                    ?>
                                    <div class="umkm-card">
                                        <img src="<?php echo $img_src; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>" class="umkm-image">
                                        <div class="umkm-card-body">
                                            <h5 class="umkm-name"><?php echo htmlspecialchars($row['name']); ?></h5>
                                            <p class="umkm-description"><?php echo htmlspecialchars(substr($row['description'], 0, 100)) . '...'; ?></p>
                                            
                                            <div class="umkm-buttons d-flex gap-2">
                                                <a href="umkm_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-outline-primary btn-sm flex-grow-1">
                                                    <i class="fas fa-star"></i> Detail & Rating
                                                </a>
                                                <a href="maps.php?lat=<?php echo $row['latitude']; ?>&lng=<?php echo $row['longitude']; ?>" class="btn btn-route btn-sm">
                                                    <i class="fas fa-route"></i> Rute
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            } else {
                                echo '<div class="col-12"><p class="text-center text-muted">Belum ada data UMKM yang terdaftar.</p></div>';
                            }
                        } catch (Exception $e) {
                            echo '<div class="alert alert-danger">Gagal memuat data UMKM.</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include APP_INCLUDES . '/footer.php'; ?>

    <!-- Global JS -->
    <script src="<?php echo APP_URL; ?>/js/main.js"></script>
</body>

</html>