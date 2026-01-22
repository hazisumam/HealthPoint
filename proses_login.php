<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM pasien WHERE username='$username'");
$data = mysqli_fetch_assoc($query);

if ($data && password_verify($password, $data['password'])) {
    $_SESSION['id_pasien'] = $data['id_pasien'];
    $_SESSION['nama'] = $data['nama_lengkap'];
    header("Location: dashboard.php");
} else {
    echo "Login gagal";
}
?>
