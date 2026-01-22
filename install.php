<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "db_kesehatan";

/* ==========================
   1. KONEKSI MYSQL
========================== */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

/* ==========================
   2. BUAT DATABASE
========================== */
$conn->query("
    CREATE DATABASE IF NOT EXISTS $dbname
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci
");

$conn->select_db($dbname);
echo "✅ Database <b>$dbname</b> siap.<br>";

/* ==========================
   3. BUAT TABEL
========================== */

$queries = [

"pasien" => "
CREATE TABLE IF NOT EXISTS pasien (
    id_pasien INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    alamat TEXT,
    hp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
",

"dokter" => "
CREATE TABLE IF NOT EXISTS dokter (
    id_dokter INT AUTO_INCREMENT PRIMARY KEY,
    nama_dokter VARCHAR(100) NOT NULL,
    spesialis VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    hari_praktek VARCHAR(100)
) ENGINE=InnoDB;
",

"booking_jadwal" => "
CREATE TABLE IF NOT EXISTS booking_jadwal (
    id_booking INT AUTO_INCREMENT PRIMARY KEY,
    id_pasien INT NOT NULL,
    id_dokter INT NOT NULL,
    tanggal_periksa DATE NOT NULL,
    keluhan TEXT,
    status ENUM('Menunggu','Selesai','Batal') DEFAULT 'Menunggu',
    CONSTRAINT fk_pasien FOREIGN KEY (id_pasien)
        REFERENCES pasien(id_pasien) ON DELETE CASCADE,
    CONSTRAINT fk_dokter FOREIGN KEY (id_dokter)
        REFERENCES dokter(id_dokter) ON DELETE CASCADE
) ENGINE=InnoDB;
"
];

foreach ($queries as $nama => $sql) {
    $conn->query($sql);
    echo "✅ Tabel <b>$nama</b> siap.<br>";
}

/* ==========================
   4. DATA CONTOH (OPSIONAL)
========================== */
$password_admin = password_hash("admin123", PASSWORD_DEFAULT);

$conn->query("
INSERT IGNORE INTO pasien (nama_lengkap, username, email, password)
VALUES ('Admin Sistem', 'admin', 'admin@kesehatan.com', '$password_admin')
");

echo "✅ User admin dibuat (username: admin | password: admin123)<br>";

$conn->close();

echo "<hr><b>INSTALASI SELESAI</b><br>";
echo "⚠️ Demi keamanan, HAPUS file <b>install.php</b>";
?>
