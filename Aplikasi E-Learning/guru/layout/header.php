<?php
session_start();
require_once '../config/koneksi.php';

// Cek apakah user sudah login dan levelnya adalah guru
if (!isset($_SESSION['user_id']) || $_SESSION['level'] != 'guru') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$guru_id = $_SESSION['guru_id'];
$jenjang_id = $_SESSION['jenjang_id'];
$nama_lengkap = $_SESSION['nama_lengkap'];

// Ambil nama jenjang guru untuk ditampilkan di dashboard
$query_jenjang = mysqli_query($koneksi, "SELECT nama_jenjang FROM jenjang WHERE id_jenjang = $jenjang_id");
$data_jenjang = mysqli_fetch_assoc($query_jenjang);
$nama_jenjang = $data_jenjang['nama_jenjang'];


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
    <title>Dashboard Guru - E-Learning</title>
    <!-- Gunakan path absolut untuk aset agar konsisten -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Path ke CSS bisa dibuat relatif dari root atau menggunakan base URL nanti -->
    <link rel="stylesheet" href="../assets/css/style.css"> <!-- Kita akan buat file ini nanti -->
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
            background: #2c3e50; /* Warna yang sedikit berbeda untuk guru */
            color: #fff;
            transition: all 0.3s;
        }
        #sidebar.active {
            margin-left: -250px;
        }
        #sidebar .sidebar-header {
            padding: 20px;
            background: #1a252f;
            text-align: center;
        }
         #sidebar .sidebar-header h4 {
            font-size: 1.2rem;
            margin-bottom: 0;
        }
        #sidebar ul.components {
            padding: 20px 0;
        }
        #sidebar ul li a {
            padding: 15px;
            font-size: 1.1em;
            display: block;
            color: #bdc3c7;
            text-decoration: none;
        }
        #sidebar ul li a:hover {
            color: #fff;
            background: #34495e;
        }
        #sidebar ul li.active>a,
        a[aria-expanded="true"] {
            color: #fff;
            background: #1a252f;
        }
        #content {
            width: 100%;
            padding: 20px;
            min-height: 100vh;
        }
         .navbar {
            padding: 15px 10px;
            background: #fff;
            border-radius: 5px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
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
            <h3>Dashboard Guru</h3>
            <h4>Jenjang: <?php echo htmlspecialchars($nama_jenjang); ?></h4>
        </div>

        <ul class="list-unstyled components">
            <li class="<?php echo is_active('index.php'); ?>">
                <a href="index.php">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="<?php echo is_active('materi.php'); ?>">
                <a href="materi.php">
                    <i class="fas fa-book-open"></i> Manajemen Materi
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
