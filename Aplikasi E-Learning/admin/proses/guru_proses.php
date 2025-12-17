<?php
session_start();
require_once '../../config/koneksi.php';

// Pastikan hanya admin yang bisa mengakses file ini
if (!isset($_SESSION['user_id']) || $_SESSION['level'] != 'admin') {
    header("Location: ../../index.php");
    exit();
}

$aksi = isset($_GET['aksi']) ? $_GET['aksi'] : '';

switch ($aksi) {
    case 'tambah':
        tambah_guru($koneksi);
        break;
    case 'edit':
        edit_guru($koneksi);
        break;
    case 'hapus':
        hapus_guru($koneksi);
        break;
    case 'get_data':
        get_guru_data($koneksi);
        break;
    default:
        header("Location: ../guru.php");
        exit();
}

function tambah_guru($koneksi) {
    $nama_lengkap = sanitize($koneksi, $_POST['nama_lengkap']);
    $username = sanitize($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $id_jenjang = sanitize($koneksi, $_POST['id_jenjang']);

    // Validasi dasar
    if (empty($nama_lengkap) || empty($username) || empty($password) || empty($id_jenjang)) {
        header("Location: ../guru.php?status=gagal");
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert ke tabel users
    $query_user = "INSERT INTO users (nama_lengkap, username, password, level) VALUES ('$nama_lengkap', '$username', '$hashed_password', 'guru')";
    
    if (mysqli_query($koneksi, $query_user)) {
        $id_user_baru = mysqli_insert_id($koneksi);

        // Insert ke tabel guru
        $query_guru = "INSERT INTO guru (id_user, id_jenjang) VALUES ('$id_user_baru', '$id_jenjang')";
        
        if (mysqli_query($koneksi, $query_guru)) {
            header("Location: ../guru.php?status=sukses_tambah");
        } else {
            // Jika gagal insert ke tabel guru, hapus user yang sudah dibuat
            mysqli_query($koneksi, "DELETE FROM users WHERE id_user = $id_user_baru");
            header("Location: ../guru.php?status=gagal");
        }
    } else {
        header("Location: ../guru.php?status=gagal");
    }
    exit();
}

function edit_guru($koneksi) {
    $id_user = sanitize($koneksi, $_POST['id_user']);
    $nama_lengkap = sanitize($koneksi, $_POST['nama_lengkap']);
    $username = sanitize($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $id_jenjang = sanitize($koneksi, $_POST['id_jenjang']);

    // Validasi dasar
    if (empty($id_user) || empty($nama_lengkap) || empty($username) || empty($id_jenjang)) {
        header("Location: ../guru.php?status=gagal");
        exit();
    }

    // Cek apakah password diubah
    if (!empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query_user = "UPDATE users SET nama_lengkap = '$nama_lengkap', username = '$username', password = '$hashed_password' WHERE id_user = $id_user";
    } else {
        $query_user = "UPDATE users SET nama_lengkap = '$nama_lengkap', username = '$username' WHERE id_user = $id_user";
    }

    // Update tabel users
    if (mysqli_query($koneksi, $query_user)) {
        // Update tabel guru
        $query_guru = "UPDATE guru SET id_jenjang = '$id_jenjang' WHERE id_user = $id_user";
        if (mysqli_query($koneksi, $query_guru)) {
            header("Location: ../guru.php?status=sukses_edit");
        } else {
            header("Location: ../guru.php?status=gagal");
        }
    } else {
        header("Location: ../guru.php?status=gagal");
    }
    exit();
}

function hapus_guru($koneksi) {
    $id_user = sanitize($koneksi, $_GET['id']);
    if (empty($id_user)) {
        header("Location: ../guru.php?status=gagal");
        exit();
    }

    // Hapus dari tabel users. Karena ada ON DELETE CASCADE, data di tabel guru akan ikut terhapus.
    $query = "DELETE FROM users WHERE id_user = $id_user AND level = 'guru'";
    if (mysqli_query($koneksi, $query)) {
        header("Location: ../guru.php?status=sukses_hapus");
    } else {
        header("Location: ../guru.php?status=gagal");
    }
    exit();
}

function get_guru_data($koneksi) {
    $id_user = sanitize($koneksi, $_GET['id']);
    if (empty($id_user)) {
        echo json_encode(['error' => 'ID tidak valid']);
        exit();
    }

    $query = "SELECT u.id_user, u.nama_lengkap, u.username, g.id_jenjang
              FROM users u 
              JOIN guru g ON u.id_user = g.id_user 
              WHERE u.id_user = $id_user";
              
    $result = mysqli_query($koneksi, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        header('Content-Type: application/json');
        echo json_encode($data);
    } else {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['error' => 'Data tidak ditemukan']);
    }
    exit();
}
?>
