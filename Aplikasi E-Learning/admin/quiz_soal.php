<?php
include 'layout/header.php';

// Validasi ID Quiz
if (!isset($_GET['id_quiz']) || empty($_GET['id_quiz'])) {
    echo "<div class='alert alert-danger'>ID Quiz tidak valid.</div>";
    include 'layout/footer.php';
    exit();
}
$id_quiz = (int)$_GET['id_quiz'];

// Ambil info quiz
$query_info = "SELECT q.judul_quiz, mp.nama_mapel, u.nama_lengkap as nama_guru
               FROM quiz q 
               JOIN mata_pelajaran mp ON q.id_mapel = mp.id_mapel
               JOIN guru g ON q.id_guru = g.id_guru
               JOIN users u ON g.id_user = u.id_user
               WHERE q.id_quiz = $id_quiz";
$result_info = mysqli_query($koneksi, $query_info);

// Tambahkan pengecekan error untuk query info quiz
if (!$result_info) {
    die("Error fetching quiz info: " . mysqli_error($koneksi));
}

if (mysqli_num_rows($result_info) == 0) {
    echo "<div class='alert alert-danger'>Quiz tidak ditemukan.</div>";
    include 'layout/footer.php';
    exit();
}
$info_quiz = mysqli_fetch_assoc($result_info);
?>

<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="quiz.php">Manajemen Quiz</a></li>
    <li class="breadcrumb-item active" aria-current="page">Lihat Soal</li>
  </ol>
</nav>

<h2 class="mb-2">Melihat Soal untuk: <?php echo htmlspecialchars($info_quiz['judul_quiz']); ?></h2>
<h5 class="text-muted mb-4">
    Mapel: <?php echo htmlspecialchars($info_quiz['nama_mapel']); ?> | 
    Guru: <?php echo htmlspecialchars($info_quiz['nama_guru']); ?>
</h5>


<div class="card card-custom shadow-sm">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Soal</h6>
    </div>
    <div class="card-body">
        <?php
        $query_soal_text = "SELECT * FROM quiz_soal WHERE id_quiz = $id_quiz ORDER BY id_soal ASC";
        $result_soal = mysqli_query($koneksi, $query_soal_text);

        // Debugging: Hentikan eksekusi dan tampilkan error jika query gagal
        if (!$result_soal) {
            die("DATABASE QUERY FAILED: " . mysqli_error($koneksi));
        }
        
        if (mysqli_num_rows($result_soal) > 0) {
            $no = 1;
            while ($soal = mysqli_fetch_assoc($result_soal)) {
                $jawaban = $soal['jawaban_benar'];
                echo "<div class='mb-4 p-3 border rounded'>";
                echo "<p><strong>{$no}. ".htmlspecialchars($soal['pertanyaan'])."</strong> (Skor: {$soal['skor']})</p>";
                echo "<ul>";
                echo "<li".($jawaban == 'A' ? " class='fw-bold text-success'" : "").">A. ".htmlspecialchars($soal['opsi_a'])."</li>";
                echo "<li".($jawaban == 'B' ? " class='fw-bold text-success'" : "").">B. ".htmlspecialchars($soal['opsi_b'])."</li>";
                echo "<li".($jawaban == 'C' ? " class='fw-bold text-success'" : "").">C. ".htmlspecialchars($soal['opsi_c'])."</li>";
                echo "<li".($jawaban == 'D' ? " class='fw-bold text-success'" : "").">D. ".htmlspecialchars($soal['opsi_d'])."</li>";
                echo "</ul>";
                echo "</div>";
                $no++;
            }
        } else {
            echo "<p class='text-center'>Belum ada soal untuk quiz ini.</p>";
        }
        ?>
    </div>
</div>

<?php include 'layout/footer.php'; ?>
