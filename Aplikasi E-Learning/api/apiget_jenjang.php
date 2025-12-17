<?php
header('Content-Type: application/json');
require_once '../config/koneksi.php';

function send_json_response($status_code, $message, $data = null) {
    http_response_code($status_code);
    $response = ['status' => $status_code, 'message' => $message];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    send_json_response(405, 'Metode tidak diizinkan.');
}

$query = "SELECT id_jenjang, nama_jenjang FROM jenjang ORDER BY id_jenjang";
$result = mysqli_query($koneksi, $query);

if ($result) {
    $jenjang_list = mysqli_fetch_all($result, MYSQLI_ASSOC);
    send_json_response(200, 'Data jenjang berhasil diambil.', $jenjang_list);
} else {
    send_json_response(500, 'Gagal mengambil data jenjang: ' . mysqli_error($koneksi));
}
?>
