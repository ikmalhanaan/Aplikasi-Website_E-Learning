<?php
include 'layout/header.php';

// Ambil data mapel untuk dropdown
$mapel_list = mysqli_query($koneksi, "SELECT * FROM mata_pelajaran ORDER BY nama_mapel");

// Proses form jika ada data yang dikirim (tambah/edit)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari form
    $id_materi = isset($_POST['id_materi']) ? $_POST['id_materi'] : null;
    $judul_materi = sanitize($koneksi, $_POST['judul_materi']);
    $id_mapel = sanitize($koneksi, $_POST['id_mapel']);
    $deskripsi_materi = sanitize($koneksi, $_POST['deskripsi_materi']);
    $link_video = sanitize($koneksi, $_POST['link_video']);
    
    // Data dari session
    $id_guru = $_SESSION['guru_id'];
    $id_jenjang = $_SESSION['jenjang_id'];

    // Logika untuk upload file (jika ada)
    $file_materi = '';
    if (isset($_FILES['file_materi']) && $_FILES['file_materi']['error'] == 0) {
        $target_dir = "../uploads/materi/";
        // Buat nama file yang unik untuk menghindari penimpaan
        $file_name = time() . '_' . basename($_FILES["file_materi"]["name"]);
        $target_file = $target_dir . $file_name;
        
        // Pindahkan file ke folder uploads
        if (move_uploaded_file($_FILES["file_materi"]["tmp_name"], $target_file)) {
            $file_materi = $file_name;
        } else {
            echo "<div class='alert alert-danger'>Gagal mengupload file.</div>";
        }
    }

    // Tentukan aksi: INSERT (tambah) atau UPDATE (edit)
    if ($id_materi) {
        // --- PROSES EDIT ---
        $query_update = "UPDATE materi SET 
            judul_materi = '$judul_materi', 
            id_mapel = '$id_mapel', 
            deskripsi_materi = '$deskripsi_materi', 
            link_video = '$link_video'";
        
        // Jika ada file baru diupload, update juga nama filenya
        if ($file_materi != '') {
            // Hapus file lama jika ada
            $old_file_query = mysqli_query($koneksi, "SELECT file_materi FROM materi WHERE id_materi = $id_materi");
            $old_file_data = mysqli_fetch_assoc($old_file_query);
            if ($old_file_data['file_materi'] && file_exists($target_dir . $old_file_data['file_materi'])) {
                unlink($target_dir . $old_file_data['file_materi']);
            }
            $query_update .= ", file_materi = '$file_materi'";
        }
        
        $query_update .= " WHERE id_materi = $id_materi AND id_guru = $id_guru";
        
        if(mysqli_query($koneksi, $query_update)) {
            echo "<div class='alert alert-success'>Materi berhasil diperbarui.</div>";
        } else {
            echo "<div class='alert alert-danger'>Gagal memperbarui materi: " . mysqli_error($koneksi) . "</div>";
        }

    } else {
        // --- PROSES TAMBAH ---
        $query_insert = "INSERT INTO materi (id_guru, id_mapel, id_jenjang, judul_materi, deskripsi_materi, link_video, file_materi, tgl_upload) 
                         VALUES ('$id_guru', '$id_mapel', '$id_jenjang', '$judul_materi', '$deskripsi_materi', '$link_video', '$file_materi', NOW())";
        
        if(mysqli_query($koneksi, $query_insert)) {
            echo "<div class='alert alert-success'>Materi baru berhasil ditambahkan.</div>";
        } else {
            echo "<div class='alert alert-danger'>Gagal menambahkan materi: " . mysqli_error($koneksi) . "</div>";
        }
    }
}

// Proses Hapus
if (isset($_GET['aksi']) && $_GET['aksi'] == 'hapus') {
    $id_hapus = (int)$_GET['id'];
    $id_guru = $_SESSION['guru_id'];

    // Hapus file terkait jika ada sebelum menghapus record dari DB
    $file_query = mysqli_query($koneksi, "SELECT file_materi FROM materi WHERE id_materi = $id_hapus AND id_guru = $id_guru");
    if(mysqli_num_rows($file_query) > 0){
        $file_data = mysqli_fetch_assoc($file_query);
        $file_path = "../uploads/materi/" . $file_data['file_materi'];
        if ($file_data['file_materi'] && file_exists($file_path)) {
            unlink($file_path);
        }

        // Hapus record dari database
        $query_hapus = "DELETE FROM materi WHERE id_materi = $id_hapus AND id_guru = $id_guru";
        if (mysqli_query($koneksi, $query_hapus)) {
            echo "<div class='alert alert-success'>Materi berhasil dihapus.</div>";
        } else {
            echo "<div class='alert alert-danger'>Gagal menghapus materi.</div>";
        }
    }
}

// Ambil data materi milik guru yang login
$id_guru = $_SESSION['guru_id'];
$query_materi = "SELECT m.*, mp.nama_mapel 
                 FROM materi m
                 JOIN mata_pelajaran mp ON m.id_mapel = mp.id_mapel
                 WHERE m.id_guru = $id_guru
                 ORDER BY m.tgl_upload DESC";
$result_materi = mysqli_query($koneksi, $query_materi);
?>

<h2 class="mb-4">Manajemen Materi</h2>

<!-- Form Tambah Materi -->
<div class="card card-custom shadow-sm mb-4">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Form Tambah/Edit Materi</h6>
    </div>
    <div class="card-body">
        <form action="materi.php" method="POST" enctype="multipart/form-data">
            <!-- Hidden input untuk ID saat edit -->
            <input type="hidden" name="id_materi" id="id_materi_form">

            <div class="mb-3">
                <label for="judul_materi" class="form-label">Judul Materi</label>
                <input type="text" class="form-control" id="judul_materi" name="judul_materi" required>
            </div>
            <div class="mb-3">
                <label for="id_mapel" class="form-label">Mata Pelajaran</label>
                <select class="form-control" name="id_mapel" id="id_mapel" required>
                    <option value="">-- Pilih Mata Pelajaran --</option>
                    <?php 
                    mysqli_data_seek($mapel_list, 0);
                    while($mapel = mysqli_fetch_assoc($mapel_list)): ?>
                        <option value="<?php echo $mapel['id_mapel']; ?>"><?php echo htmlspecialchars($mapel['nama_mapel']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="deskripsi_materi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi_materi" name="deskripsi_materi" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="link_video" class="form-label">Link Video (YouTube, dll)</label>
                <input type="url" class="form-control" id="link_video" name="link_video" placeholder="https://youtube.com/watch?v=xxxxx">
            </div>
            <div class="mb-3">
                <label for="file_materi" class="form-label">Upload File (PDF, DOC, PPT)</label>
                <input type="file" class="form-control" id="file_materi" name="file_materi">
                <small class="text-muted" id="file_info"></small>
            </div>
            <button type="submit" class="btn btn-primary">Simpan Materi</button>
            <button type="button" class="btn btn-secondary" onclick="resetForm()">Batal Edit</button>
        </form>
    </div>
</div>

<!-- Daftar Materi yang Sudah Diupload -->
<div class="card card-custom shadow-sm">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Materi Anda</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Materi</th>
                        <th>Mapel</th>
                        <th>Tanggal Upload</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result_materi) > 0): ?>
                        <?php $no = 1; while($materi = mysqli_fetch_assoc($result_materi)): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($materi['judul_materi']); ?></td>
                            <td><?php echo htmlspecialchars($materi['nama_mapel']); ?></td>
                            <td><?php echo date('d M Y, H:i', strtotime($materi['tgl_upload'])); ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick='editMateri(<?php echo json_encode($materi); ?>)'>
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <a href="materi.php?aksi=hapus&id=<?php echo $materi['id_materi']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus materi ini?')">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Anda belum mengunggah materi apapun.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
$script = "
<script>
function editMateri(data) {
    document.getElementById('id_materi_form').value = data.id_materi;
    document.getElementById('judul_materi').value = data.judul_materi;
    document.getElementById('id_mapel').value = data.id_mapel;
    document.getElementById('deskripsi_materi').value = data.deskripsi_materi;
    document.getElementById('link_video').value = data.link_video;
    
    // Tampilkan nama file yang ada jika ada
    if(data.file_materi) {
        document.getElementById('file_info').innerText = 'File saat ini: ' + data.file_materi + '. Upload file baru untuk menggantinya.';
    } else {
        document.getElementById('file_info').innerText = '';
    }

    // Scroll ke atas ke form
    window.scrollTo(0, 0);
}

function resetForm() {
    document.getElementById('id_materi_form').value = '';
    document.querySelector('form').reset();
    document.getElementById('file_info').innerText = '';
}
</script>
";

include 'layout/footer.php';
echo $script;
?>
