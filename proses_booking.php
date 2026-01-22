<?php
session_start();
include "koneksi.php";

// Cek session pasien
if (!isset($_SESSION['id_pasien'])) {
    header("Location: login.php");
    exit;
}

// Ambil data dari form
$id_pasien = $_SESSION['id_pasien'];
$id_dokter = $_POST['id_dokter'] ?? '';
$tanggal_periksa = $_POST['tanggal_periksa'] ?? '';
$keluhan = $_POST['keluhan'] ?? '';

// Validasi input
if (empty($id_dokter) || empty($tanggal_periksa)) {
    $_SESSION['error'] = "Data belum lengkap!";
    header("Location: booking.php");
    exit;
}

// Cek tanggal tidak di masa lalu
if ($tanggal_periksa < date('Y-m-d')) {
    $_SESSION['error'] = "Tanggal pemeriksaan tidak boleh di masa lalu!";
    header("Location: booking.php");
    exit;
}

// Insert ke tabel booking_jadwal
$stmt = mysqli_prepare($conn, "INSERT INTO booking_jadwal (id_pasien, id_dokter, tanggal_periksa, keluhan) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "iiss", $id_pasien, $id_dokter, $tanggal_periksa, $keluhan);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] = "Booking berhasil dibuat!";
    header("Location: booking.php");
    exit;
} else {
    $_SESSION['error'] = "Terjadi kesalahan: " . mysqli_error($conn);
    header("Location: booking.php");
    exit;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
