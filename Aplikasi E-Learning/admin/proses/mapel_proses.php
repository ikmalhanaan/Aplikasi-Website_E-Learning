<?php
session_start();
require_once '../../config/koneksi.php';

// Pastikan hanya admin yang bisa mengakses file ini
if (!isset($_SESSION['user_id']) || $_SESSION['level'] != 'admin') {
    header("Location: ../../index.php");
    exit();
}

$aksi = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aksi = sanitize($koneksi, $_POST['aksi']);
} elseif (isset($_GET['aksi'])) {
    $aksi = sanitize($koneksi, $_GET['aksi']);
}

switch ($aksi) {
    case 'tambah':
        tambah_mapel($koneksi);
        break;
    case 'edit':
        edit_mapel($koneksi);
        break;
    case 'hapus':
        hapus_mapel($koneksi);
        break;
    default:
        header("Location: ../mapel.php?status=gagal");
        break;
}

function tambah_mapel($koneksi) {
    $nama_mapel = sanitize($koneksi, $_POST['nama_mapel']);
    if (empty($nama_mapel)) {
        header("Location: ../mapel.php?status=gagal");
        exit();
    }
    $query = "INSERT INTO mata_pelajaran (nama_mapel) VALUES ('$nama_mapel')";
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../mapel.php?status=sukses_tambah");
    } else {
        header("Location: ../mapel.php?status=gagal");
    }
}

function edit_mapel($koneksi) {
    $id_mapel = sanitize($koneksi, $_POST['id_mapel']);
    $nama_mapel = sanitize($koneksi, $_POST['nama_mapel']);
    if (empty($id_mapel) || empty($nama_mapel)) {
        header("Location: ../mapel.php?status=gagal");
        exit();
    }
    $query = "UPDATE mata_pelajaran SET nama_mapel = '$nama_mapel' WHERE id_mapel = '$id_mapel'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../mapel.php?status=sukses_edit");
    } else {
        header("Location: ../mapel.php?status=gagal");
    }
}

function hapus_mapel($koneksi) {
    $id_mapel = sanitize($koneksi, $_GET['id']);
    if (empty($id_mapel)) {
        header("Location: ../mapel.php?status=gagal");
        exit();
    }
    // Hati-hati: Sebaiknya cek dulu apakah mapel ini digunakan di tabel lain
    // sebelum menghapus. Untuk saat ini, kita langsung hapus.
    $query = "DELETE FROM mata_pelajaran WHERE id_mapel = '$id_mapel'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../mapel.php?status=sukses_hapus");
    } else {
        // Gagal hapus mungkin karena foreign key constraint
        header("Location: ../mapel.php?status=gagal_hapus_terkait");
    }
}
?>
