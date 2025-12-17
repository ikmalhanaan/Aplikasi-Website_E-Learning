<?php
// Pengaturan zona waktu
date_default_timezone_set("Asia/Jakarta");

// Pengaturan koneksi database
$host   = "localhost";    // Nama host server database
$user   = "root";         // Username database
$pass   = "";             // Password database (kosongkan jika tidak ada)
$db     = "db_elearning"; // Nama database

// Membuat koneksi ke database
$koneksi = mysqli_connect($host, $user, $pass, $db);

// Memeriksa apakah koneksi berhasil
if (!$koneksi) {
    // Jika koneksi gagal, tampilkan pesan error dan hentikan skrip
    die("Koneksi ke database gagal: " . mysqli_connect_error());
}

// Opsi: Fungsi untuk sanitasi input agar lebih aman
function sanitize($koneksi, $data) {
    return mysqli_real_escape_string($koneksi, htmlspecialchars(trim($data)));
}
?>
