<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Website Kesehatan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top"
     style="background: linear-gradient(90deg, #0d47a1, #1565c0, #1e88e5);">

    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            <i class="fas fa-heartbeat me-2"></i>HealthPoint
        </a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-2">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-outline-light btn-sm px-3" href="login.php">Sign In</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-light btn-sm px-3 text-primary fw-semibold" href="register.php">
                        Sign Up
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- HERO -->
<header class="header d-flex align-items-center">
    <div class="container">
        <div class="header-content text-white">
            <h1 class="display-4 fw-bold">
                Selamat Datang di Website Kesehatan
            </h1>
            <p class="lead">
                Booking dokter, konsultasi kesehatan, dan informasi medis terpercaya
            </p>
        </div>
    </div>
    
</header>


<!-- ABOUT -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="mb-4">Tentang Kami</h2>
                <p>
    Website Kesehatan menyajikan informasi lengkap mengenai berbagai layanan
    kesehatan yang tersedia, mulai dari konsultasi medis, booking dokter,
    hingga edukasi kesehatan untuk masyarakat.
    <br><br>
    Website ini juga menyediakan layanan pemesanan dan konsultasi online
    yang aman, mudah, dan cepat, guna mendukung peningkatan kualitas
    kesehatan dan kesejahteraan masyarakat.
</p>

            </div>

            <div class="col-md-6 text-center">
                <img src="img/backgrund.jpg" class="img-fluid rounded w-75" alt="Wisata Sembalun">
            </div>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-white text-center py-4"
        style="background: linear-gradient(90deg, #0d47a1, #1565c0);">

    
        <p class="mb-0">&copy; 2026 Website Kesehatan</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
