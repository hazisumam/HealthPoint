<?php
session_start();
include "koneksi.php";

// Cek session pasien
if (!isset($_SESSION['id_pasien'])) {
    header("Location: login.php");
    exit;
}

$id_pasien = $_SESSION['id_pasien'];

// Ambil booking pasien
$bookingQuery = mysqli_query($conn, "SELECT b.id_booking, d.nama_dokter, d.spesialis, b.tanggal_periksa, b.keluhan, b.status 
                                    FROM booking_jadwal b 
                                    JOIN dokter d ON b.id_dokter = d.id_dokter 
                                    WHERE b.id_pasien = $id_pasien
                                    ORDER BY b.created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Booking | HealthPoint</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary bg-gradient shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="fas fa-heartbeat me-1"></i>HealthPoint
        </a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="text-white small"><?= htmlspecialchars($_SESSION['nama']); ?></span>
            <a href="index.php" class="btn btn-danger btn-sm">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h4 class="fw-bold mb-4">
        <i class="fas fa-list-check text-primary me-2"></i>
        Riwayat Booking Anda
    </h4>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>#</th>
                    <th>Dokter</th>
                    <th>Spesialis</th>
                    <th>Tanggal</th>
                    <th>Keluhan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (mysqli_num_rows($bookingQuery) > 0) {
                    $no = 1;
                    while ($b = mysqli_fetch_assoc($bookingQuery)) {
                        echo '<tr>
                            <td class="text-center">' . $no++ . '</td>
                            <td>' . htmlspecialchars($b['nama_dokter']) . '</td>
                            <td>' . htmlspecialchars($b['spesialis']) . '</td>
                            <td>' . htmlspecialchars($b['tanggal_periksa']) . '</td>
                            <td>' . htmlspecialchars($b['keluhan']) . '</td>
                            <td>' . htmlspecialchars($b['status']) . '</td>
                            <td class="text-center">
                                <!-- Tombol Edit -->
                                <button class="btn btn-sm btn-warning me-1" data-bs-toggle="modal" data-bs-target="#editModal' . $b['id_booking'] . '">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <!-- Tombol Hapus -->
                                <a href="hapus_booking.php?id=' . $b['id_booking'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin ingin menghapus booking ini?\');">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>';

                        // Modal Edit
                        echo '
                        <div class="modal fade" id="editModal' . $b['id_booking'] . '" tabindex="-1" aria-labelledby="editModalLabel' . $b['id_booking'] . '" aria-hidden="true">
                          <div class="modal-dialog">
                            <div class="modal-content">
                              <form action="ubah_booking.php" method="POST">
                                <div class="modal-header">
                                  <h5 class="modal-title" id="editModalLabel' . $b['id_booking'] . '">Ubah Booking</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                  <input type="hidden" name="id_booking" value="' . $b['id_booking'] . '">
                                  <div class="mb-3">
                                    <label class="form-label">Tanggal Pemeriksaan</label>
                                    <input type="date" name="tanggal_periksa" class="form-control" value="' . $b['tanggal_periksa'] . '" required min="' . date('Y-m-d') . '">
                                  </div>
                                  <div class="mb-3">
                                    <label class="form-label">Keluhan</label>
                                    <textarea name="keluhan" class="form-control" rows="3">' . htmlspecialchars($b['keluhan']) . '</textarea>
                                  </div>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                  <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                              </form>
                            </div>
                          </div>
                        </div>';
                    }
                } else {
                    echo '<tr><td colspan="7" class="text-center">Belum ada booking</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>

    <a href="booking.php" class="btn btn-primary mt-3"><i class="fas fa-plus-circle me-1"></i>Booking Baru</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
