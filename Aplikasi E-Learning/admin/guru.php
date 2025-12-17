<?php
include 'layout/header.php';

$pesan = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] == 'sukses_tambah') {
        $pesan = '<div class="alert alert-success" role="alert">Data guru berhasil ditambahkan!</div>';
    } elseif ($_GET['status'] == 'sukses_edit') {
        $pesan = '<div class="alert alert-success" role="alert">Data guru berhasil diperbarui!</div>';
    } elseif ($_GET['status'] == 'sukses_hapus') {
        $pesan = '<div class="alert alert-success" role="alert">Data guru berhasil dihapus!</div>';
    } elseif ($_GET['status'] == 'gagal') {
         $pesan = '<div class="alert alert-danger" role="alert">Terjadi kesalahan!</div>';
    }
};

// Ambil semua data jenjang untuk dropdown
$jenjang_list = mysqli_query($koneksi, "SELECT * FROM jenjang");

?>

<h2 class="mb-4">Manajemen Guru</h2>

<?php echo $pesan; ?>

<div class="card card-custom shadow-sm">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Guru</h6>
     </div>
    <div class="card-body">
        <button type="button" class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#tambahGuruModal">
            <i class="fas fa-plus"></i> Tambah Guru
        </button>

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Jenjang</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $query = "SELECT u.id_user, u.nama_lengkap, u.username, j.nama_jenjang
                        FROM users u
                        JOIN guru g ON u.id_user = g.id_user
                        JOIN jenjang j ON g.id_jenjang = j.id_jenjang
                        WHERE u.level = 'guru'
                        ORDER BY u.nama_lengkap ASC";
                        $result = mysqli_query($koneksi, $query);
                        $no = 1;

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . htmlspecialchars($row['nama_lengkap']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['username']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['nama_jenjang']) . "</td>";
                                echo "<td>
                                    <button class='btn btn-warning btn-sm' data-bs-toggle='modal' data-bs-target='#editGuruModal' data-id='".$row['id_user']."'>
                                        <i class='fas fa-edit'></i> Edit
                                    </button>
                                    <a href='proses/guru_proses.php?aksi=hapus&id=" . $row['id_user'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Apakah Anda yakin ingin menghapus guru ini?\")'>
                                        <i class='fas fa-trash'></i> Hapus
                                    </a>
                                    </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' class='text-center'>Belum ada data guru.</td></tr>";
                        }
                        ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="tambahGuruModal" tabindex="-1" aria-labelledby="tambahGuruModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tambahGuruModalLabel">Form Tambah Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proses/guru_proses.php?aksi=tambah" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="id_jenjang" class="form-label">Jenjang Mengajar</label>
                        <select class="form-control" id="id_jenjang" name="id_jenjang" required>
                            <option value="">-- Pilih Jenjang --</option>
                            <?php
                            mysqli_data_seek($jenjang_list, 0);
                            while ($jenjang = mysqli_fetch_assoc($jenjang_list)) {
                                echo "<option value='" . $jenjang['id_jenjang'] . "'>" . htmlspecialchars($jenjang['nama_jenjang']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editGuruModal" tabindex="-1" aria-labelledby="editGuruModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editGuruModalLabel">Form Edit Guru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="proses/guru_proses.php?aksi=edit" method="POST">
                <div class="modal-body">
                    <input type="hidden" id="edit_id_user" name="id_user">
                    <div class="mb-3">
                        <label for="edit_nama_lengkap" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="edit_nama_lengkap" name="nama_lengkap" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="edit_username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_password" class="form-label">Password Baru (opsional)</label>
                        <input type="password" class="form-control" id="edit_password" name="password">
                        <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password.</small>
                    </div>
                    <div class="mb-3">
                        <label for="edit_id_jenjang" class="form-label">Jenjang Mengajar</label>
                        <select class="form-control" id="edit_id_jenjang" name="id_jenjang" required>
                            <?php
                            mysqli_data_seek($jenjang_list, 0); // Reset pointer
                            while ($jenjang = mysqli_fetch_assoc($jenjang_list)) {
                                echo "<option value='" . $jenjang['id_jenjang'] . "'>" . htmlspecialchars($jenjang['nama_jenjang']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php
// Skrip JS untuk mengisi data modal edit
$script_edit = "
<script>
document.addEventListener('DOMContentLoaded', function() {
    var editGuruModal = document.getElementById('editGuruModal');
    editGuruModal.addEventListener('show.bs.modal', function(event) {
        var button = event.relatedTarget;
        var id = button.getAttribute('data-id');

        // Lakukan AJAX request untuk mendapatkan data guru
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'proses/guru_proses.php?aksi=get_data&id=' + id, true);
        xhr.onload = function() {
            if (this.status === 200) {
                var data = JSON.parse(this.responseText);
                var modal = editGuruModal;
                modal.querySelector('#edit_id_user').value = data.id_user;
                modal.querySelector('#edit_nama_lengkap').value = data.nama_lengkap;
                modal.querySelector('#edit_username').value = data.username;
                modal.querySelector('#edit_id_jenjang').value = data.id_jenjang;
            }
        };
        xhr.send();
    });
});
</script>
";

include 'layout/footer.php';
// Tambahkan script JS khusus halaman ini ke footer
echo $script_edit;
?>