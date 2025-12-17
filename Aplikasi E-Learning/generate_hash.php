<?php
// File ini hanya untuk sementara. Hapus setelah digunakan.
// Fungsi ini akan menghasilkan hash yang aman untuk password Anda.

$password_untuk_dihash = 'admin'; // <-- Ganti dengan password yang Anda inginkan

// Membuat hash dari password
$hash = password_hash($password_untuk_dihash, PASSWORD_DEFAULT);

// Tampilkan hasilnya
echo "<h1>Password Hash Generator</h1>";
echo "<p>Password Plain Text: <strong>" . htmlspecialchars($password_untuk_dihash) . "</strong></p>";
echo "<p>Hasil Hash (salin ini ke database):</p>";
echo "<textarea rows='3' cols='80' readonly>" . $hash . "</textarea>";

?>
