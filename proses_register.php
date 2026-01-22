<?php
include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama     = trim($_POST['nama_lengkap']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    // Validasi input
    if (empty($nama) || empty($username) || empty($email) || empty($password)) {
        header("Location: register.php");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: register.php");
        exit;
    }

    // Cek apakah username atau email sudah terdaftar
    $stmt = $conn->prepare(
        "SELECT username FROM pasien WHERE username = ? OR email = ? LIMIT 1"
    );
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    // JIKA SUDAH TERDAFTAR → KE LOGIN
    if ($stmt->num_rows > 0) {
        header("Location: login.php");
        exit;
    }

    $stmt->close();

    // Hash password
    $password_hashed = password_hash($password, PASSWORD_DEFAULT);

    // Simpan data
    $stmt = $conn->prepare(
        "INSERT INTO pasien (nama_lengkap, username, email, password)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $nama, $username, $email, $password_hashed);

    if ($stmt->execute()) {
        // Berhasil daftar → login
        header("Location: login.php");
        exit;
    }

    $stmt->close();
    $conn->close();
}
?>
