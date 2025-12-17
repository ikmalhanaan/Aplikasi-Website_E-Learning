<?php
header('Content-Type: application/json');
require_once '../config/koneksi.php';
require_once 'register_siswa.php';

if (!isset($_GET['id_quiz'])) {
    send_json_response(400, 'Parameter id_quiz diperlukan.');
}
$id_quiz = (int)$_GET['id_quiz'];

// Ambil semua soal untuk quiz ini, TAPI TANPA menyertakan `jawaban_benar`
$query = "SELECT 
            id_soal,
            pertanyaan,
            opsi_a,
            opsi_b,
            opsi_c,
            opsi_d
          FROM quiz_soal
          WHERE id_quiz = ?
          ORDER BY RAND()"; // Acak urutan soal setiap kali diambil

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_quiz);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$soal = mysqli_fetch_all($result, MYSQLI_ASSOC);

if(count($soal) > 0) {
    send_json_response(200, 'Soal berhasil diambil.', $soal);
} else {
    send_json_response(404, 'Tidak ada soal ditemukan untuk quiz ini.');
}
?>
