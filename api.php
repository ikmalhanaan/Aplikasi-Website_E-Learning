<?php
// ===================================================================
// BAGIAN PENGATURAN YANG DIJAMIN LENGKAP
// ===================================================================
header('Content-Type: application/json');

ini_set('display_errors', 0);
ini_set('display_startup_errors', 0);
error_reporting(E_ALL);

// INI ADALAH VARIABEL YANG HILANG. SEKARANG SUDAH ADA.
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_elearning'; // GANTI INI JIKA NAMA DATABASE ANDA BERBEDA

// KONEKSI DATABASE
$koneksi = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if (!$koneksi) {
    http_response_code(500);
    echo json_encode(['status' => 500, 'message' => 'Koneksi database gagal: ' . mysqli_connect_error()]);
    exit();
}
function sanitize($koneksi, $data) { return mysqli_real_escape_string($koneksi, trim($data)); }


// ROUTER
$action = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json_data = file_get_contents('php://input');
    // Tambahkan validasi untuk memastikan JSON tidak kosong dan valid
    if (!empty($json_data)) {
        $data = json_decode($json_data, true);
        if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
            http_response_code(400);
            echo json_encode(['status' => 400, 'message' => 'Format JSON tidak valid.', 'error_code' => json_last_error()]);
            exit();
        }
        $action = isset($data['action']) ? $data['action'] : '';
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = isset($_GET['action']) ? $_GET['action'] : '';
}

if ($action == 'login_siswa') { handle_login($koneksi, $data); }
elseif ($action == 'register_siswa') { handle_register($koneksi, $data); }
elseif ($action == 'get_jenjang') { handle_get_jenjang($koneksi); }
elseif ($action == 'get_mapel') { handle_get_mapel($koneksi); }
elseif ($action == 'get_siswa_profile') { handle_get_siswa_profile($koneksi); } // <-- TAMBAHKAN BARIS INI
elseif ($action == 'get_materi_by_mapel') { handle_get_materi_by_mapel($koneksi); }
elseif ($action == 'get_materi') { handle_get_materi($koneksi); }
elseif ($action == 'get_quiz_list') { handle_get_quiz_list($koneksi); }
elseif ($action == 'get_quiz_detail') { handle_get_quiz_detail($koneksi); }
elseif ($action == 'submit_quiz') { handle_submit_quiz($koneksi, $data); }
else { http_response_code(404); echo json_encode(['status' => 404, 'message' => 'Aksi tidak valid atau tidak ditemukan.']); }
mysqli_close($koneksi);

// --- FUNGSI-FUNGSI LOGIC ---

function handle_get_siswa_profile($koneksi) {
    if (!isset($_GET['id_siswa'])) {
        http_response_code(400);
        echo json_encode(['status' => 400, 'message' => 'Parameter id_siswa diperlukan.']);
        return;
    }

    $id_siswa = (int)sanitize($koneksi, $_GET['id_siswa']);

    // Kueri SQL untuk mengambil data siswa
    // JOIN dengan tabel jenjang untuk mendapatkan nama_jenjang
    $query = "SELECT s.id_siswa, s.nama_lengkap, s.username, s.id_jenjang, j.nama_jenjang 
              FROM siswa s
              JOIN jenjang j ON s.id_jenjang = j.id_jenjang
              WHERE s.id_siswa = ?";
              
    $stmt = mysqli_prepare($koneksi, $query);

    if ($stmt === false) {
        http_response_code(500);
        echo json_encode(['status' => 500, 'message' => 'Gagal menyiapkan kueri SQL.', 'error' => mysqli_error($koneksi)]);
        return;
    }

    mysqli_stmt_bind_param($stmt, "i", $id_siswa);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) > 0) {
        $siswa_profile = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode(['status' => 200, 'message' => 'Data profil siswa berhasil diambil.', 'data' => $siswa_profile]);
    } else {
        http_response_code(404);
        echo json_encode(['status' => 404, 'message' => 'Profil siswa tidak ditemukan.']);
    }
}
function handle_get_mapel($koneksi) {
    $query = "SELECT id_mapel, nama_mapel FROM mata_pelajaran ORDER BY id_mapel";
    $result = mysqli_query($koneksi, $query);
    if ($result) {
     $mapel_list = mysqli_fetch_all($result, MYSQLI_ASSOC);
     echo json_encode(['status' => 200, 'message' => 'Data mata pelajaran berhasil diambil.', 'data' => $mapel_list]);
    } else {
     http_response_code(500);
     echo json_encode(['status' => 500, 'message' => 'Gagal mengambil data mata pelajaran.']);
    }
}

function handle_get_materi_by_mapel($koneksi) {
    if (!isset($_GET['id_jenjang']) || !isset($_GET['id_mapel'])) {
     http_response_code(400);
     echo json_encode(['status' => 400, 'message' => 'Parameter id_jenjang dan id_mapel diperlukan.']);
     return;
    }
    $id_jenjang = (int)$_GET['id_jenjang'];
    $id_mapel = (int)$_GET['id_mapel'];

    $query = "SELECT m.id_materi, m.judul_materi, m.deskripsi_materi, m.link_video, m.file_materi,
              mp.nama_mapel, u.nama_lengkap AS nama_guru
              FROM materi m
              JOIN guru g ON m.id_guru = g.id_guru
              JOIN users u ON g.id_user = u.id_user
              JOIN mata_pelajaran mp ON m.id_mapel = mp.id_mapel
              WHERE m.id_jenjang = ? AND m.id_mapel = ?";

    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "ii", $id_jenjang, $id_mapel);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result) {
    $materi_list = mysqli_fetch_all($result, MYSQLI_ASSOC);
         echo json_encode(['status' => 200, 'message' => 'Data materi berhasil diambil.', 'data' => $materi_list]);
         } else {
            http_response_code(500);
            echo json_encode(['status' => 500, 'message' => 'Gagal mengambil data materi.']);
         }
    }


function handle_get_quiz_list($koneksi) {
    if (!isset($_GET['id_jenjang'])) {
        http_response_code(400);
        echo json_encode(['status' => 400, 'message' => 'Parameter id_jenjang diperlukan.']);
        return;
    }
    $id_jenjang = (int)$_GET['id_jenjang'];

    // Kueri diperbaiki: JOIN ke tabel guru untuk mendapatkan id_jenjang
    $query = "SELECT q.id_quiz, q.judul_quiz, mp.nama_mapel,
                     (SELECT COUNT(*) FROM quiz_soal WHERE id_quiz = q.id_quiz) as jumlah_soal
              FROM quiz q
              JOIN mata_pelajaran mp ON q.id_mapel = mp.id_mapel
              JOIN guru g ON q.id_guru = g.id_guru
              WHERE g.id_jenjang = ?";

    $stmt = mysqli_prepare($koneksi, $query);
    if ($stmt === false) {
        http_response_code(500);
        echo json_encode(['status' => 500, 'message' => 'Terjadi kesalahan pada kueri SQL.', 'error' => mysqli_error($koneksi)]);
        return;
    }

    mysqli_stmt_bind_param($stmt, "i", $id_jenjang);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $quiz_list = mysqli_fetch_all($result, MYSQLI_ASSOC);

    echo json_encode(['status' => 200, 'message' => 'Data kuis berhasil diambil.', 'data' => $quiz_list]);
}

function handle_get_quiz_detail($koneksi) {
    if (!isset($_GET['id_quiz'])) {
        http_response_code(400);
        echo json_encode(['status' => 400, 'message' => 'Parameter id_quiz diperlukan.']);
        return;
    }
    $id_quiz = (int)sanitize($koneksi, $_GET['id_quiz']);

    // Kueri sudah diperbaiki untuk mengambil kolom yang benar
    $query = "SELECT id_soal, pertanyaan, opsi_a, opsi_b, opsi_c, opsi_d FROM quiz_soal WHERE id_quiz = ?";
    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_quiz);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $soal_list = mysqli_fetch_all($result, MYSQLI_ASSOC);

    echo json_encode(['status' => 200, 'message' => 'Soal kuis berhasil diambil.', 'data' => $soal_list]);
}

function handle_submit_quiz($koneksi, $data) {
    if (!isset($data['id_siswa']) || !isset($data['id_quiz']) || !isset($data['jawaban'])) {
        http_response_code(400);
        echo json_encode(['status' => 400, 'message' => 'Data tidak lengkap.']);
        return;
    }

    $id_siswa = (int) $data['id_siswa'];
    $id_quiz = (int) $data['id_quiz'];
    $jawaban_siswa = $data['jawaban'];

    $total_skor = 0; // Menggunakan variabel baru untuk total skor

    foreach ($jawaban_siswa as $jawaban) {
        $id_soal = (int) $jawaban['id_soal'];
        $jawaban_user = sanitize($koneksi, $jawaban['jawaban']);

        // Ambil jawaban benar dan skor dari database
        $query = "SELECT jawaban_benar, skor FROM quiz_soal WHERE id_soal = ?";
        $stmt = mysqli_prepare($koneksi, $query);
        if (!$stmt) {
            http_response_code(500);
            echo json_encode(['status' => 500, 'message' => 'Kueri SQL (SELECT) gagal: ' . mysqli_error($koneksi)]);
            exit();
        }
        mysqli_stmt_bind_param($stmt, "i", $id_soal);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            $jawaban_benar = $row['jawaban_benar'];
            $skor_soal = $row['skor']; // Ambil skor dari database
            if (strtoupper($jawaban_user) === strtoupper($jawaban_benar)) {
                $total_skor += $skor_soal; // Tambahkan skor yang disesuaikan
            }
        }
        mysqli_stmt_close($stmt);
    }

    // Simpan hasil kuis ke tabel quiz_hasil
    $tgl_pengerjaan = date('Y-m-d H:i:s');
    $query_nilai = "INSERT INTO quiz_hasil (id_siswa, id_quiz, total_skor, tgl_pengerjaan) VALUES (?, ?, ?, ?)";
    $stmt_nilai = mysqli_prepare($koneksi, $query_nilai);
    if (!$stmt_nilai) {
        http_response_code(500);
        echo json_encode(['status' => 500, 'message' => 'Kueri SQL (INSERT) gagal: ' . mysqli_error($koneksi)]);
        exit();
    }
    mysqli_stmt_bind_param($stmt_nilai, "iids", $id_siswa, $id_quiz, $total_skor, $tgl_pengerjaan);
    mysqli_stmt_execute($stmt_nilai);
    mysqli_stmt_close($stmt_nilai);

    http_response_code(201);
    echo json_encode(['status' => 201, 'message' => 'Jawaban berhasil dikirim.', 'data' => ['skor' => $total_skor]]);
}
    // --- FUNGSI-FUNGSI LOGIC ---
    function handle_get_materi($koneksi) {
    if (!isset($_GET['id_jenjang'])) { http_response_code(400); echo json_encode(['status' => 400, 'message' => 'Parameter id_jenjang diperlukan.']); return; }
    $id_jenjang = (int)$_GET['id_jenjang'];

    // UBAH KEUERI INI UNTUK MENAMBAHKAN link_video dan file_materi
    $query = "SELECT m.judul_materi, m.deskripsi_materi, m.link_video, m.file_materi,
                     mp.nama_mapel, u.nama_lengkap AS nama_guru
              FROM materi m
              JOIN users u ON m.id_guru = u.id_user
              JOIN mata_pelajaran mp ON m.id_mapel = mp.id_mapel
              WHERE m.id_jenjang = ?";

    $stmt = mysqli_prepare($koneksi, $query);
    mysqli_stmt_bind_param($stmt, "i", $id_jenjang);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result) {
        $materi_list = mysqli_fetch_all($result, MYSQLI_ASSOC);
        echo json_encode(['status' => 200, 'message' => 'Data materi berhasil diambil.', 'data' => $materi_list]);
    } else {
        http_response_code(500); echo json_encode(['status' => 500, 'message' => 'Gagal mengambil data materi.']);
    }
}

    function handle_login($koneksi, $data) { if (!isset($data['username'], $data['password'])) { http_response_code(400); echo json_encode(['status' => 400, 'message' => 'Username dan password wajib diisi.']); return; } $username = sanitize($koneksi, $data['username']); $password = $data['password']; $query = "SELECT * FROM siswa WHERE username = '$username'"; $result = mysqli_query($koneksi, $query); if ($result && mysqli_num_rows($result) > 0) { $siswa = mysqli_fetch_assoc($result); if (password_verify($password, $siswa['password'])) { unset($siswa['password']); echo json_encode(['status' => 200, 'message' => 'Login berhasil.', 'data' => $siswa]); } else { http_response_code(401); echo json_encode(['status' => 401, 'message' => 'Password salah.']); } } else { http_response_code(404); echo json_encode(['status' => 404, 'message' => 'Username tidak ditemukan.']); } }
    function handle_register($koneksi, $data) { if (!isset($data['username'], $data['nama_lengkap'], $data['password'], $data['email'], $data['id_jenjang'])) { http_response_code(400); echo json_encode(['status' => 400, 'message' => 'Data yang dikirim tidak lengkap.']); return; } $username = sanitize($koneksi, $data['username']); $nama_lengkap = sanitize($koneksi, $data['nama_lengkap']); $password = $data['password']; $email = filter_var($data['email'], FILTER_SANITIZE_EMAIL); $id_jenjang = (int)$data['id_jenjang']; $hashed_password = password_hash($password, PASSWORD_DEFAULT); $insert_query = "INSERT INTO siswa (nama_lengkap, username, password, email, id_jenjang) VALUES ('$nama_lengkap', '$username', '$hashed_password', '$email', '$id_jenjang')"; if (mysqli_query($koneksi, $insert_query)) { http_response_code(201); echo json_encode(['status' => 201, 'message' => 'Registrasi berhasil.']); } else { http_response_code(500); echo json_encode(['status' => 500, 'message' => 'Gagal mendaftar: ' . mysqli_error($koneksi)]); } }
    function handle_get_jenjang($koneksi) { $query = "SELECT id_jenjang, nama_jenjang FROM jenjang ORDER BY id_jenjang"; $result = mysqli_query($koneksi, $query); if ($result) { $jenjang_list = mysqli_fetch_all($result, MYSQLI_ASSOC); echo json_encode(['status' => 200, 'message' => 'Data jenjang berhasil diambil.', 'data' => $jenjang_list]); } else { http_response_code(500); echo json_encode(['status' => 500, 'message' => 'Gagal mengambil data jenjang.']); } }

    // --- FUNGSI REGISTER (TIDAK PERLU BACA JSON LAGI) ---

    if (!function_exists('handle_register')) {
        function handle_register($koneksi, $data) {
                if (!isset($data['username'], $data['nama_lengkap'], $data['password'], $data['email'], $data['id_jenjang'])) {
                http_response_code(400);
                echo json_encode(['status' => 400, 'message' => 'Data yang dikirim tidak lengkap.']);
                return;
            }

            $username = sanitize($koneksi, $data['username']);
            $nama_lengkap = sanitize($koneksi, $data['nama_lengkap']);
            $password = $data['password'];
            $email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
            $id_jenjang = (int)$data['id_jenjang'];
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert_query = "INSERT INTO siswa (nama_lengkap, username, password, email, id_jenjang) VALUES ('$nama_lengkap', '$username', '$hashed_password', '$email', '$id_jenjang')";

            if (mysqli_query($koneksi, $insert_query)) {
                http_response_code(201);
                echo json_encode(['status' => 201, 'message' => 'Registrasi berhasil.']);
            } else {
                echo json_encode(['status' => 500, 'message' => 'Gagal mendaftar: ' . mysqli_error($koneksi)]);
            }
        }
    }
?>