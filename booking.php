<?php
session_start();
include "koneksi.php";

// Cek session pasien
if (!isset($_SESSION['id_pasien'])) {
    header("Location: login.php");
    exit;
}

// Ambil daftar dokter
$dokterQuery = mysqli_query($conn, "SELECT id_dokter, nama_dokter, spesialis FROM dokter ORDER BY nama_dokter ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Booking Dokter | HealthPoint</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary bg-gradient shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="fas fa-heartbeat me-1"></i>HealthPoint
        </a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="text-white small"><?= htmlspecialchars($_SESSION['nama']); ?></span>

            <!-- Tombol Lihat Bookingan muncul jika booking berhasil -->
            <?php if (isset($_SESSION['success'])): ?>
                <a href="halaman_booking.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-calendar-check me-1"></i>Lihat Bookingan
                </a>
            <?php endif; ?>

            <a href="index.php" class="btn btn-danger btn-sm">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h4 class="fw-bold mb-4">
        <i class="fas fa-calendar-check text-primary me-2"></i>
        Booking Dokter
    </h4>

    <!-- Alert sukses/error -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= $_SESSION['success']; unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?= $_SESSION['error']; unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Form Booking -->
    <div class="card shadow rounded-4 mx-auto mb-5" style="max-width:600px;">
        <div class="card-body">
            <form action="proses_booking.php" method="POST">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Dokter & Spesialis</label>
                    <select name="id_dokter" class="form-select" required>
                        <option value="">-- Pilih Dokter --</option>
                        <?php
                        $no = 1;
                        while ($d = mysqli_fetch_assoc($dokterQuery)) {
                            echo '<option value="' . $d['id_dokter'] . '">' .
                                 $no++ . '. ' . htmlspecialchars($d['nama_dokter']) .
                                 ' — ' . htmlspecialchars($d['spesialis']) .
                                 '</option>';
                        }
                        ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Pemeriksaan</label>
                    <input type="date" name="tanggal_periksa" class="form-control" required min="<?= date('Y-m-d'); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keluhan Pasien</label>
                    <textarea name="keluhan" class="form-control" rows="3" placeholder="Tuliskan keluhan Anda..."></textarea>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-50">
                        <i class="fas fa-check-circle me-1"></i>Booking Sekarang
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary w-50">Kembali</a>
                </div>
            </form>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
