<?php 
/**
 * ===================================================================
 * FILE: berita.php
 * FUNGSI: Menampilkan DAFTAR SEMUA artikel berita.
 * ===================================================================
 */

// Set judul halaman untuk tab browser
$pageTitle = "Arsip Berita Dusun Karanganyar";

// Sertakan header (yang sudah terhubung ke database)
include __DIR__ . '/partials/header.php';

// --- LOGIKA UNTUK MENGAMBIL SEMUA BERITA ---
// Ambil SEMUA data dari tabel 'berita', diurutkan dari yang paling baru.
$stmt_berita = $pdo->query("SELECT * FROM berita ORDER BY tanggal_publikasi DESC");
$semua_berita = $stmt_berita->fetchAll();
?>

<!-- ======================================================= -->
<!-- == TAMPILAN (VIEW) UNTUK DAFTAR BERITA               == -->
<!-- ======================================================= -->
<main class="container mx-auto px-4 py-12">
    <div class="max-w-6xl mx-auto">
        
        <!-- Judul Halaman -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-gray-800">Arsip Berita</h1>
            <p class="text-lg text-gray-600 mt-2">Semua Informasi dan Kegiatan dari Dusun Karanganyar</p>
        </div>

        <!-- Grid untuk menampilkan semua kartu berita -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
            
            <?php 
            // Periksa apakah ada berita di dalam database
            if (count($semua_berita) > 0): 
            ?>
                <?php 
                // Lakukan perulangan (loop) untuk setiap berita yang ditemukan
                foreach ($semua_berita as $berita): 
                ?>
                    <div class="bg-white rounded-lg overflow-hidden shadow-lg group transform hover:-translate-y-2 transition-transform duration-300">
                        <div class="overflow-hidden">
                            <a href="berita_detail.php?slug=<?php echo htmlspecialchars($berita['slug']); ?>">
                                <img src="assets/image/<?php echo htmlspecialchars($berita['gambar']); ?>" 
                                     alt="<?php echo htmlspecialchars($berita['judul']); ?>" 
                                     class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-300">
                            </a>
                        </div>
                        <div class="p-6">
                            <p class="text-sm text-gray-500 mb-2">
                                <span class="font-semibold"><?php echo htmlspecialchars($berita['kategori']); ?></span> - 
                                <?php echo date('d F Y', strtotime($berita['tanggal_publikasi'])); ?>
                            </p>
                            <h3 class="font-bold text-xl mb-3 leading-tight">
                                <a href="berita_detail.php?slug=<?php echo htmlspecialchars($berita['slug']); ?>" class="hover:text-blue-600 transition-colors">
                                    <?php echo htmlspecialchars($berita['judul']); ?>
                                </a>
                            </h3>
                            <p class="text-gray-600 text-base mb-4">
                                <?php echo htmlspecialchars(substr($berita['konten'], 0, 120)); ?>...
                            </p>
                            <a href="berita_detail.php?slug=<?php echo htmlspecialchars($berita['slug']); ?>" class="text-blue-600 font-semibold text-sm">
                                Baca Selengkapnya &rarr;
                            </a>
                        </div>
                    </div>
                <?php endforeach; // Akhir dari perulangan ?>
            
            <?php 
            else: 
                // Jika tidak ada berita sama sekali, tampilkan pesan ini
            ?>
                <p class="col-span-full text-center text-gray-500 text-xl py-10">
                    Belum ada berita yang dipublikasikan.
                </p>
            <?php endif; // Akhir dari pengecekan if ?>

        </div> <!-- Akhir dari grid -->
        
        <!-- Tombol Kembali ke Halaman Utama -->
        <div class="mt-12 text-center">
            <a href="index.php" class="text-blue-600 hover:underline font-semibold">&larr; Kembali ke Halaman Utama</a>
        </div>

    </div>
</main>
<!-- ======================================================= -->
<!-- == AKHIR DARI TAMPILAN DAFTAR BERITA                 == -->
<!-- ======================================================= -->

<?php 
// Sertakan footer untuk menutup halaman
include __DIR__ . '/partials/footer.php';
?>