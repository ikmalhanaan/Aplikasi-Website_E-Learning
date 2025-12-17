<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
        }
        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .register-card .card-body {
            padding: 3rem;
        }
        .register-header {
            margin-bottom: 2rem;
            text-align: center;
        }
        .register-header h2 {
            font-weight: 700;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="col-md-5 col-lg-4">
            <div class="card register-card">
                <div class="card-body">
                    <div class="register-header">
                        <h2>Buat Akun Siswa</h2>
                    </div>

                    <div id="message" class="alert d-none"></div>

                    <form id="registerForm">
                        <div class="mb-3">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama_lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="id_jenjang" class="form-label">Jenjang</label>
                            <select class="form-select" id="id_jenjang" required>
                                <option value="">Pilih Jenjang</option>
                                <!-- Opsi jenjang akan dimuat di sini -->
                            </select>
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Daftar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('registerForm');
        const messageDiv = document.getElementById('message');

        // URL API pendaftaran
        const registerApiUrl = '/api/apiregister_siswa.php';

        // Mengambil daftar jenjang
        // Gantilah '/api/get_jenjang.php' dengan endpoint yang benar jika berbeda
        fetch('/api/apiget_jenjang.php')
            .then(response => response.json())
            .then(data => {
                const jenjangSelect = document.getElementById('id_jenjang');
                if(data && data.status === 200) {
                    data.data.forEach(jenjang => {
                        const option = document.createElement('option');
                        option.value = jenjang.id_jenjang;
                        option.textContent = jenjang.nama_jenjang;
                        jenjangSelect.appendChild(option);
                    });
                }
            })
            .catch(error => {
                console.error('Error fetching jenjang:', error);
            });

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const data = {
                nama_lengkap: document.getElementById('nama_lengkap').value,
                username: document.getElementById('username').value,
                email: document.getElementById('email').value,
                password: document.getElementById('password').value,
                id_jenjang: document.getElementById('id_jenjang').value
            };

            // Mengirim data pendaftaran ke API
            fetch(registerApiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                messageDiv.classList.remove('d-none', 'alert-danger', 'alert-success');
                if (result.status === 201) {
                    messageDiv.classList.add('alert-success');
                    messageDiv.textContent = result.message;
                    form.reset();
                } else {
                    messageDiv.classList.add('alert-danger');
                    messageDiv.textContent = result.message;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                messageDiv.classList.remove('d-none', 'alert-success');
                messageDiv.classList.add('alert-danger');
                messageDiv.textContent = 'Gagal terhubung ke server. Silakan coba lagi nanti.';
            });
        });
    });
    </script>
</body>
</html>
