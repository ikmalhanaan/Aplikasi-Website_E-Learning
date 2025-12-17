<?php
// Memasukkan header
include 'layout/header.php';

// Ambil data statistik dari database
// 1. Jumlah Siswa
$query_siswa = mysqli_query($koneksi, "SELECT COUNT(*) as total_siswa FROM siswa");
$data_siswa = mysqli_fetch_assoc($query_siswa);
$total_siswa = $data_siswa['total_siswa'];

// 2. Jumlah Guru
$query_guru = mysqli_query($koneksi, "SELECT COUNT(*) as total_guru FROM guru");
$data_guru = mysqli_fetch_assoc($query_guru);
$total_guru = $data_guru['total_guru'];

// 3. Jumlah Jenjang
$query_jenjang = mysqli_query($koneksi, "SELECT COUNT(*) as total_jenjang FROM jenjang");
$data_jenjang = mysqli_fetch_assoc($query_jenjang);
$total_jenjang = $data_jenjang['total_jenjang'];

// 4. Jumlah Materi
$query_materi = mysqli_query($koneksi, "SELECT COUNT(*) as total_materi FROM materi");
$data_materi = mysqli_fetch_assoc($query_materi);
$total_materi = $data_materi['total_materi'];

?>

<!-- Judul Halaman -->
<h2 class="mb-4">Dashboard Admin</h2>

<!-- Baris untuk card statistik -->
<div class="row">
    <!-- Card Jumlah Siswa -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom border-start-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Jumlah Siswa</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_siswa; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Jumlah Guru -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom border-start-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Jumlah Guru</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_guru; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chalkboard-teacher fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Jumlah Jenjang -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom border-start-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Jumlah Jenjang</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_jenjang; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-school fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Jumlah Materi -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card card-custom border-start-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Materi Pembelajaran</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $total_materi; ?></div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-book-open fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Baris untuk grafik -->
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card card-custom shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Grafik Aktivitas</h6>
            </div>
            <div class="card-body">
                <p>Data grafik akan ditampilkan di sini. Anda bisa menggunakan Chart.js untuk membuat visualisasi data siswa yang mendaftar, materi yang diunggah, dll.</p>
                <canvas id="myAreaChart"></canvas>
            </div>
        </div>
    </div>
     <div class="col-lg-4 mb-4">
        <div class="card card-custom shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Histori Terbaru</h6>
            </div>
            <div class="card-body">
                <p>Histori aktivitas guru dan siswa akan muncul di sini.</p>
                <!-- Contoh histori -->
                <div class="list-group list-group-flush">
                    <a href="#" class="list-group-item list-group-item-action">Guru 'Budi' mengunggah materi baru.</a>
                    <a href="#" class="list-group-item list-group-item-action">Siswa 'Ani' mendaftar.</a>
                    <a href="#" class="list-group-item list-group-item-action">Guru 'Citra' membuat quiz baru.</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Script untuk Chart.js (contoh)
$script = "
<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('myAreaChart').getContext('2d');
    var myAreaChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul'],
            datasets: [{
                label: 'Siswa Mendaftar',
                lineTension: 0.3,
                backgroundColor: 'rgba(78, 115, 223, 0.05)',
                borderColor: 'rgba(78, 115, 223, 1)',
                pointRadius: 3,
                pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                pointBorderColor: 'rgba(78, 115, 223, 1)',
                pointHoverRadius: 3,
                pointHoverBackgroundColor: 'rgba(78, 115, 223, 1)',
                pointHoverBorderColor: 'rgba(78, 115, 223, 1)',
                data: [0, 5, 15, 10, 25, 20, 30], // Data contoh
            }],
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
";

// Memasukkan footer
include 'layout/footer.php';
// Menambahkan skrip khusus halaman ini
if (isset($script)) {
    echo $script;
}
?>
