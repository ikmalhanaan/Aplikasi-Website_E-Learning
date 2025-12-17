<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

require_once '../config/koneksi.php';

// Impor fungsi response dari file registrasi agar tidak duplikat kode
require_once 'register_siswa.php'; // Ini akan membuat fungsi send_json_response tersedia

// Hanya izinkan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json_response(405, 'Metode tidak diizinkan.');
}

// Ambil data JSON dari body
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

if (!$data || !isset($data['username'], $data['password'])) {
    send_json_response(400, 'Username dan password diperlukan.');
}

$username = sanitize($koneksi, $data['username']);
$password = $data['password'];

if (empty($username) || empty($password)) {
    send_json_response(400, 'Username dan password tidak boleh kosong.');
}

// Cari siswa berdasarkan username
$query = "SELECT * FROM siswa WHERE username = '$username'";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $siswa = mysqli_fetch_assoc($result);

    // Verifikasi password
    if (password_verify($password, $siswa['password'])) {
        // Jangan kirim password hash ke client
        unset($siswa['password']); 
        
        send_json_response(200, 'Login berhasil.', $siswa);
    } else {
        // Password salah
        send_json_response(401, 'Username atau password salah.');
    }
} else {
    // Username tidak ditemukan
    send_json_response(404, 'Username tidak ditemukan.');
}
?>
