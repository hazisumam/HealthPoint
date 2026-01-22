<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_pasien'])) {
    header("Location: login.php");
    exit;
}

$id_booking = $_POST['id_booking'] ?? 0;
$tanggal_periksa = $_POST['tanggal_periksa'] ?? '';
$keluhan = $_POST['keluhan'] ?? '';

if ($id_booking == 0 || empty($tanggal_periksa)) {
    $_SESSION['error'] = "Data tidak valid!";
    header("Location: halaman_booking.php");
    exit;
}

// Update booking
$stmt = mysqli_prepare($conn, "UPDATE booking_jadwal SET tanggal_periksa = ?, keluhan = ? WHERE id_booking = ? AND id_pasien = ?");
mysqli_stmt_bind_param($stmt, "ssii", $tanggal_periksa, $keluhan, $id_booking, $_SESSION['id_pasien']);
if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] = "Booking berhasil diperbarui!";
} else {
    $_SESSION['error'] = "Terjadi kesalahan: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: halaman_booking.php");
exit;
