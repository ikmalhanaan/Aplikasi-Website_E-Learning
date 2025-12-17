<?php
include 'layout/header.php';

$pesan = '';
if (isset($_GET['status']) && $_GET['status'] == 'sukses_hapus') {
    $pesan = '<div class="alert alert-success">Quiz berhasil dihapus!</div>';
} elseif (isset($_GET['status'])) {
    $pesan = '<div class="alert alert-danger">Terjadi kesalahan.</div>';
}
?>

<h2 class="mb-4">Manajemen Quiz (Monitoring)</h2>
<?php echo $pesan; ?>

<div class="card card-custom shadow-sm">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Semua Quiz</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Quiz</th>
                        <th>Mapel</th>
                        <th>Guru</th>
                        <th>Jenjang</th>
                        <th>Jml Soal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT q.*, mp.nama_mapel, u.nama_lengkap AS nama_guru, j.nama_jenjang, 
                              (SELECT COUNT(*) FROM quiz_soal WHERE id_quiz = q.id_quiz) as jumlah_soal
                              FROM quiz q
                              JOIN mata_pelajaran mp ON q.id_mapel = mp.id_mapel
                              JOIN guru g ON q.id_guru = g.id_guru
                              JOIN users u ON g.id_user = u.id_user
                              JOIN jenjang j ON g.id_jenjang = j.id_jenjang
                              ORDER BY q.tgl_dibuat DESC";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $id_quiz = $row['id_quiz'];
                            $judul = htmlspecialchars($row['judul_quiz']);
                            $mapel = htmlspecialchars($row['nama_mapel']);
                            $guru = htmlspecialchars($row['nama_guru']);
                            $jenjang = htmlspecialchars($row['nama_jenjang']);
                            $jumlah_soal = $row['jumlah_soal'];
                            
                            // PERBAIKAN DI BAWAH INI: Menggunakan 'echo' dengan tanda kutip tunggal
                            echo '<tr>
                                    <td>'.$no++.'</td>
                                    <td>'.$judul.'</td>
                                    <td>'.$mapel.'</td>
                                    <td>'.$guru.'</td>
                                    <td>'.$jenjang.'</td>
                                    <td>'.$jumlah_soal.'</td>
                                    <td>
                                        <a href="quiz_soal.php?id_quiz='.$id_quiz.'" class="btn btn-info btn-sm">
                                            <i class="fas fa-eye"></i> Lihat Soal
                                        </a>
                                        <a href="proses/quiz_proses.php?aksi=hapus_quiz&id_quiz='.$id_quiz.'" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus quiz ini dan semua soal di dalamnya?\')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                  </tr>';
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>Belum ada quiz yang dibuat oleh guru.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
