<?php
session_start();
include "koneksi.php";

// Pastikan hanya user yang login yang bisa menghapus
if (!isset($_SESSION['id_pasien'])) {
    header("Location: login.php");
    exit;
}

$id_booking = $_GET['id'] ?? 0;
$id_pasien = $_SESSION['id_pasien'];

if ($id_booking > 0) {
    // Keamanan: Pastikan booking yang dihapus memang milik pasien yang sedang login
    $stmt = mysqli_prepare($conn, "DELETE FROM booking_jadwal WHERE id_booking = ? AND id_pasien = ?");
    mysqli_stmt_bind_param($stmt, "ii", $id_booking, $id_pasien);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Jadwal booking berhasil dibatalkan.";
    } else {
        $_SESSION['error'] = "Gagal menghapus jadwal.";
    }
    mysqli_stmt_close($stmt);
}

header("Location: halaman_booking.php");
exit;