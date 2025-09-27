<?php
// Sertakan file koneksi database di bagian paling atas
include 'config/database.php';

// --- LOGIKA PENGAMBILAN DATA ---
// Ambil 3 berita terbaru untuk ditampilkan di halaman utama
$stmt_berita = $pdo->query("SELECT * FROM berita ORDER BY tanggal_publikasi DESC LIMIT 3");
$berita_items = $stmt_berita->fetchAll();

// Ambil 8 gambar terbaru untuk ditampilkan di halaman utama
$stmt_galeri = $pdo->query("SELECT * FROM galeri ORDER BY tanggal_upload DESC LIMIT 8");
$galeri_items = $stmt_galeri->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dusun Karanganyar - Website Resmi</title>
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <!-- Custom CSS -->
  <link rel="stylesheet" href="assets/css/style.css" />
</head>
<body class="font-sans bg-gray-50">
    <!-- Header/Navbar -->
    <header class="bg-red-800 text-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <a href="index.php"><img src="assets/image/logo2.png" alt="Logo Dusun" class="h-12 w-auto"></a>
                <a href="index.php" class="text-xl font-bold">DUSUN KARANGANYAR</a>
            </div>
            <nav class="hidden md:flex space-x-6">
                <a href="#dashboard" class="hover:text-blue-200 transition">Dashboard</a>
                <a href="#profil" class="hover:text-blue-200 transition">Profil Dusun</a>
                <a href="#peta" class="hover:text-blue-200 transition">Peta Dusun</a>
                <a href="#berita" class="hover:text-blue-200 transition">Berita</a>
                <a href="#galeri" class="hover:text-blue-200 transition">Galeri</a>
            </nav>
            <button class="md:hidden text-xl" id="mobile-menu-button">
                <i class="fas fa-bars"></i>
            </button>
        </div>
        <!-- Mobile Menu -->
        <div class="md:hidden hidden bg-gray-700 w-full py-2" id="mobile-menu">
            <div class="container mx-auto px-4 flex flex-col space-y-3">
                <a href="#dashboard" class="block py-2 hover:bg-green-600 px-2 rounded">Dashboard</a>
                <a href="#profil" class="block py-2 hover:bg-green-600 px-2 rounded">Profil Dusun</a>
                <a href="#peta" class="block py-2 hover:bg-green-600 px-2 rounded">Peta Dusun</a>
                <a href="#berita" class="block py-2 hover:bg-green-600 px-2 rounded">Berita</a>
                <a href="#galeri" class="block py-2 hover:bg-green-600 px-2 rounded">Galeri</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="dashboard" class="hero-section relative flex items-center justify-center text-white bg-cover bg-center transition-all duration-1000">
        <div class="absolute top-0 left-0 w-full h-full bg-black opacity-50 z-0"></div>
        <div class="relative text-center px-4 z-10">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Selamat Datang di Dusun Karanganyar</h1>
            <p class="text-xl mb-8">Dusun yang asri, damai, dan penuh potensi</p>
            <a href="#profil" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium transition">Kenali Dusun Kami</a>
        </div>
    </section>

    <!-- Quick Info -->
    <section class="bg-white py-8 shadow-sm">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100"><i class="fas fa-users text-3xl text-blue-600 mb-2"></i><h3 class="font-bold text-lg">99999</h3><p class="text-gray-600">Jiwa Penduduk</p></div>
                <div class="bg-green-50 p-4 rounded-lg border border-green-100"><i class="fas fa-home text-3xl text-green-600 mb-2"></i><h3 class="font-bold text-lg">99999</h3><p class="text-gray-600">Kepala Keluarga</p></div>
                <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-100"><i class="fas fa-map-marked-alt text-3xl text-yellow-600 mb-2"></i><h3 class="font-bold text-lg">99999 Ha</h3><p class="text-gray-600">Luas Wilayah</p></div>
                <div class="bg-purple-50 p-4 rounded-lg border border-purple-100"><i class="fas fa-industry text-3xl text-purple-600 mb-2"></i><h3 class="font-bold text-lg">99999</h3><p class="text-gray-600">UMKM</p></div>
            </div>
        </div>
    </section>

    <!-- Profil Dusun Section -->
    <section id="profil" class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Profil Dusun Karanganyar</h2>
        <div class="flex flex-col md:flex-row gap-8 items-center">
            <div class="md:w-1/2">
                <img src="assets/image/logo2.png" alt="Logo Dusun" class="h-50 w-auto">
            </div>
            <div class="md:w-1/2">
                <h3 class="text-2xl font-semibold mb-4 text-gray-700">Sejarah Dusun Karanganyar</h3>
                <p class="text-gray-600 mb-4">
                    Dusun Karanganyar berdiri pada tahun 1920-an dengan sejarah panjang sebagai pusat pertanian subur di wilayah ini. 
                    Nama "Karanganyar" berasal dari kata "Kara" yang berarti tua dan "Anyar" yang berarti baru, melambangkan perpaduan 
                    antara kearifan tradisional dengan pembaruan yang terus berkembang.
                </p>
                <p class="text-gray-600 mb-4">
                    Masyarakat Dusun Karanganyar dikenal dengan keramahan dan gotong royong yang kuat. Tradisi budaya seperti 
                    sedekah bumi dan kesenian lokal masih dilestarikan hingga saat ini.
                </p>
                
                <div class="bg-blue-50 p-4 rounded-lg border border-blue-100 mt-6">
                    <h4 class="font-bold text-lg mb-2 text-blue-800">Visi Dusun Karanganyar</h4>
                    <p class="text-gray-700">"Mewujudkan Dusun Karanganyar yang mandiri, sejahtera, dan berbudaya melalui pemberdayaan masyarakat berbasis potensi lokal."</p>
                    
                    <h4 class="font-bold text-lg mt-4 mb-2 text-blue-800">Misi Dusun Karanganyar</h4>
                    <ul class="list-disc pl-5 text-gray-700 space-y-1">
                        <li>Meningkatkan kualitas sumber daya manusia</li>
                        <li>Mengembangkan ekonomi kreatif berbasis potensi lokal</li>
                        <li>Memperkuat infrastruktur dasar</li>
                        <li>Melestarikan nilai-nilai budaya dan kearifan lokal</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="mt-12">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Struktur Organisasi Dusun</h2>
            
            <div class="bg-white p-6 rounded-lg shadow-md">
                <div class="flex justify-center mb-8">
                    <div class="text-center">
                        <div class="bg-blue-100 rounded-full w-24 h-24 mx-auto flex items-center justify-center mb-2">
                            <i class="fas fa-user-tie text-3xl text-blue-600"></i>
                        </div>
                        <h4 class="font-bold">Muhammad Syarifudin</h4>
                        <p class="text-sm text-gray-600">KEPALA DUSUN</p>
                    </div>
                </div>

                <div class="flex justify-center mb-8 gap-x-8">
                    <div class="text-center">
                        <div class="bg-orange-100 rounded-full w-20 h-20 mx-auto flex items-center justify-center mb-2">
                            <i class="fas fa-user-tie text-3xl text-orange-600"></i>
                        </div>
                        <h4 class="font-bold text-sm">Muh Son Sar'i</h4>
                        <p class="text-xs text-gray-600">KETUA KARANG TARUNA</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-orange-100 rounded-full w-20 h-20 mx-auto flex items-center justify-center mb-2">
                            <i class="fas fa-user-tie text-3xl text-orange-600"></i>
                        </div>
                        <h4 class="font-bold text-sm">Muh Fahrudin</h4>
                        <p class="text-xs text-gray-600">WAKIL KARANG TARUNA</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <div class="bg-green-100 rounded-full w-20 h-20 mx-auto flex items-center justify-center mb-2">
                            <i class="fas fa-user text-2xl text-green-600"></i>
                        </div>
                        <h4 class="font-bold text-sm">Arisna</h4>
                        <p class="text-xs text-gray-600">SEKERTARIS 1</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-yellow-100 rounded-full w-20 h-20 mx-auto flex items-center justify-center mb-2">
                            <i class="fas fa-user text-2xl text-yellow-600"></i>
                        </div>
                        <h4 class="font-bold text-sm">Maula</h4>
                        <p class="text-xs text-gray-600">SEKERTARIS 2</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-purple-100 rounded-full w-20 h-20 mx-auto flex items-center justify-center mb-2">
                            <i class="fas fa-user text-2xl text-purple-600"></i>
                        </div>
                        <h4 class="font-bold text-sm">Agus Setiawan</h4>
                        <p class="text-xs text-gray-600">BENDAHARA 1</p>
                    </div>
                    <div class="text-center">
                        <div class="bg-red-100 rounded-full w-20 h-20 mx-auto flex items-center justify-center mb-2">
                            <i class="fas fa-user text-2xl text-red-600"></i>
                        </div>
                        <h4 class="font-bold text-sm">Lia</h4>
                        <p class="text-xs text-gray-600">BENDAHARA 2</p>
                    </div>
                </div>
            </div>

            
        </div>
        </div>
    </section>

    <!-- Peta Dusun Section -->
    <section id="peta" class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Peta Dusun Karanganyar</h2>
            <div class="bg-gray-100 p-4 rounded-lg shadow-sm">
                <div class="map-container rounded-lg overflow-hidden border">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1956.2496438050464!2d110.22882858703453!3d-7.57806447329027!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a8d8f8a5c313b%3A0x5f34b391cb03ecf0!2sKaranganyar%2C%20Rambeanak3!5e0!3m2!1sid!2sid!4v1748161073110!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Berita Dusun Section -->
    <section id="berita" class="py-12 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Berita Terbaru</h2>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($berita_items as $berita): ?>
                    <div class="bg-white rounded-lg overflow-hidden shadow-md group">
                        <div class="overflow-hidden">
                            <a href="berita_detail.php?slug=<?php echo htmlspecialchars($berita['slug']); ?>">
                                <img src="assets/image/<?php echo htmlspecialchars($berita['gambar']); ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300">
                            </a>
                        </div>
                        <div class="p-6">
                            <p class="text-sm text-gray-500 mb-2"><?php echo date('d F Y', strtotime($berita['tanggal_publikasi'])); ?></p>
                            <h3 class="font-bold text-lg mb-3 leading-tight"><a href="berita_detail.php?slug=<?php echo htmlspecialchars($berita['slug']); ?>" class="hover:text-blue-600"><?php echo htmlspecialchars($berita['judul']); ?></a></h3>
                            <p class="text-gray-600 text-sm mb-4"><?php echo htmlspecialchars(substr($berita['konten'], 0, 100)); ?>...</p>
                            <a href="berita_detail.php?slug=<?php echo htmlspecialchars($berita['slug']); ?>" class="text-blue-600 font-semibold text-sm">Baca Selengkapnya &rarr;</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-10 text-center">
                <a href="berita_detail.php" class="bg-red-800 text-white font-bold py-3 px-6 rounded-lg hover:bg-red-900 transition-colors">Lihat Semua Berita</a>
            </div>
        </div>
    </section>

    <!-- Galeri Dusun Section -->
    <section id="galeri" class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Galeri Dusun</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php foreach ($galeri_items as $gambar): ?>
                    <div class="gallery-item overflow-hidden rounded-lg shadow-md">
                        <img src="assets/image/<?php echo htmlspecialchars($gambar['file_gambar']); ?>" alt="<?php echo htmlspecialchars($gambar['nama_gambar']); ?>" class="w-full h-48 object-cover hover:scale-105 transition duration-300">
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="mt-10 text-center">
                <a href="galeri.php" class="bg-red-800 text-white font-bold py-3 px-6 rounded-lg hover:bg-red-900 transition-colors">Lihat Galeri Lengkap</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-12 pb-6">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10">
                <div>
                    <h3 class="text-xl font-semibold mb-4 flex items-center">
                        <img src="assets/image/logo2.png" alt="Logo Dusun" class="h-12 w-auto mr-2"> DUSUN KARANGANYAR
                    </h3>
                    <p class="text-gray-400 leading-relaxed">
                        Dusun yang asri, damai, dan penuh potensi di tengah keindahan alam pedesaan Jawa.
                    </p>
                    <div class="mt-4 flex space-x-4">
                        <a href="https://web.facebook.com/profile.php?id=100093482002646&locale=id_ID" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition">
                            <i class="fab fa-facebook-f"></i>
                        </a> 

                        <a href="https://www.instagram.com/ikrar.awsm/?hl=en" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition">
                            <i class="fab fa-instagram"></i>
                        </a>                    
                        
                        <a href="https://www.tiktok.com/@ikrar.awsm" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition">
                            <i class="fab fa-tiktok"></i>
                        </a>

                        <a href="https://wa.me/628195105191" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                                            
                    </div>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Kontak Kami</h4>
                    <ul class="space-y-3 text-gray-400">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3 text-blue-400"></i>
                            <span>Jl. Karanganyar - Rambeanak No.3, Rambo Anak, Rambeanak, Kec. Mungkid, Kabupaten Magelang, Jawa Tengah 56512</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone-alt mr-3 text-blue-400"></i>
                            +62 819-5105-191
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-blue-400"></i>
                            ikrar_awesome@gmail.com
                        </li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Tautan Cepat</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#dashboard" class="hover:text-white transition">Dashboard</a></li>
                        <li><a href="#profil" class="hover:text-white transition">Profil Dusun</a></li>
                        <li><a href="#peta" class="hover:text-white transition">Peta Dusun</a></li>
                        <li><a href="#potensi" class="hover:text-white transition">Potensi Dusun</a></li>
                        <li><a href="#berita" class="hover:text-white transition">Berita</a></li>
                        <li><a href="#galeri" class="hover:text-white transition">Galeri</a></li>
                    </ul>
                </div>
                <div class="mt-4 md:mt-0">
                    <div class="bg-blue-800 p-4 rounded-xl shadow-md text-center">
                        <h5 class="text-white font-semibold mb-1">Darurat</h5>
                        <p class="text-gray-200 text-sm">
                            24/7 Hubungi: <span class="text-white font-medium">+62 819-5105-191</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-10 pt-6 text-center text-sm text-gray-500">
                <p>© 2025 Dusun Karanganyar. Seluruh hak cipta dilindungi.</p>
                <p class="mt-1">Dikembangkan oleh <span class="text-white font-medium">Faiz Ahmad Yasir Maula</span></p>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>