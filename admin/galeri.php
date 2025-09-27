<?php
include 'auth.php';
include '../config/database.php';

$action = $_GET['action'] ?? 'view';
$id = $_GET['id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_gambar = $_POST['nama_gambar'];
    $deskripsi = $_POST['deskripsi'];
    
    $file_gambar = '';
    if (isset($_FILES['file_gambar']) && $_FILES['file_gambar']['error'] == 0) {
        $target_dir = "../assets/image/";
        $file_gambar = uniqid() . '_' . basename($_FILES["file_gambar"]["name"]);
        $target_file = $target_dir . $file_gambar;

        if (move_uploaded_file($_FILES["file_gambar"]["tmp_name"], $target_file)) {
            $stmt = $pdo->prepare("INSERT INTO galeri (nama_gambar, deskripsi, file_gambar) VALUES (?, ?, ?)");
            $stmt->execute([$nama_gambar, $deskripsi, $file_gambar]);
        }
    }
    header('Location: galeri.php');
    exit;
}

if ($action == 'delete' && $id) {
    $stmt = $pdo->prepare("SELECT file_gambar FROM galeri WHERE id = ?");
    $stmt->execute([$id]);
    $gambar = $stmt->fetch();

    if ($gambar && file_exists("../assets/image/" . $gambar['file_gambar'])) {
        unlink("../assets/image/" . $gambar['file_gambar']);
    }

    $stmt = $pdo->prepare("DELETE FROM galeri WHERE id = ?");
    $stmt->execute([$id]);

    header('Location: galeri.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex h-screen bg-gray-200">
    <div id="sidebar" class="w-64 bg-red-800 text-white p-4 fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-200 ease-in-out z-30">
        <h2 class="text-xl font-bold mb-6">Admin Panel Ikrar</h2>
        <nav>
            <a href="dashboard.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">Dashboard</a>
            <a href="berita.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700">Kelola Berita</a>
            <a href="galeri.php" class="block py-2.5 px-4 rounded transition duration-200 bg-gray-700">Kelola Galeri</a>
            <a href="logout.php" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 mt-4">Logout</a>
        </nav>
    </div>

    <div class="flex-1 flex flex-col overflow-hidden">
        <header class="bg-white shadow-md md:hidden">
            <div class="flex justify-between items-center p-4">
                <h1 class="text-xl font-bold">Kelola Galeri</h1>
                <button id="hamburger-button" class="text-gray-500 focus:outline-none focus:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>
        </header>

        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6 md:p-10">
            <h1 class="text-3xl font-bold mb-6 hidden md:block">Kelola Galeri</h1>
            
            <div class="bg-white p-6 rounded-lg shadow-md mb-8">
                <h2 class="text-2xl font-bold mb-4">Tambah Gambar Baru</h2>
                <form method="POST" action="galeri.php" enctype="multipart/form-data">
                    <div class="mb-4">
                        <label for="nama_gambar" class="block text-gray-700">Nama/Judul Gambar</label>
                        <input type="text" name="nama_gambar" id="nama_gambar" class="w-full border rounded px-3 py-2 mt-1" required>
                    </div>
                     <div class="mb-4">
                        <label for="deskripsi" class="block text-gray-700">Deskripsi Singkat</label>
                        <textarea name="deskripsi" id="deskripsi" rows="3" class="w-full border rounded px-3 py-2 mt-1"></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="file_gambar" class="block text-gray-700">Pilih File Gambar</label>
                        <input type="file" name="file_gambar" id="file_gambar" class="w-full border rounded px-3 py-2 mt-1" required>
                    </div>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Upload Gambar</button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold mb-4">Daftar Gambar di Galeri</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
                    <?php
                    $stmt = $pdo->query("SELECT * FROM galeri ORDER BY tanggal_upload DESC");
                    while ($row = $stmt->fetch()) {
                        echo "<div class='relative group'>";
                        echo "<img src='../assets/image/" . htmlspecialchars($row['file_gambar']) . "' alt='" . htmlspecialchars($row['nama_gambar']) . "' class='w-full h-40 object-cover rounded-lg shadow-md'>";
                        echo "<a href='?action=delete&id=" . $row['id'] . "' onclick='return confirm(\"Yakin ingin menghapus gambar ini?\")' class='absolute top-1 right-1 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity'>&times;</a>";
                        echo "</div>";
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const hamburgerButton = document.getElementById('hamburger-button');

    hamburgerButton.addEventListener('click', () => {
        sidebar.classList.toggle('-translate-x-full');
    });

    document.addEventListener('click', (event) => {
        if (!sidebar.contains(event.target) && !hamburgerButton.contains(event.target)) {
            sidebar.classList.add('-translate-x-full');
        }
    });
</script>
</body>
</html>