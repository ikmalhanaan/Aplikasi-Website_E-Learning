<?php
include 'layout/header.php';

// Logika notifikasi
$pesan = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'sukses_buat') {
        $pesan = '<div class="alert alert-success">Quiz baru berhasil dibuat. Silakan tambahkan soal.</div>';
    } elseif ($_GET['status'] == 'sukses_hapus') {
        $pesan = '<div class="alert alert-success">Quiz berhasil dihapus.</div>';
    } elseif ($_GET['status'] == 'gagal') {
        $pesan = '<div class="alert alert-danger">Terjadi kesalahan.</div>';
    }
}

// Ambil data mapel untuk dropdown
$mapel_list = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran ORDER BY nama_mapel");
$id_guru_login = $_SESSION['guru_id'];
?>

<h2 class="mb-4">Manajemen Quiz</h2>
<?php echo $pesan; ?>

<div class="card card-custom shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Quiz Anda</h6>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#tambahQuizModal">
            <i class="fas fa-plus"></i> Buat Quiz Baru
        </button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Quiz</th>
                        <th>Mata Pelajaran</th>
                        <th>Jumlah Soal</th>
                        <th>Tanggal Dibuat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query_quiz = "SELECT q.*, mp.nama_mapel, (SELECT COUNT(*) FROM quiz_soal qs WHERE qs.id_quiz = q.id_quiz) as jumlah_soal 
                                   FROM quiz q
                                   JOIN mata_pelajaran mp ON q.id_mapel = mp.id_mapel
                                   WHERE q.id_guru = {$id_guru_login}
                                   ORDER BY q.tgl_dibuat DESC";
                    $result_quiz = mysqli_query($koneksi, $query_quiz);
                    $no = 1;
                    if(mysqli_num_rows($result_quiz) > 0){
                        while($quiz = mysqli_fetch_assoc($result_quiz)){
                            $id_quiz = $quiz['id_quiz'];
                            $judul = htmlspecialchars($quiz['judul_quiz']);
                            $mapel = htmlspecialchars($quiz['nama_mapel']);
                            $jumlah_soal = $quiz['jumlah_soal'];
                            $tgl_dibuat = date('d M Y', strtotime($quiz['tgl_dibuat']));

                            // PERBAIKAN DI BAWAH INI: Menggunakan 'echo' dengan tanda kutip tunggal
                            echo '<tr>
                                    <td>'.$no++.'</td>
                                    <td>'.$judul.'</td>
                                    <td>'.$mapel.'</td>
                                    <td>'.$jumlah_soal.'</td>
                                    <td>'.$tgl_dibuat.'</td>
                                    <td>
                                        <a href="quiz_soal.php?id_quiz='.$id_quiz.'" class="btn btn-success btn-sm">
                                            <i class="fas fa-list-ol"></i> Kelola Soal
                                        </a>
                                        <a href="proses/quiz_proses.php?aksi=hapus_quiz&id_quiz='.$id_quiz.'" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus quiz ini dan semua soal di dalamnya?\')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </a>
                                    </td>
                                  </tr>';
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>Anda belum membuat quiz.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Quiz -->
<div class="modal fade" id="tambahQuizModal" tabindex="-1" aria-labelledby="tambahQuizModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahQuizModalLabel">Form Buat Quiz Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proses/quiz_proses.php?aksi=tambah_quiz" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="judul_quiz" class="form-label">Judul Quiz</label>
                        <input type="text" class="form-control" id="judul_quiz" name="judul_quiz" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_mapel" class="form-label">Mata Pelajaran</label>
                        <select class="form-select" name="id_mapel" required>
                            <option value="">-- Pilih Mapel --</option>
                            <?php
                            mysqli_data_seek($mapel_list, 0);
                            while($mapel = mysqli_fetch_assoc($mapel_list)){
                                echo "<option value='{$mapel['id_mapel']}'>".htmlspecialchars($mapel['nama_mapel'])."</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi (Opsional)</label>
                        <textarea class="form-control" name="deskripsi" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan dan Lanjutkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
