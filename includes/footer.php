<!-- Footer -->
<footer class="footer mt-auto">
    <div class="container">
        <div class="row py-4">
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">TenMu</h5>
                <p class="text-white-50 small">Tempat Nongkrongmu - Mendukung UMKM Lokal</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Quick Links</h5>
                <ul class="list-unstyled small">
                    <li><a href="<?php echo APP_URL; ?>/public/index.php" class="text-white-50 text-decoration-none">Home</a></li>
                    <li><a href="<?php echo APP_URL; ?>/public/maps.php" class="text-white-50 text-decoration-none">Explore Maps</a></li>
                    <li><a href="<?php echo APP_URL; ?>/public/about.php" class="text-white-50 text-decoration-none">About Us</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h5 class="fw-bold">Follow Us</h5>
                <div class="social-icons">
                    <a href="#" class="text-white-50 text-decoration-none me-2"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white-50 text-decoration-none me-2"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white-50 text-decoration-none"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
        </div>
        <hr class="my-3">
        <div class="text-center text-white-50 small">
            <p>&copy; <?php echo date('Y'); ?> TenMu. All rights reserved. | Tempat Nongkrongmu untuk UMKM Lokal</p>
        </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Global JS -->
<script src="<?php echo APP_URL; ?>/js/main.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Intercept all logout links
        const logoutLinks = document.querySelectorAll('a[href$="logout.php"]');
        logoutLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const redirectUrl = this.href;
                Swal.fire({
                    title: 'Keluar Sekarang?',
                    text: 'Sesi anda akan diakhiri.',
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