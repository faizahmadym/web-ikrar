<?php
include 'auth.php';
include '../config/database.php';

$action = $_GET['action'] ?? 'view'; // Aksi default adalah 'view'
$id = $_GET['id'] ?? null;

// Proses Form POST untuk Tambah & Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $konten = $_POST['konten'];
    $kategori = $_POST['kategori'];
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $judul)));

    // Handle File Upload
    $gambar = $_POST['gambar_lama'] ?? null;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../assets/image/";
        $gambar = uniqid() . '_' . basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    }

    if ($_POST['action'] == 'add') {
        $stmt = $pdo->prepare("INSERT INTO berita (judul, slug, konten, kategori, gambar) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$judul, $slug, $konten, $kategori, $gambar]);
    } elseif ($_POST['action'] == 'edit') {
        $stmt = $pdo->prepare("UPDATE berita SET judul = ?, slug = ?, konten = ?, kategori = ?, gambar = ? WHERE id = ?");
        $stmt->execute([$judul, $slug, $konten, $kategori, $gambar, $_POST['id']]);
    }
    header('Location: berita.php');
    exit;
}

// Proses Hapus
if ($action == 'delete' && $id) {
    // Hapus juga file gambar dari server
    $stmt = $pdo->prepare("SELECT gambar FROM berita WHERE id = ?");
    $stmt->execute([$id]);
    $berita = $stmt->fetch();
    if ($berita && file_exists("../assets/image/" . $berita['gambar'])) {
        unlink("../assets/image/" . $berita['gambar']);
    }

    $stmt = $pdo->prepare("DELETE FROM berita WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: berita.php');
    exit;
}

// Ambil data untuk form edit
$berita_data = null;
if ($action == 'edit' && $id) {
    $stmt = $pdo->prepare("SELECT * FROM berita WHERE id = ?");
    $stmt->execute([$id]);
    $berita_data = $stmt->fetch();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex h-screen bg-gray-200">
    <!-- Sidebar -->
    <div id="sidebar" class="w-64 bg-red-800 text-white p-4 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-200 ease-in-out z-30">
        <h2 class="text-xl font-bold mb-6">Admin Panel Ikrar</h2>
        <nav>
            <a href="dashboard.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">Dashboard</a>
            <a href="berita.php" class="block py-2.5 px-4 rounded transition duration-200 bg-gray-700">Kelola Berita</a>
            <a href="galeri.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">Kelola Galeri</a>
            <a href="logout.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 mt-4">Logout</a>
        </nav>
    </div>

    <!-- Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Header Mobile -->
        <header class="bg-white shadow-md md:hidden">
            <div class="flex justify-between items-center p-4">
                <h1 class="text-xl font-bold">Kelola Berita</h1>
                <button id="hamburger-button" class="text-gray-500 focus:outline-none focus:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>
        </header>
        
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6 md:p-10">
            <h1 class="text-3xl font-bold mb-6 hidden md:block">Kelola Berita</h1>

            <?php if ($action == 'view'): ?>
                <a href="?action=add" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">Tambah Berita Baru</a>
                <!-- Daftar Berita -->
                <div class="bg-white p-6 rounded-lg shadow-md overflow-x-auto">
                    <table class="min-w-full bg-white whitespace-nowrap">
                        <thead>
                            <tr class="text-left">
                                <th class="py-2 px-4">Judul</th>
                                <th class="py-2 px-4">Kategori</th>
                                <th class="py-2 px-4">Tanggal</th>
                                <th class="py-2 px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $stmt = $pdo->query("SELECT id, judul, kategori, tanggal_publikasi FROM berita ORDER BY tanggal_publikasi DESC");
                            while ($row = $stmt->fetch()) {
                                echo "<tr class='border-t'>";
                                echo "<td class='px-4 py-2'>" . htmlspecialchars($row['judul']) . "</td>";
                                echo "<td class='px-4 py-2'>" . htmlspecialchars($row['kategori']) . "</td>";
                                echo "<td class='px-4 py-2'>" . date('d M Y', strtotime($row['tanggal_publikasi'])) . "</td>";
                                echo "<td class='px-4 py-2'>";
                                echo "<a href='?action=edit&id=" . $row['id'] . "' class='text-blue-500 hover:text-blue-700 mr-2'>Edit</a>";
                                echo "<a href='?action=delete&id=" . $row['id'] . "' onclick='return confirm(\"Yakin ingin menghapus berita ini?\")' class='text-red-500 hover:text-red-700'>Hapus</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php elseif ($action == 'add' || $action == 'edit'): ?>
                <!-- Form Tambah/Edit Berita -->
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-2xl font-bold mb-4"><?= $action == 'add' ? 'Tambah Berita Baru' : 'Edit Berita' ?></h2>
                    <form method="POST" action="berita.php" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="<?= $action ?>">
                        <?php if ($action == 'edit'): ?>
                            <input type="hidden" name="id" value="<?= $berita_data['id'] ?>">
                            <input type="hidden" name="gambar_lama" value="<?= $berita_data['gambar'] ?>">
                        <?php endif; ?>

                        <div class="mb-4">
                            <label for="judul" class="block text-gray-700">Judul</label>
                            <input type="text" name="judul" id="judul" value="<?= htmlspecialchars($berita_data['judul'] ?? '') ?>" class="w-full border rounded px-3 py-2 mt-1" required>
                        </div>
                        <div class="mb-4">
                            <label for="kategori" class="block text-gray-700">Kategori</label>
                            <input type="text" name="kategori" id="kategori" value="<?= htmlspecialchars($berita_data['kategori'] ?? '') ?>" class="w-full border rounded px-3 py-2 mt-1" required>
                        </div>
                        <div class="mb-4">
                            <label for="konten" class="block text-gray-700">Konten</label>
                            <textarea name="konten" id="konten" rows="10" class="w-full border rounded px-3 py-2 mt-1" required><?= htmlspecialchars($berita_data['konten'] ?? '') ?></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="gambar" class="block text-gray-700">Gambar</label>
                            <input type="file" name="gambar" id="gambar" class="w-full border rounded px-3 py-2 mt-1">
                            <?php if ($action == 'edit' && $berita_data['gambar']): ?>
                                <p class="mt-2">Gambar saat ini: <img src="../assets/image/<?= $berita_data['gambar'] ?>" class="w-32 mt-2"></p>
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Simpan</button>
                        <a href="berita.php" class="text-gray-600 ml-4">Batal</a>
                    </form>
                </div>
            <?php endif; ?>
        </main>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const hamburgerButton = document.getElementById('hamburger-button');

    hamburgerButton.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });

    // Opsional: Tutup sidebar saat mengklik di luar area sidebar
    document.addEventListener('click', (event) => {
        if (!sidebar.contains(event.target) && !hamburgerButton.contains(event.target)) {
            sidebar.classList.add('-translate-x-full');
        }
    });
</script>
</body>
</html>