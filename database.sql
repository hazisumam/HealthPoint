
CREATE DATABASE IF NOT EXISTS rs_digital;
USE rs_digital;


CREATE TABLE pasien (
    id_pasien INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    alamat TEXT,
    hp VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE dokter (
    id_dokter INT AUTO_INCREMENT PRIMARY KEY,
    nama_dokter VARCHAR(100) NOT NULL,
    spesialis VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    gambar VARCHAR(255),
    hari_praktek VARCHAR(100)
) ENGINE=InnoDB;


CREATE TABLE booking_jadwal (
    id_booking INT AUTO_INCREMENT PRIMARY KEY,
    id_pasien INT NOT NULL,
    id_dokter INT NOT NULL,
    tanggal_periksa DATE NOT NULL,
    keluhan TEXT,
    status ENUM('Menunggu', 'Selesai', 'Batal') DEFAULT 'Menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
   
    CONSTRAINT fk_pasien FOREIGN KEY (id_pasien) 
        REFERENCES pasien(id_pasien) ON DELETE CASCADE,
    
   
    CONSTRAINT fk_dokter FOREIGN KEY (id_dokter) 
        REFERENCES dokter(id_dokter) ON DELETE CASCADE
) ENGINE=InnoDB;


INSERT INTO dokter (nama_dokter, spesialis) VALUES 
('dr. Ahmad Wijaya', 'Penyakit Dalam'),
('dr. Siti Aisyah', 'Kesehatan Anak'),
('dr. Budi Santoso', 'Kardiologi (Jantung)'),
('dr. Maya Lestari', 'Kandungan & Kebidanan');