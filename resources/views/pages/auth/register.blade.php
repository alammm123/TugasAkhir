<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - DesaKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            width: 100%;
            max-width: 900px;
        }

        .auth-cover {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            text-align: center;
        }

        .auth-form {
            padding: 50px;
        }

        .form-control {
            padding: 12px;
            border-radius: 10px;
            border: 1px solid #e1e5ea;
        }

        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.1);
            border-color: #4e73df;
        }

        .btn-primary {
            padding: 12px;
            border-radius: 10px;
            background-color: #4e73df;
            border: none;
            font-weight: 600;
        }

        .btn-primary:hover {
            background-color: #224abe;
        }
    </style>
</head>

<body>

    <div class="container p-3">
        <div class="auth-card row g-0">
            <div class="col-lg-6 auth-cover d-none d-lg-flex order-lg-2">
                <i class="fas fa-user-plus fa-5x mb-4"></i>
                <h2 class="fw-bold">Bergabung Bersama Kami</h2>
                <p class="mb-0 text-white-50">Daftarkan diri Anda untuk mendapatkan akses penuh ke layanan desa digital.
                </p>
            </div>
            <div class="col-lg-6 auth-form order-lg-1">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h3 class="fw-bold mb-0 text-dark">Daftar Akun</h3>
                    <a href="/" class="text-decoration-none fw-bold small text-primary">Ke Beranda</a>
                </div>

                <form action="/register" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label small text-muted fw-bold">Nama Lengkap</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i
                                    class="fas fa-user"></i></span>
                            <input type="text" class="form-control border-start-0 ps-0" id="name" name="name"
                                placeholder="Nama lengkap Anda" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label small text-muted fw-bold">Alamat Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i
                                    class="fas fa-envelope"></i></span>
                            <input type="email" class="form-control border-start-0 ps-0" id="email" name="email"
                                placeholder="nama@contoh.com" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label small text-muted fw-bold">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i
                                    class="fas fa-lock"></i></span>
                            <input type="password" class="form-control border-start-0 ps-0" id="password"
                                name="password" placeholder="Buat kata sandi" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">Daftar Sekarang</button>

                    <div class="text-center">
                        <p class="small text-muted mb-0">Sudah punya akun? <a href="/login"
                                class="fw-bold text-primary text-decoration-none">Masuk disini</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>