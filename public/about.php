<?php
session_start();
require_once '../config/paths.php';
require_once APP_CONFIG . '/config.php';
require_once APP_INCLUDES . '/auth.php';
require_once APP_ROOT . '/security.php';

// Check authentication
// requireLogin();

// Generate CSRF token
generateCSRFToken();

$title = "About - Tenmu";
$page = 'about';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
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

    <style>
        .about-header {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('<?php echo APP_URL; ?>/img/background.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 30px;
            font-weight: 600;
        }

        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: #0d6efd;
        }

        .feature-box {
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            height: 100%;
            transition: 0.3s;
        }

        .feature-box:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            font-size: 2.5rem;
            color: #0d6efd;
            margin-bottom: 20px;
        }
    </style>
</head>

<body class="d-flex flex-column">
    <?php include APP_INCLUDES . '/header.php'; ?>

    <main class="flex-grow-1">
        <header class="about-header">
            <div class="container">
                <h1 class="display-4 fw-bold">Tentang Tenmu</h1>
                <p class="lead">Mendukung UMKM Lokal, Menciptakan Ruang Temu yang Hangat.</p>
            </div>
        </header>

        <div class="container my-5">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6">
                    <h2 class="section-title">Visi Kami</h2>
                    <p><strong>Tenmu (Tempat Nongkrongmu)</strong> hadir sebagai wadah informasi bagi kamu yang mencari tempat bersantai sekaligus ingin mendukung roda ekonomi lokal. Kami percaya bahwa tempat nongkrong terbaik tidak selalu berasal dari brand besar, tapi dari semangat para pelaku <strong>UMKM</strong>.</p>
                    <p>Dari kedai kopi pinggir jalan hingga sentra jajanan sore, Tenmu membantu memetakan rute menuju kebahagiaan kecil di setiap sudut kota.</p>
                </div>
                <div class="col-lg-6">
                    <img src="<?php echo APP_URL; ?>/img/jalanbaru1.jpg" class="img-fluid rounded-4 shadow" alt="UMKM Lokal">
                </div>
            </div>

            <hr class="my-5">

            <div class="row text-center mb-5">
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="icon-box">
                            <i class="fas fa-map-location-dot"></i>
                        </div>
                        <h5 class="fw-bold">Petakan Lokasi</h5>
                        <p class="text-muted">Temukan UMKM favorit dengan peta interaktif yang akurat dan real-time.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="icon-box">
                            <i class="fas fa-route"></i>
                        </div>
                        <h5 class="fw-bold">Rute Navigasi</h5>
                        <p class="text-muted">Dapatkan rute terbaik dari lokasi Anda ke tempat tujuan dengan mudah.</p>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-box">
                        <div class="icon-box">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h5 class="fw-bold">Dukung UMKM</h5>
                        <p class="text-muted">Bersama-sama mendukung pertumbuhan bisnis lokal dan ekonomi masyarakat.</p>
                    </div>
                </div>
            </div>

            <hr class="my-5">

            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <h2 class="section-title text-center">Misi Kami</h2>
                    <p class="text-center mb-4">
                        Kami berkomitmen untuk memberdayakan UMKM lokal dengan memberikan platform yang memudahkan konsumen menemukan dan mengakses produk serta layanan berkualitas. Melalui teknologi mapping dan routing, kami membangun ekosistem bisnis yang sehat dan berkelanjutan.
                    </p>
                </div>
            </div>
        </div>
    </main>

    <?php include APP_INCLUDES . '/footer.php'; ?>

    <!-- Global JS -->
    <script src="<?php echo APP_URL; ?>/js/main.js"></script>
</body>

</html>