<?php
// Memasukkan header
include 'layout/header.php';

// Data guru dari session
$id_guru_login = $_SESSION['guru_id'];
$id_jenjang_login = $_SESSION['jenjang_id'];

// --- PENGAMBILAN DATA STATISTIK KHUSUS GURU ---

// 1. Jumlah Mata Pelajaran (di sini kita hitung mapel yang pernah di-post oleh guru)
$query_mapel = mysqli_query($koneksi, "SELECT COUNT(DISTINCT id_mapel) as total_mapel FROM materi WHERE id_guru = $id_guru_login");
$data_mapel = mysqli_fetch_assoc($query_mapel);
$total_mapel = $data_mapel['total_mapel'];

// 2. Jumlah Materi yang Diunggah
$query_materi = mysqli_query($koneksi, "SELECT COUNT(*) as total_materi FROM materi WHERE id_guru = $id_guru_login");
$data_materi = mysqli_fetch_assoc($query_materi);
$total_materi = $data_materi['total_materi'];

// 3. Jumlah Quiz yang Dibuat
$query_quiz = mysqli_query($koneksi, "SELECT COUNT(*) as total_quiz FROM quiz WHERE id_guru = $id_guru_login");
$data_quiz = mysqli_fetch_assoc($query_quiz);
$total_quiz = $data_quiz['total_quiz'];

?>

<!-- Judul Halaman -->
<h2 class="mb-4">Dashboard Guru</h2>

<!-- Baris untuk card statistik -->
<div class="row">
    <!-- Card Jumlah Mata Pelajaran -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card card-custom border-start-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Mata Pelajaran Diajarkan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_mapel; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Jumlah Materi -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card card-custom border-start-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Materi Diunggah</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_materi; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-upload fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Jumlah Quiz -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card card-custom border-start-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Quiz Dibuat</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_quiz; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-question-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Baris untuk grafik dan aktivitas terbaru -->
<div class="row">
    <div class="col-lg-12">
        <div class="card card-custom shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aktivitas Terbaru Anda</h6>
            </div>
            <div class="card-body">
                <p>Di sini akan ditampilkan histori upload materi atau pembuatan quiz terbaru oleh Anda.</p>
                <!-- Contoh histori bisa diambil dari tabel materi/quiz dengan ORDER BY tgl DESC -->
            </div>
        </div>
    </div>
</div>

<?php
// Memasukkan footer
include 'layout/footer.php';
?>
