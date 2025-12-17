<?php
include 'layout/header.php';

// Validasi ID Quiz dari URL
if (!isset($_GET['id_quiz']) || empty($_GET['id_quiz'])) {
    echo "<div class='alert alert-danger'>ID Quiz tidak valid.</div>";
    include 'layout/footer.php';
    exit();
}
$id_quiz = (int)$_GET['id_quiz'];
$id_guru_login = $_SESSION['guru_id'];

// Ambil info quiz untuk verifikasi kepemilikan dan ditampilkan di judul
$query_info = "SELECT q.judul_quiz, mp.nama_mapel 
               FROM quiz q 
               JOIN mata_pelajaran mp ON q.id_mapel = mp.id_mapel
               WHERE q.id_quiz = $id_quiz AND q.id_guru = $id_guru_login";
$result_info = mysqli_query($koneksi, $query_info);

if (mysqli_num_rows($result_info) == 0) {
    echo "<div class='alert alert-danger'>Quiz tidak ditemukan atau Anda tidak memiliki akses.</div>";
    include 'layout/footer.php';
    exit();
}
$info_quiz = mysqli_fetch_assoc($result_info);
?>

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="quiz.php">Manajemen Quiz</a></li>
    <li class="breadcrumb-item active" aria-current="page">Kelola Soal</li>
  </ol>
</nav>

<h2 class="mb-2">Kelola Soal untuk: <?php echo htmlspecialchars($info_quiz['judul_quiz']); ?></h2>
<h5 class="text-muted mb-4"><?php echo htmlspecialchars($info_quiz['nama_mapel']); ?></h5>

<div class="row">
    <!-- Form Tambah/Edit Soal -->
    <div class="col-lg-4">
        <div class="card card-custom shadow-sm mb-4">
            <div class="card-header">
                <h6 id="form-soal-title" class="m-0 font-weight-bold text-primary">Tambah Soal Baru</h6>
            </div>
            <div class="card-body">
                <form id="form-soal" action="proses/quiz_proses.php?aksi=simpan_soal" method="POST">
                    <input type="hidden" name="id_quiz" value="<?php echo $id_quiz; ?>">
                    <input type="hidden" name="id_soal" id="id_soal">
                    
                    <div class="mb-3">
                        <label class="form-label">Pertanyaan</label>
                        <textarea name="pertanyaan" id="pertanyaan" class="form-control" rows="4" required></textarea>
                    </div>
                    
                    <label class="form-label">Opsi Jawaban</label>
                    <div class="input-group mb-2">
                        <span class="input-group-text">A</span>
                        <input type="text" name="opsi_a" id="opsi_a" class="form-control" required>
                    </div>
                     <div class="input-group mb-2">
                        <span class="input-group-text">B</span>
                        <input type="text" name="opsi_b" id="opsi_b" class="form-control" required>
                    </div>
                     <div class="input-group mb-2">
                        <span class="input-group-text">C</span>
                        <input type="text" name="opsi_c" id="opsi_c" class="form-control" required>
                    </div>
                     <div class="input-group mb-3">
                        <span class="input-group-text">D</span>
                        <input type="text" name="opsi_d" id="opsi_d" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jawaban Benar</label>
                        <select name="jawaban_benar" id="jawaban_benar" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="A">Opsi A</option>
                            <option value="B">Opsi B</option>
                            <option value="C">Opsi C</option>
                            <option value="D">Opsi D</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Skor</label>
                        <input type="number" name="skor" id="skor" class="form-control" value="10" required>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Soal</button>
                    <button type="button" class="btn btn-secondary" id="cancel-edit-btn" style="display:none;" onclick="resetForm()">Batal Edit</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Daftar Soal -->
    <div class="col-lg-8">
         <div class="card card-custom shadow-sm">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Soal</h6>
            </div>
            <div class="card-body">
                <?php
                $query_soal = mysqli_query($koneksi, "SELECT * FROM quiz_soal WHERE id_quiz = $id_quiz ORDER BY id_soal ASC");
                if(mysqli_num_rows($query_soal) > 0){
                    $no = 1;
                    while($soal = mysqli_fetch_assoc($query_soal)){
                        $pertanyaan = htmlspecialchars($soal['pertanyaan']);
                        $opsi_a = htmlspecialchars($soal['opsi_a']);
                        $opsi_b = htmlspecialchars($soal['opsi_b']);
                        $opsi_c = htmlspecialchars($soal['opsi_c']);
                        $opsi_d = htmlspecialchars($soal['opsi_d']);
                        $skor = $soal['skor'];
                        $jawaban = $soal['jawaban_benar'];
                        $id_soal_item = $soal['id_soal'];
                        
                        // PERBAIKAN: json_encode di-escape dengan benar
                        $json_soal = htmlspecialchars(json_encode($soal), ENT_QUOTES, 'UTF-8');

                        $li_class_a = ($jawaban == 'A') ? " class='fw-bold text-success'" : "";
                        $li_class_b = ($jawaban == 'B') ? " class='fw-bold text-success'" : "";
                        $li_class_c = ($jawaban == 'C') ? " class='fw-bold text-success'" : "";
                        $li_class_d = ($jawaban == 'D') ? " class='fw-bold text-success'" : "";
                        
                        // PERBAIKAN UTAMA: Menggunakan 'echo' dengan kutip tunggal
                        echo '<div class="mb-4 p-3 border rounded">
                                <p><strong>'.$no++.'. '.$pertanyaan.'</strong> (Skor: '.$skor.')</p>
                                <ul>
                                    <li'.$li_class_a.'>A. '.$opsi_a.'</li>
                                    <li'.$li_class_b.'>B. '.$opsi_b.'</li>
                                    <li'.$li_class_c.'>C. '.$opsi_c.'</li>
                                    <li'.$li_class_d.'>D. '.$opsi_d.'</li>
                                </ul>
                                <div>
                                    <button class="btn btn-sm btn-warning" onclick="editSoal('.$json_soal.')">Edit</button>
                                    <a href="proses/quiz_proses.php?aksi=hapus_soal&id_soal='.$id_soal_item.'&id_quiz='.$id_quiz.'" class="btn btn-sm btn-danger" onclick="return confirm(\'Yakin hapus soal ini?\')">Hapus</a>
                                </div>
                              </div>';
                    }
                } else {
                    echo "<p class='text-center'>Belum ada soal untuk quiz ini.</p>";
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php
$script = "
<script>
function editSoal(data){
    document.getElementById('form-soal-title').innerText = 'Edit Soal';
    document.getElementById('id_soal').value = data.id_soal;
    document.getElementById('pertanyaan').value = data.pertanyaan;
    document.getElementById('opsi_a').value = data.opsi_a;
    document.getElementById('opsi_b').value = data.opsi_b;
    document.getElementById('opsi_c').value = data.opsi_c;
    document.getElementById('opsi_d').value = data.opsi_d;
    document.getElementById('jawaban_benar').value = data.jawaban_benar;
    document.getElementById('skor').value = data.skor;
    document.getElementById('cancel-edit-btn').style.display = 'inline-block';
    window.scrollTo(0,0); // Scroll ke atas
}
function resetForm(){
    document.getElementById('form-soal-title').innerText = 'Tambah Soal Baru';
    document.getElementById('form-soal').reset();
    document.getElementById('id_soal').value = '';
    document.getElementById('cancel-edit-btn').style.display = 'none';
}
</script>
";
include 'layout/footer.php';
echo $script;
?>
