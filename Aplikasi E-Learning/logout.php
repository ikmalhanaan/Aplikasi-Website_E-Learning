<?php
// Memulai sesi
session_start();

// Menghapus semua variabel sesi
$_SESSION = array();

// Menghancurkan sesi
if (session_destroy()) {
    // Jika berhasil, redirect ke halaman login
    header("Location: index.php?status=logout_success");
    exit();
} else {
    // Jika gagal, bisa ditambahkan penanganan error
    echo "Gagal untuk logout.";
}
?>
