<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

require_once '../config/koneksi.php';
require_once 'register_siswa.php'; // Impor fungsi send_json_response

// Hanya izinkan metode GET
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json_response(405, 'Metode tidak diizinkan.');
}

// Validasi apakah id_jenjang disediakan di URL
if (!isset($_GET['id_jenjang'])) {
    send_json_response(400, 'Parameter id_jenjang diperlukan.');
}

$id_jenjang = (int)$_GET['id_jenjang'];

if (empty($id_jenjang)) {
    send_json_response(400, 'Parameter id_jenjang tidak valid.');
}

// Query untuk mengambil materi
$query = "SELECT 
            m.id_materi,
            m.judul_materi,
            m.deskripsi_materi,
            m.link_video,
            CONCAT('http://<IP_ANDA>/Aplikasi%20E-Learning/uploads/materi/', m.file_materi) as url_file_materi,
            m.tgl_upload,
            mp.nama_mapel,
            u.nama_lengkap as nama_guru
          FROM materi m
          JOIN mata_pelajaran mp ON m.id_mapel = mp.id_mapel
          JOIN guru g ON m.id_guru = g.id_guru
          JOIN users u ON g.id_user = u.id_user
          WHERE m.id_jenjang = ?
          ORDER BY m.tgl_upload DESC";

// Gunakan prepared statement untuk keamanan
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id_jenjang);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result) {
    $materi = [];
    while ($row = mysqli_fetch_assoc($result)) {
        // Jika tidak ada file, set url jadi null
        if (str_ends_with($row['url_file_materi'], '/')) {
            $row['url_file_materi'] = null;
        }
        $materi[] = $row;
    }
    send_json_response(200, 'Data materi berhasil diambil.', $materi);
} else {
    send_json_response(500, 'Gagal mengambil data dari server.');
}

mysqli_stmt_close($stmt);
?>
