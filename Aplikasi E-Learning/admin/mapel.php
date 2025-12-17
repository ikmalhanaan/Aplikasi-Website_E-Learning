<?php
include 'layout/header.php';

// Logika notifikasi
$pesan = '';
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    if ($status == 'sukses_tambah') {
        $pesan = '<div class="alert alert-success">Mata pelajaran berhasil ditambahkan!</div>';
    } elseif ($status == 'sukses_edit') {
        $pesan = '<div class="alert alert-success">Mata pelajaran berhasil diperbarui!</div>';
    } elseif ($status == 'sukses_hapus') {
        $pesan = '<div class="alert alert-success">Mata pelajaran berhasil dihapus!</div>';
    } elseif ($status == 'gagal') {
        $pesan = '<div class="alert alert-danger">Terjadi kesalahan.</div>';
    } elseif ($status == 'gagal_hapus_terkait') {
        $pesan = '<div class="alert alert-danger">Gagal menghapus. Mata pelajaran ini mungkin sedang digunakan di materi atau quiz.</div>';
    }
}
?>

<h2 class="mb-4">Manajemen Mata Pelajaran</h2>
<?php echo $pesan; ?>

<div class="row">
    <!-- Form Tambah/Edit -->
    <div class="col-md-4">
        <div class="card card-custom shadow-sm mb-4">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary" id="form-title">Tambah Mata Pelajaran</h6>
            </div>
            <div class="card-body">
                <form action="proses/mapel_proses.php" method="POST" id="mapel-form">
                    <input type="hidden" name="id_mapel" id="id_mapel">
                    <input type="hidden" name="aksi" id="aksi" value="tambah">

                    <div class="mb-3">
                        <label for="nama_mapel" class="form-label">Nama Mata Pelajaran</label>
                        <input type="text" class="form-control" name="nama_mapel" id="nama_mapel" required>
                    </div>
                    <button type="submit" class="btn btn-primary" id="submit-btn">Simpan</button>
                    <button type="button" class="btn btn-secondary" id="cancel-btn" style="display: none;" onclick="resetForm()">Batal Edit</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Mapel -->
    <div class="col-md-8">
        <div class="card card-custom shadow-sm">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Mata Pelajaran</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Mata Pelajaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query_mapel = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran ORDER BY nama_mapel ASC");
                            $no = 1;
                            if(mysqli_num_rows($query_mapel) > 0) {
                                while($mapel = mysqli_fetch_assoc($query_mapel)) {
                                    $id = $mapel['id_mapel'];
                                    // Penting: Escape nama mapel untuk JS jika mengandung tanda kutip
                                    $nama_js = htmlspecialchars($mapel['nama_mapel'], ENT_QUOTES);
                                    $nama_html = htmlspecialchars($mapel['nama_mapel']);
                                    
                                    // Menggunakan 'echo' dengan tanda kutip tunggal sebagai pembungkus
                                    // Ini adalah perbaikan utama untuk menghindari parse error
                                    echo '<tr>
                                            <td>'.$no.'</td>
                                            <td>'.$nama_html.'</td>
                                            <td>
                                                <button class="btn btn-warning btn-sm" onclick="editForm(\''.$id.'\', \''.$nama_js.'\')">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                <a href="proses/mapel_proses.php?aksi=hapus&id='.$id.'" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus mata pelajaran ini?\')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                            </td>
                                          </tr>';
                                    $no++;
                                }
                            } else {
                                echo "<tr><td colspan='3' class='text-center'>Belum ada data.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$script = "
<script>
function editForm(id, nama) {
    document.getElementById('form-title').innerText = 'Edit Mata Pelajaran';
    document.getElementById('id_mapel').value = id;
    document.getElementById('aksi').value = 'edit';
    document.getElementById('nama_mapel').value = nama;
    document.getElementById('submit-btn').innerText = 'Simpan Perubahan';
    document.getElementById('cancel-btn').style.display = 'inline-block';
    document.getElementById('nama_mapel').focus();
}

function resetForm() {
    document.getElementById('form-title').innerText = 'Tambah Mata Pelajaran';
    document.getElementById('mapel-form').reset();
    document.getElementById('id_mapel').value = '';
    document.getElementById('aksi').value = 'tambah';
    document.getElementById('submit-btn').innerText = 'Simpan';
    document.getElementById('cancel-btn').style.display = 'none';
}
</script>
";
include 'layout/footer.php';
echo $script;
?>
