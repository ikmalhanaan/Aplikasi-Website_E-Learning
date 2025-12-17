<?php
header('Content-Type: application/json');
require_once '../config/koneksi.php';
require_once 'register_siswa.php'; // Impor fungsi send_json_response

if (!isset($_GET['id_jenjang'])) {
    send_json_response(400, 'Parameter id_jenjang diperlukan.');
}
$id_jenjang = (int)$_GET['id_jenjang'];

$query = "SELECT 
            q.id_quiz,
            q.judul_quiz,
            q.deskripsi,
            mp.nama_mapel,
            u.nama_lengkap as nama_guru,
            (SELECT COUNT(*) FROM quiz_soal WHERE id_quiz = q.id_quiz) as jumlah_soal
          FROM quiz q
          JOIN mata_pelajaran mp ON q.id_mapel = mp.id_mapel
          JOIN guru g ON q.id_guru = g.id_guru
          JOIN users u ON g.id_user = u.id_user
          WHERE g.id_jenjang = ? AND (SELECT COUNT(*) FROM quiz_soal WHERE id_quiz = q.id_quiz) > 0
          ORDER BY q.tgl_dibuat DESC";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_jenjang);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$quizzes = mysqli_fetch_all($result, MYSQLI_ASSOC);

send_json_response(200, 'Daftar quiz berhasil diambil.', $quizzes);
?>
