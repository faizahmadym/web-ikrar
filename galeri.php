<?php 
// Set judul halaman
$pageTitle = "Galeri Dusun Karanganyar";

// Sertakan header
include __DIR__ . '/partials/header.php';

// --- LOGIKA PENGAMBILAN SEMUA GAMBAR ---
// Ambil SEMUA data dari tabel galeri, diurutkan dari yang paling baru
$stmt_galeri = $pdo->query("SELECT * FROM galeri ORDER BY tanggal_upload DESC");
$galeri_items = $stmt_galeri->fetchAll();
?>

<!-- ======================================================= -->
<!-- == KONTEN UTAMA UNTUK HALAMAN GALERI                 == -->
<!-- ======================================================= -->
<main class="container mx-auto px-4 py-12">
    <div class="max-w-5xl mx-auto">
        
        <!-- Judul Halaman -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-800">Galeri Foto</h1>
            <p class="text-lg text-gray-600 mt-2">Momen dan Kenangan dari Dusun Karanganyar</p>
        </div>

        <!-- Grid untuk menampilkan semua gambar -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            
            <?php if (count($galeri_items) > 0): ?>
                <?php foreach ($galeri_items as $gambar): ?>
                    <div class="gallery-item overflow-hidden rounded-lg shadow-lg group">
                        <!-- Disarankan menambahkan link ke gambar asli atau menggunakan lightbox di masa depan -->
                        <img src="assets/image/<?php echo htmlspecialchars($gambar['file_gambar']); ?>" 
                             alt="<?php echo htmlspecialchars($gambar['nama_gambar']); ?>" 
                             class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300 cursor-pointer">
                        <div class="p-3 bg-white">
                            <h3 class="text-sm font-semibold truncate"><?php echo htmlspecialchars($gambar['nama_gambar']); ?></h3>
                            <p class="text-xs text-gray-500"><?php echo date('d M Y', strtotime($gambar['tanggal_upload'])); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <!-- Pesan jika galeri masih kosong -->
                <p class="col-span-full text-center text-gray-500">Belum ada foto di galeri.</p>
            <?php endif; ?>

        </div>
        
        <!-- Tombol Kembali ke Halaman Utama -->
        <div class="mt-12 text-center">
            <a href="index.php" class="text-blue-600 hover:underline font-semibold">&larr; Kembali ke Halaman Utama</a>
        </div>

    </div>
</main>
<!-- ======================================================= -->
<!-- == AKHIR KONTEN HALAMAN GALERI                       == -->
<!-- ======================================================= -->

<?php 
// Sertakan footer
include __DIR__ . '/partials/footer.php';
?>