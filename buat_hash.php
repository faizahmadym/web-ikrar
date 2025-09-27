<?php

// --- GANTI PASSWORD DI SINI ---
$password_untuk_dihash = 'karanganyar'; // Ganti dengan password yang Anda inginkan

// Membuat hash yang aman menggunakan algoritma default (saat ini BCRYPT)
$hash = password_hash($password_untuk_dihash, PASSWORD_DEFAULT);

// Menampilkan hasilnya di layar
echo "<h1>Password Hash Generator</h1>";
echo "<p><strong>Password Teks Biasa:</strong> " . htmlspecialchars($password_untuk_dihash) . "</p>";
echo "<p><strong>Hash yang Dihasilkan (untuk disalin ke database):</strong></p>";
echo "<textarea rows='3' cols='80' readonly>" . $hash . "</textarea>";

?>