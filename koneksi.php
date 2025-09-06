<?php

// Detail koneksi database
$host = 'localhost';    // Biasanya 'localhost' jika database di komputer yang sama
$db   = 'ml_database'; // Nama database yang sudah kita buat
$user = 'root';         // Username default untuk XAMPP/MariaDB
$pass = '';             // Password default untuk XAMPP/MariaDB (biasanya kosong)

// Set DSN (Data Source Name)
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

// Set options untuk PDO
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Mode error untuk menampilkan exception
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Mode fetch default (hasil sebagai array asosiatif)
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Menonaktifkan emulasi prepared statements untuk keamanan
];

// Blok Try-Catch untuk menangani error koneksi
try {
    // Membuat instance PDO (objek koneksi)
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Jika koneksi gagal, tampilkan pesan error dan hentikan skrip
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// Jika berhasil, variabel $pdo akan siap digunakan di seluruh proyek.
?>