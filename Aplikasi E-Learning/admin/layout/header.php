<?php
session_start();
// Include file koneksi
require_once '../config/koneksi.php';

// Cek apakah user sudah login dan levelnya adalah admin
if (!isset($_SESSION['user_id']) || $_SESSION['level'] != 'admin') {
    header("Location: ../index.php"); // Redirect ke halaman login jika tidak memenuhi syarat
    exit();
}

$user_id = $_SESSION['user_id'];
$nama_lengkap = $_SESSION['nama_lengkap'];

// Fungsi untuk membuat link aktif di sidebar
function is_active($page_name) {
    $current_page = basename($_SERVER['PHP_SELF']);
    if ($current_page == $page_name) {
        return 'active';
    }
    return '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - E-Learning</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .wrapper {
            display: flex;
        }
        #sidebar {
            min-width: 250px;
            max-width: 250px;
            background: #343a40;
            color: #fff;
            transition: all 0.3s;
        }
        #sidebar.active {
            margin-left: -250px;
        }
        #sidebar .sidebar-header {
            padding: 20px;
            background: #212529;
            text-align: center;
        }
        #sidebar ul.components {
            padding: 20px 0;
            border-bottom: 1px solid #47748b;
        }
        #sidebar ul p {
            color: #fff;
            padding: 10px;
        }
        #sidebar ul li a {
            padding: 15px;
            font-size: 1.1em;
            display: block;
            color: #adb5bd;
            text-decoration: none;
        }
        #sidebar ul li a:hover {
            color: #fff;
            background: #495057;
        }
        #sidebar ul li.active>a,
        a[aria-expanded="true"] {
            color: #fff;
            background: #212529;
        }
        #content {
            width: 100%;
            padding: 20px;
            min-height: 100vh;
            transition: all 0.3s;
        }
        .navbar {
            padding: 15px 10px;
            background: #fff;
            border: none;
            border-radius: 0;
            margin-bottom: 40px;
            box-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
        }
        .card-custom {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<div class="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">
            <h3>E-Learning</h3>
            <strong>EL</strong>
        </div>

        <ul class="list-unstyled components">
            <li class="<?php echo is_active('index.php'); ?>">
                <a href="index.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="<?php echo is_active('guru.php'); ?>">
                <a href="guru.php">
                    <i class="fas fa-chalkboard-teacher"></i> Manajemen Guru
                </a>
            </li>
            <li class="<?php echo is_active('siswa.php'); ?>">
                <a href="siswa.php">
                    <i class="fas fa-user-graduate"></i> Manajemen Siswa
                </a>
            </li>
            <li class="<?php echo is_active('mapel.php'); ?>">
                <a href="mapel.php">
                    <i class="fas fa-book"></i> Mata Pelajaran
                </a>
            </li>
            <li class="<?php echo is_active('materi.php'); ?>">
                <a href="materi.php">
                    <i class="fas fa-file-alt"></i> Materi Pembelajaran
                </a>
            </li>
            <li class="<?php echo is_active('quiz.php'); ?>">
                <a href="quiz.php">
                    <i class="fas fa-question-circle"></i> Manajemen Quiz
                </a>
            </li>
        </ul>

        <ul class="list-unstyled CTAs">
            <li>
                <a href="../logout.php" class="logout btn btn-danger text-white mx-3">Logout</a>
            </li>
        </ul>
    </nav>

    <!-- Page Content -->
    <div id="content">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <button type="button" id="sidebarCollapse" class="btn btn-dark">
                    <i class="fas fa-align-left"></i>
                </button>
                <div class="ms-auto">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <span class="nav-link">
                                <i class="fas fa-user"></i> Halo, <?php echo htmlspecialchars($nama_lengkap); ?>
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        
        <div class="container-fluid">
