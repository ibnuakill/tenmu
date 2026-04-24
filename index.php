<?php

/**
 * Application Entry Point
 * Redirect to appropriate page based on authentication status
 */

session_start();
require_once 'config/paths.php';
require_once APP_CONFIG . '/config.php';
require_once APP_INCLUDES . '/auth.php';

if (function_exists('isLoggedIn') && isLoggedIn() && function_exists('isAdmin') && isAdmin()) {
    // If user is admin, redirect to admin dashboard
    header('Location: ' . APP_URL . '/admin/');
} else {
    // Regular user or guest, redirect to user dashboard
    header('Location: ' . APP_URL . '/public/index.php');
}
exit;
?>
<div class="card card-custom h-100">
    <img src="img/jalanbaru1.jpg" class="card-img-top" alt="UMKM Jalan Baru">
    <div class="card-body d-flex flex-column">
        <h5 class="card-title">UMKM Jalan Baru</h5>
        <p class="card-text flex-grow-1">Nikmati Jajanan Sore di Jalan Baru.</p>
        <a href="maps.php?lat=-6.734842&lng=108.49833" class="btn btn-primary mt-auto">Lihat Rute</a>
    </div>
</div>
</div>
</div>
</div>

<?php include "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>