<?php
session_start();
require_once '../../config/koneksi.php';

// Pastikan hanya admin yang bisa mengakses file ini
if (!isset($_SESSION['user_id']) || $_SESSION['level'] != 'admin') {
    header("Location: ../../index.php");
    exit();
}

$aksi = $_GET['aksi'] ?? '';
$id_quiz = isset($_GET['id_quiz']) ? (int)$_GET['id_quiz'] : 0;

if ($aksi == 'hapus_quiz' && $id_quiz > 0) {
    // ON DELETE CASCADE di database akan otomatis menghapus semua soal dan hasil terkait
    $query = "DELETE FROM quiz WHERE id_quiz = $id_quiz";
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../quiz.php?status=sukses_hapus");
    } else {
        header("Location: ../quiz.php?status=gagal");
    }
} else {
    header("Location: ../quiz.php?status=gagal");
}
?>
