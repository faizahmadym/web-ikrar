<?php
// Mulai sesi di setiap halaman untuk potensi fitur login di masa depan
session_start(); 
// Sertakan koneksi database, karena hampir semua halaman membutuhkannya
include 'config/database.php'; 
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- Ganti judul agar dinamis, kita akan set variabel $pageTitle di setiap halaman -->
  <title><?php echo $pageTitle ?? 'Dusun Karanganyar - Website Resmi'; ?></title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome -->
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  />
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body class="font-sans bg-gray-50">
    <!-- Header/Navbar -->
    <header class="bg-red-800 text-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <img src="assets/image/logo2.png" alt="Logo Dusun" class="h-12 w-auto">
                <h1 class="text-xl font-bold">DUSUN KARANGANYAR</h1>
            </div>
            <nav class="hidden md:flex space-x-6">
                <!-- Ganti link agar menunjuk ke file yang benar -->
                <a href="index.php" class="hover:text-blue-200 transition">Dashboard</a>
                <a href="index.php#profil" class="hover:text-blue-200 transition">Profil Dusun</a>
                <a href="berita.php" class="hover:text-blue-200 transition">Berita</a>
                <a href="galeri.php" class="hover:text-blue-200 transition">Galeri</a>
            </nav>
            <button class="md:hidden text-xl" id="mobile-menu-button">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <!-- Mobile Menu -->
        <div class="md:hidden hidden bg-gray-700 w-full py-2" id="mobile-menu">
            <div class="container mx-auto px-4 flex flex-col space-y-3">
                <a href="index.php" class="block py-2 hover:bg-green-600 px-2 rounded">Dashboard</a>
                <a href="index.php#profil" class="block py-2 hover:bg-green-600 px-2 rounded">Profil Dusun</a>
                <a href="berita.php" class="block py-2 hover:bg-green-600 px-2 rounded">Berita</a>
                <a href="galeri.php" class="block py-2 hover:bg-green-600 px-2 rounded">Galeri</a>
            </div>
        </div>
    </header>