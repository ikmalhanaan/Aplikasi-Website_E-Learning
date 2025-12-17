<?php
session_start();
require_once '../../config/koneksi.php';

// Pastikan hanya admin yang bisa mengakses file ini
if (!isset($_SESSION['user_id']) || $_SESSION['level'] != 'admin') {
    header("Location: ../../index.php");
    exit();
}

$aksi = $_GET['aksi'] ?? '';
$id_materi = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($aksi == 'hapus' && $id_materi > 0) {
    // Ambil nama file untuk dihapus dari server
    $file_query = mysqli_query($koneksi, "SELECT file_materi FROM materi WHERE id_materi = $id_materi");
    if(mysqli_num_rows($file_query) > 0){
        $file_data = mysqli_fetch_assoc($file_query);
        $file_path = "../../uploads/materi/" . $file_data['file_materi'];
        
        // Hapus file fisik jika ada
        if ($file_data['file_materi'] && file_exists($file_path)) {
            unlink($file_path);
        }

        // Hapus record dari database
        $query_hapus = "DELETE FROM materi WHERE id_materi = $id_materi";
        if (mysqli_query($koneksi, $query_hapus)) {
            header("Location: ../materi.php?status=sukses_hapus");
        } else {
            header("Location: ../materi.php?status=gagal");
        }
    } else {
        header("Location: ../materi.php?status=gagal");
    }
} else {
    header("Location: ../materi.php?status=gagal");
}
?>
