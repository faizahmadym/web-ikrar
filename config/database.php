<?php

$host = 'localhost'; // Server database biasanya localhost
$db   = 'dusun_karanganyar_db'; // Nama database yang sudah Anda buat
$user = 'root'; // Username default XAMPP untuk MySQL
$pass = ''; // Password default XAMPP untuk MySQL (kosong)
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Laporkan kesalahan sebagai exceptions
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Ambil hasil sebagai array asosiatif
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Menonaktifkan emulasi prepared statements (keamanan)
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    // echo "Koneksi database berhasil!"; // Anda bisa mengaktifkan ini untuk tes koneksi
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}

// $pdo sekarang adalah objek koneksi database yang bisa Anda gunakan