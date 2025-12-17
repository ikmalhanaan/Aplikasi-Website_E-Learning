<?php
header('Content-Type: application/json');
require_once '../config/koneksi.php';
require_once 'register_siswa.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json_response(405, 'Metode tidak diizinkan.');
}

$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if (!$data || !isset($data['id_quiz'], $data['id_siswa'], $data['jawaban'])) {
    send_json_response(400, 'Data yang dikirim tidak lengkap.');
}

$id_quiz = (int)$data['id_quiz'];
$id_siswa = (int)$data['id_siswa'];
$jawaban_siswa = $data['jawaban']; // Ini adalah array [ ['id_soal' => 1, 'jawaban' => 'A'], ... ]

// Ambil kunci jawaban dari database
$id_soal_keys = array_column($jawaban_siswa, 'id_soal');
$placeholders = implode(',', array_fill(0, count($id_soal_keys), '?'));
$types = str_repeat('i', count($id_soal_keys));

$query_jawaban = "SELECT id_soal, jawaban_benar, skor FROM quiz_soal WHERE id_soal IN ($placeholders)";
$stmt = mysqli_prepare($koneksi, $query_jawaban);
mysqli_stmt_bind_param($stmt, $types, ...$id_soal_keys);
mysqli_stmt_execute($stmt);
$result_jawaban = mysqli_stmt_get_result($stmt);

$kunci_jawaban = [];
while($row = mysqli_fetch_assoc($result_jawaban)){
    $kunci_jawaban[$row['id_soal']] = ['jawaban' => $row['jawaban_benar'], 'skor' => $row['skor']];
}

// Hitung skor total
$total_skor = 0;
foreach($jawaban_siswa as $item) {
    $id_soal = $item['id_soal'];
    $jawaban = $item['jawaban'];

    if(isset($kunci_jawaban[$id_soal]) && $kunci_jawaban[$id_soal]['jawaban'] === $jawaban) {
        $total_skor += $kunci_jawaban[$id_soal]['skor'];
    }
}

// Simpan hasil ke database
$query_simpan = "INSERT INTO quiz_hasil (id_quiz, id_siswa, total_skor, tgl_pengerjaan) VALUES (?, ?, ?, NOW())";
$stmt_simpan = mysqli_prepare($koneksi, $query_simpan);
mysqli_stmt_bind_param($stmt_simpan, "iii", $id_quiz, $id_siswa, $total_skor);

if(mysqli_stmt_execute($stmt_simpan)){
    send_json_response(200, 'Quiz berhasil diselesaikan!', ['total_skor' => $total_skor]);
} else {
    send_json_response(500, 'Gagal menyimpan hasil quiz.');
}
?>
