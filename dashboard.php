<?php
session_start();
if (!isset($_SESSION['id_pasien'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | KesehatanKu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary bg-gradient shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <i class="fas fa-heartbeat me-1"></i>HealthPoint
        </a>

        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="text-white small">
                <?= htmlspecialchars($_SESSION['nama']); ?>
            </span>
            <!-- Tombol Booking diubah menjadi Lihat Booking -->
            <a href="halaman_booking.php" class="btn btn-outline-light btn-sm">
                <i class="fas fa-calendar-check me-1"></i>Lihat Booking
            </a>
            <a href="index.php" class="btn btn-danger btn-sm">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-5">
    <h3 class="fw-bold mb-4">Dashboard Pasien</h3>

    <div class="row g-4">

        <!-- MENU BOOKING -->
        <div class="col-md-4">
            <div class="card shadow rounded-4 h-100">
                <div class="card-body">
                    <h5 class="fw-bold">
                        <i class="fas fa-calendar-plus text-primary me-2"></i>
                        Booking Dokter
                    </h5>
                    <p>
                        Untuk melihat daftar booking Anda atau membuat janji baru, silakan klik tombol di bawah.
                    </p>
                    <a href="halaman_booking.php" class="btn btn-primary btn-sm">
                        Lihat Booking
                    </a>
                </div>
            </div>
        </div>

        <!-- DAFTAR DOKTER -->
        <div class="col-md-8">
            <div class="card shadow rounded-4 h-100">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">
                        <i class="fas fa-user-md text-success me-2"></i>
                        Daftar Dokter
                    </h5>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-primary text-center">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Dokter</th>
                                    <th>Spesialis</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">1</td>
                                    <td>dr. Ahmad Wijaya</td>
                                    <td>Penyakit Dalam</td>
                                </tr>
                                <tr>
                                    <td class="text-center">2</td>
                                    <td>dr. Siti Aisyah</td>
                                    <td>Kesehatan Anak</td>
                                </tr>
                                <tr>
                                    <td class="text-center">3</td>
                                    <td>dr. Budi Santoso</td>
                                    <td>Kardiologi (Jantung)</td>
                                </tr>
                                <tr>
                                    <td class="text-center">4</td>
                                    <td>dr. Maya Lestari</td>
                                    <td>Kandungan & Kebidanan</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <small class="text-muted">
                        * Untuk membuat janji temu, silakan gunakan menu <b>Lihat Booking</b>.
                    </small>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
