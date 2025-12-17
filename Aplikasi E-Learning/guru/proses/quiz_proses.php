<?php
session_start();
require_once '../../config/koneksi.php';

if (!isset($_SESSION['user_id']) || $_SESSION['level'] != 'guru') {
    header("Location: ../../index.php");
    exit();
}
$id_guru_login = $_SESSION['guru_id'];

$aksi = $_GET['aksi'] ?? '';

switch ($aksi) {
    case 'tambah_quiz':
        tambah_quiz($koneksi, $id_guru_login);
        break;
    case 'hapus_quiz':
        hapus_quiz($koneksi, $id_guru_login);
        break;
    case 'simpan_soal':
        simpan_soal($koneksi, $id_guru_login);
        break;
    case 'hapus_soal':
        hapus_soal($koneksi, $id_guru_login);
        break;
    default:
        header("Location: ../quiz.php?status=gagal");
        break;
}

function tambah_quiz($koneksi, $id_guru) {
    $judul = sanitize($koneksi, $_POST['judul_quiz']);
    $id_mapel = (int)$_POST['id_mapel'];
    $deskripsi = sanitize($koneksi, $_POST['deskripsi']);

    $query = "INSERT INTO quiz (id_guru, id_mapel, judul_quiz, deskripsi, tgl_dibuat) VALUES ($id_guru, $id_mapel, '$judul', '$deskripsi', NOW())";
    if (mysqli_query($koneksi, $query)) {
        $id_quiz_baru = mysqli_insert_id($koneksi);
        header("Location: ../quiz_soal.php?id_quiz=$id_quiz_baru&status=sukses_buat");
    } else {
        header("Location: ../quiz.php?status=gagal");
    }
}

function hapus_quiz($koneksi, $id_guru) {
    $id_quiz = (int)$_GET['id_quiz'];
    // Hapus dari tabel quiz, ON DELETE CASCADE akan menghapus semua soal dan hasil terkait
    $query = "DELETE FROM quiz WHERE id_quiz = $id_quiz AND id_guru = $id_guru";
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../quiz.php?status=sukses_hapus");
    } else {
        header("Location: ../quiz.php?status=gagal");
    }
}

function simpan_soal($koneksi, $id_guru) {
    $id_quiz = (int)$_POST['id_quiz'];
    $id_soal = isset($_POST['id_soal']) ? (int)$_POST['id_soal'] : 0;
    $pertanyaan = sanitize($koneksi, $_POST['pertanyaan']);
    $opsi_a = sanitize($koneksi, $_POST['opsi_a']);
    $opsi_b = sanitize($koneksi, $_POST['opsi_b']);
    $opsi_c = sanitize($koneksi, $_POST['opsi_c']);
    $opsi_d = sanitize($koneksi, $_POST['opsi_d']);
    $jawaban_benar = sanitize($koneksi, $_POST['jawaban_benar']);
    $skor = (int)$_POST['skor'];

    // Verifikasi kepemilikan quiz
    $cek_query = mysqli_query($koneksi, "SELECT id_quiz FROM quiz WHERE id_quiz = $id_quiz AND id_guru = $id_guru");
    if(mysqli_num_rows($cek_query) == 0){
        header("Location: ../quiz.php?status=gagal_akses");
        exit();
    }

    if ($id_soal > 0) { // Jika ada id_soal, berarti ini adalah proses edit
        $query = "UPDATE quiz_soal SET pertanyaan = '$pertanyaan', opsi_a = '$opsi_a', opsi_b = '$opsi_b', opsi_c = '$opsi_c', opsi_d = '$opsi_d', jawaban_benar = '$jawaban_benar', skor = $skor WHERE id_soal = $id_soal AND id_quiz = $id_quiz";
    } else { // Jika tidak, ini proses tambah
        $query = "INSERT INTO quiz_soal (id_quiz, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d, jawaban_benar, skor) VALUES ($id_quiz, '$pertanyaan', '$opsi_a', '$opsi_b', '$opsi_c', '$opsi_d', '$jawaban_benar', $skor)";
    }

    if (mysqli_query($koneksi, $query)) {
        header("Location: ../quiz_soal.php?id_quiz=$id_quiz&status=sukses_simpan_soal");
    } else {
        header("Location: ../quiz_soal.php?id_quiz=$id_quiz&status=gagal");
    }
}

function hapus_soal($koneksi, $id_guru) {
    $id_quiz = (int)$_GET['id_quiz'];
    $id_soal = (int)$_GET['id_soal'];
    
    // Verifikasi kepemilikan quiz sebelum menghapus soal
    $cek_query = mysqli_query($koneksi, "SELECT id_quiz FROM quiz WHERE id_quiz = $id_quiz AND id_guru = $id_guru");
    if(mysqli_num_rows($cek_query) > 0){
         $query = "DELETE FROM quiz_soal WHERE id_soal = $id_soal AND id_quiz = $id_quiz";
        if (mysqli_query($koneksi, $query)) {
            header("Location: ../quiz_soal.php?id_quiz=$id_quiz&status=sukses_hapus_soal");
        } else {
            header("Location: ../quiz_soal.php?id_quiz=$id_quiz&status=gagal");
        }
    } else {
        header("Location: ../quiz.php?status=gagal_akses");
    }
}
?>
