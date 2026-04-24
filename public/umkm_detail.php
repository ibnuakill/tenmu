<?php
session_start();
require_once '../config/paths.php';
require_once APP_CONFIG . '/config.php';
require_once APP_INCLUDES . '/auth.php';
require_once APP_ROOT . '/security.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    header('Location: index.php');
    exit;
}

// Fetch UMKM data
$stmt = $conn->prepare("SELECT * FROM umkm WHERE id = ?");
if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $umkm = $result->fetch_assoc();
    $stmt->close();
}

if (!$umkm) {
    header('Location: index.php');
    exit;
}

// Log visit to umkm_visits
$v_user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$visit_stmt = $conn->prepare("INSERT INTO umkm_visits (umkm_id, user_id, visited_at) VALUES (?, ?, NOW())");
if ($visit_stmt) {
    $visit_stmt->bind_param("ii", $id, $v_user_id);
    $visit_stmt->execute();
    $visit_stmt->close();
}

// Handle Rating Submission
$successMsg = '';
$errorMsg = '';
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_rating'])) {
    if (!function_exists('isLoggedIn') || !isLoggedIn()) {
        header('Location: login.php');
        exit;
    }

    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $errorMsg = "Request tidak valid.";
    } else {
        $rating = (int)$_POST['rating'];
        $review = sanitizeInput($_POST['review']);
        $user_id = $_SESSION['user_id'];

        if ($rating < 1 || $rating > 5) {
            $errorMsg = "Rating tidak valid.";
        } else {
            // Check if user already rated
            $stmt = $conn->prepare("SELECT id FROM umkm_ratings WHERE umkm_id = ? AND user_id = ?");
            $stmt->bind_param("ii", $id, $user_id);
            $stmt->execute();
            if ($stmt->get_result()->num_rows > 0) {
                // Update
                $stmt->close();
                $stmt = $conn->prepare("UPDATE umkm_ratings SET rating = ?, review = ? WHERE umkm_id = ? AND user_id = ?");
                $stmt->bind_param("isii", $rating, $review, $id, $user_id);
            } else {
                // Insert
                $stmt->close();
                $stmt = $conn->prepare("INSERT INTO umkm_ratings (umkm_id, user_id, rating, review) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiis", $id, $user_id, $rating, $review);
            }
            if ($stmt->execute()) {
                $successMsg = "Terima kasih atas ulasan Anda!";
            } else {
                $errorMsg = "Gagal menyimpan ulasan.";
            }
            $stmt->close();
        }
    }
}

// Fetch ratings and average
$avgRating = 0;
$totalRatings = 0;
$stmt = $conn->prepare("SELECT AVG(rating) as avg, COUNT(*) as count FROM umkm_ratings WHERE umkm_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
if ($res) {
    $avgRating = round($res['avg'] ?? 0, 1);
    $totalRatings = $res['count'] ?? 0;
}
$stmt->close();

$title = $umkm['name'] . " - TenMu";
generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($title); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Global CSS -->
    <link href="<?php echo APP_URL; ?>/css/main.css" rel="stylesheet">
    <style>
        .rating-stars { color: #ffc107; }
    </style>
</head>
<body class="d-flex flex-column" style="min-height: 100vh;">

<?php include APP_INCLUDES . '/header.php'; ?>

<main class="flex-grow-1 py-5">
    <div class="container">
        
        <?php if($successMsg): ?>
            <div class="alert alert-success"><?php echo $successMsg; ?></div>
        <?php endif; ?>
        <?php if($errorMsg): ?>
            <div class="alert alert-danger"><?php echo $errorMsg; ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6 mb-4">
                <?php $img_src = !empty($umkm['image_path']) ? APP_URL . '/' . htmlspecialchars($umkm['image_path']) : APP_URL . '/img/placeholder.jpg'; ?>
                <img src="<?php echo $img_src; ?>" class="img-fluid rounded shadow-sm w-100" style="object-fit: cover; max-height: 400px;" alt="<?php echo htmlspecialchars($umkm['name']); ?>">
            </div>
            <div class="col-md-6">
                <h1 class="fw-bold mb-2"><?php echo htmlspecialchars($umkm['name']); ?></h1>
                <div class="mb-3">
                    <span class="badge bg-secondary"><?php echo htmlspecialchars($umkm['category'] ?? 'Umum'); ?></span>
                    <span class="ms-2 rating-stars">
                        <?php
                            $fullStars = floor($avgRating);
                            for ($i = 0; $i < $fullStars; $i++) echo '<i class="fas fa-star"></i>';
                            if ($avgRating - $fullStars >= 0.5) echo '<i class="fas fa-star-half-alt"></i>';
                        ?>
                        <span class="text-dark fw-bold ms-1"><?php echo $avgRating; ?></span>
                        <span class="text-muted small">(<?php echo $totalRatings; ?> ulasan)</span>
                    </span>
                </div>
                <p class="text-muted"><?php echo nl2br(htmlspecialchars($umkm['description'])); ?></p>
                <div class="mt-4">
                    <a href="maps.php?lat=<?php echo $umkm['latitude']; ?>&lng=<?php echo $umkm['longitude']; ?>" class="btn btn-primary">
                        <i class="fas fa-route"></i> Tampilkan Rute
                    </a>
                </div>
            </div>
        </div>

        <hr class="my-5">

        <div class="row">
            <!-- Review List -->
            <div class="col-md-7 mb-4">
                <h3 class="fw-bold mb-4">Ulasan Pengunjung</h3>
                <?php
                $stmt = $conn->prepare("SELECT r.*, u.username FROM umkm_ratings r JOIN users u ON r.user_id = u.id WHERE r.umkm_id = ? ORDER BY r.created_at DESC");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $reviews = $stmt->get_result();
                if ($reviews->num_rows > 0) {
                    while ($rv = $reviews->fetch_assoc()) {
                        ?>
                        <div class="card mb-3 shadow-sm border-0">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold mb-0"><i class="fas fa-user-circle text-muted me-2"></i> <?php echo htmlspecialchars($rv['username']); ?></h6>
                                    <small class="text-muted"><?php echo date('d M Y', strtotime($rv['created_at'])); ?></small>
                                </div>
                                <div class="rating-stars mb-2">
                                    <?php for($i=1; $i<=5; $i++) {
                                        echo ($i <= $rv['rating']) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>';
                                    } ?>
                                </div>
                                <p class="card-text text-muted"><?php echo nl2br(htmlspecialchars($rv['review'])); ?></p>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<p class="text-muted">Belum ada ulasan.</p>';
                }
                $stmt->close();
                ?>
            </div>

            <!-- Write Review Form -->
            <div class="col-md-5">
                <div class="card shadow border-0 text-dark">
                    <div class="card-body p-4 text-start">
                        <h4 class="fw-bold mb-3">Tulis Ulasan</h4>
                        <?php if (function_exists('isLoggedIn') && isLoggedIn()): ?>
                            <form method="POST">
                                <?php echo csrfField(); ?>
                                <input type="hidden" name="submit_rating" value="1">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Rating Anda</label>
                                    <select name="rating" class="form-select" required>
                                        <option value="5">5 Bintang - Sangat Bagus</option>
                                        <option value="4">4 Bintang - Bagus</option>
                                        <option value="3">3 Bintang - Cukup</option>
                                        <option value="2">2 Bintang - Kurang</option>
                                        <option value="1">1 Bintang - Sangat Kurang</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Komentar & Ulasan</label>
                                    <textarea name="review" rows="4" class="form-control" placeholder="Tuliskan pengalaman Anda..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Kirim Ulasan</button>
                            </form>
                        <?php else: ?>
                            <div class="alert alert-warning text-center border-warning">
                                Anda harus <a href="login.php" class="alert-link">Login</a> untuk memberikan ulasan.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>

<?php include APP_INCLUDES . '/footer.php'; ?>

</body>
</html>
