<?php
// Set header untuk memberitahu client bahwa response adalah JSON
header('Content-Type: application/json');
// Izinkan akses dari mana saja (CORS), penting untuk pengembangan
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

require_once '../config/koneksi.php';

// Fungsi untuk mengirim response JSON dan menghentikan skrip
function send_json_response($status_code, $message, $data = null) {
    http_response_code($status_code);
    $response = ['status' => $status_code, 'message' => $message];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response);
    exit();
}

// Hanya izinkan metode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json_response(405, 'Metode tidak diizinkan.');
}

// Ambil data JSON dari body request, bukan dari form-data
$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// Validasi input
if (!$data || !isset($data['username'], $data['nama_lengkap'], $data['password'], $data['email'], $data['id_jenjang'])) {
    send_json_response(400, 'Data yang dikirim tidak lengkap atau format bukan JSON.');
}

// Sanitasi data
$username = sanitize($koneksi, $data['username']);
$nama_lengkap = sanitize($koneksi, $data['nama_lengkap']);
$password = $data['password'];
$email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
$id_jenjang = (int)$data['id_jenjang'];

if(empty($username) || empty($nama_lengkap) || empty($password) || empty($email) || empty($id_jenjang)){
    send_json_response(400, 'Semua kolom wajib diisi.');
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    send_json_response(400, 'Format email tidak valid.');
}

// Cek duplikasi username atau email
$check_query = mysqli_query($koneksi, "SELECT username, email FROM siswa WHERE username = '$username' OR email = '$email'");
if (mysqli_num_rows($check_query) > 0) {
    $existing = mysqli_fetch_assoc($check_query);
    if ($existing['username'] == $username) {
        send_json_response(409, 'Username sudah terdaftar. Silakan gunakan username lain.');
    }
    if ($existing['email'] == $email) {
        send_json_response(409, 'Email sudah terdaftar. Silakan gunakan email lain.');
    }
}

// Hash password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert data siswa baru
$insert_query = "INSERT INTO siswa (nama_lengkap, username, password, email, id_jenjang) VALUES ('$nama_lengkap', '$username', '$hashed_password', '$email', '$id_jenjang')";

if (mysqli_query($koneksi, $insert_query)) {
    send_json_response(201, 'Registrasi berhasil. Silakan login.');
} else {
    send_json_response(500, 'Terjadi kesalahan pada server. Gagal mendaftar: ' . mysqli_error($koneksi));
}
?>
