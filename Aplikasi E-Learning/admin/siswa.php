<?php
include 'layout/header.php';

// Logika untuk menampilkan pesan notifikasi
$pesan = '';
if(isset($_GET['status'])){
    if($_GET['status'] == 'sukses_hapus'){
        $pesan = "<div class='alert alert-success'>Data siswa berhasil dihapus.</div>";
    } elseif ($_GET['status'] == 'gagal_hapus'){
        $pesan = "<div class='alert alert-danger'>Gagal menghapus data siswa.</div>";
    }
}
?>

<h2 class="mb-4">Manajemen Siswa</h2>

<?php echo $pesan; ?>

<div class="card card-custom shadow-sm">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Siswa Terdaftar</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Jenjang</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query untuk mengambil data siswa beserta nama jenjangnya
                    $query_siswa = "SELECT s.id_siswa, s.nama_lengkap, s.username, s.email, j.nama_jenjang 
                                    FROM siswa s 
                                    JOIN jenjang j ON s.id_jenjang = j.id_jenjang 
                                    ORDER BY s.id_siswa DESC";
                    $result_siswa = mysqli_query($koneksi, $query_siswa);
                    $no = 1;

                    if (mysqli_num_rows($result_siswa) > 0) {
                        while ($siswa = mysqli_fetch_assoc($result_siswa)) {
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td>" . htmlspecialchars($siswa['nama_lengkap']) . "</td>";
                            echo "<td>" . htmlspecialchars($siswa['username']) . "</td>";
                            echo "<td>" . htmlspecialchars($siswa['email']) . "</td>";
                            echo "<td>" . htmlspecialchars($siswa['nama_jenjang']) . "</td>";
                            echo "<td>
                                    <a href='#' class='btn btn-sm btn-info disabled'>Detail</a>
                                    <!-- Logika Hapus bisa ditambahkan di sini, menunjuk ke file proses -->
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>Belum ada siswa yang mendaftar.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
include 'layout/footer.php';
?>
