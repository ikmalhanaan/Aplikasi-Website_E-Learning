<?php
include 'layout/header.php';

// Logika notifikasi
$pesan = '';
if (isset($_GET['status']) && $_GET['status'] == 'sukses_hapus') {
    $pesan = '<div class="alert alert-success">Materi berhasil dihapus!</div>';
} elseif (isset($_GET['status']) && $_GET['status'] == 'gagal') {
    $pesan = '<div class="alert alert-danger">Terjadi kesalahan.</div>';
}
?>

<h2 class="mb-4">Manajemen Materi (Monitoring)</h2>
<?php echo $pesan; ?>

<div class="card card-custom shadow-sm">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Semua Materi</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Materi</th>
                        <th>Mapel</th>
                        <th>Guru</th>
                        <th>Jenjang</th>
                        <th>Tgl Upload</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT m.*, mp.nama_mapel, u.nama_lengkap AS nama_guru, j.nama_jenjang
                              FROM materi m
                              JOIN mata_pelajaran mp ON m.id_mapel = mp.id_mapel
                              JOIN guru g ON m.id_guru = g.id_guru
                              JOIN users u ON g.id_user = u.id_user
                              JOIN jenjang j ON g.id_jenjang = j.id_jenjang
                              ORDER BY m.tgl_upload DESC";
                    $result = mysqli_query($koneksi, $query);
                    $no = 1;
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $id_materi = $row['id_materi'];
                            $judul = htmlspecialchars($row['judul_materi']);
                            $mapel = htmlspecialchars($row['nama_mapel']);
                            $guru = htmlspecialchars($row['nama_guru']);
                            $jenjang = htmlspecialchars($row['nama_jenjang']);
                            $tgl = date('d M Y, H:i', strtotime($row['tgl_upload']));

                            $link_video = $row['link_video'] ? "<a href='{$row['link_video']}' target='_blank' class='btn btn-sm btn-info'><i class='fab fa-youtube'></i> Video</a>" : "";
                            $file_materi = $row['file_materi'] ? "<a href='../uploads/materi/{$row['file_materi']}' target='_blank' class='btn btn-sm btn-secondary'><i class='fas fa-download'></i> File</a>" : "";
                            
                            // PERBAIKAN DI BAWAH INI: `onclick` menggunakan tanda kutip tunggal
                            echo '<tr>
                                    <td>'.$no++.'</td>
                                    <td>'.$judul.'</td>
                                    <td>'.$mapel.'</td>
                                    <td>'.$guru.'</td>
                                    <td>'.$jenjang.'</td>
                                    <td>'.$tgl.'</td>
                                    <td>
                                        '.$link_video.' '.$file_materi.'
                                        <a href="proses/materi_proses.php?aksi=hapus&id='.$id_materi.'" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus materi ini secara permanen?\')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                  </tr>';
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center'>Belum ada materi yang diunggah oleh guru.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
