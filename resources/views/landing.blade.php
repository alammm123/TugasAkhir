<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DesaKu - Layanan Pengaduan Masyarakat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #ffffff;
            color: #333;
        }

        .text-primary-custom {
            color: #4e73df;
        }

        .bg-primary-custom {
            background-color: #4e73df;
        }

        .btn-primary-custom {
            background-color: #4e73df;
            border-color: #4e73df;
            color: white;
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary-custom:hover {
            background-color: #224abe;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(78, 115, 223, 0.3);
        }

        .hero-section {
            padding: 80px 0;
            background: linear-gradient(180deg, #f8f9fc 0%, #ffffff 100%);
        }

        .icon-box {
            width: 80px;
            height: 80px;
            background: rgba(78, 115, 223, 0.1);
            color: #4e73df;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: all 0.3s;
        }

        .step-card:hover .icon-box {
            background: #4e73df;
            color: white;
            transform: scale(1.1);
        }

        .navbar-brand {
            font-weight: 800;
            color: #4e73df !important;
            font-size: 1.5rem;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top bg-white border-bottom">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-bullhorn me-2"></i>DesaKu
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav gap-3 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#tentang">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="#alur">Alur Pengaduan</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="btn btn-outline-primary rounded-pill px-4 fw-bold" href="/dashboard">Dashboard</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link fw-semibold" href="/login">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary-custom" href="/register">Daftar Akun</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section mt-5" id="tentang">
        <div class="container">
            <div class="row align-items-center flex-column-reverse flex-lg-row">
                <div class="col-lg-6 mt-4 mt-lg-0 text-center text-lg-start">
                    <span class="badge bg-light text-primary-custom border px-3 py-2 rounded-pill mb-3 fw-bold">
                        <i class="fas fa-check-circle me-1"></i> Sistem Pengaduan Masyarakat
                    </span>
                    <h1 class="display-4 fw-bold mb-3 lh-base">
                        Sampaikan Aspirasi Anda Demi Kemajuan Desa
                    </h1>
                    <p class="lead text-muted mb-4">
                        DesaKu hadir untuk menjembatani suara warga dengan pemerintah desa. Laporkan masalah
                        infrastruktur, pelayanan, atau saran dengan mudah, transparan, dan cepat.
                    </p>
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                        <a href="/register" class="btn btn-primary-custom btn-lg shadow-sm">
                            <i class="fas fa-pen-fancy me-2"></i> Tulis Pengaduan
                        </a>
                        <a href="#alur" class="btn btn-outline-secondary btn-lg rounded-pill px-4">
                            Pelajari Alur
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="https://img.freepik.com/free-vector/thoughtful-woman-with-laptop-looking-big-question-mark_1150-39362.jpg"
                        alt="Hero Illustration" class="img-fluid rounded-4 shadow-sm"
                        style="max-height: 400px; object-fit: cover;">
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-5" id="alur">
        <div class="container py-4">
            <div class="text-center mb-5">
                <small class="text-primary-custom fw-bold text-uppercase ls-1">Cara Kerja</small>
                <h2 class="fw-bold mt-2">Alur Pengaduan</h2>
                <p class="text-muted w-75 mx-auto">Proses pelaporan yang sederhana agar setiap suara dapat didengar dan
                    ditindaklanjuti.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-3 step-card">
                    <div class="text-center p-4 h-100 rounded-4 border-0 hover-lift">
                        <div class="icon-box shadow-sm">
                            <i class="fas fa-file-signature fa-2x"></i>
                        </div>
                        <h5 class="fw-bold fs-5">1. Tulis Laporan</h5>
                        <p class="text-muted small">Masuk ke akun Anda dan tuliskan detail permasalahan laporan dengan
                            jelas.</p>
                    </div>
                </div>
                <div class="col-md-3 step-card">
                    <div class="text-center p-4 h-100 rounded-4 border-0">
                        <div class="icon-box shadow-sm">
                            <i class="fas fa-tasks fa-2x"></i>
                        </div>
                        <h5 class="fw-bold fs-5">2. Proses Verifikasi</h5>
                        <p class="text-muted small">Admin desa akan menerima, memverifikasi, dan memproses laporan Anda.
                        </p>
                    </div>
                </div>
                <div class="col-md-3 step-card">
                    <div class="text-center p-4 h-100 rounded-4 border-0">
                        <div class="icon-box shadow-sm">
                            <i class="fas fa-tools fa-2x"></i>
                        </div>
                        <h5 class="fw-bold fs-5">3. Tindak Lanjut</h5>
                        <p class="text-muted small">Pihak terkait akan menindaklanjuti laporan sesuai dengan prosedur.
                        </p>
                    </div>
                </div>
                <div class="col-md-3 step-card">
                    <div class="text-center p-4 h-100 rounded-4 border-0">
                        <div class="icon-box shadow-sm">
                            <i class="fas fa-check-double fa-2x"></i>
                        </div>
                        <h5 class="fw-bold fs-5">4. Selesai</h5>
                        <p class="text-muted small">Laporan ditandai selesai. Anda dapat melihat status terkini secara
                            realtime.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary-custom text-white text-center">
        <div class="container">
            <h2 class="fw-bold mb-3">Siap untuk Berkontribusi?</h2>
            <p class="mb-4 opacity-75">Jangan biarkan masalah di sekitar Anda berlarut-larut. Mari bangun desa bersama.
            </p>
            <a href="/register" class="btn btn-light btn-lg rounded-pill px-5 fw-bold text-primary-custom">
                Daftar Sekarang
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white py-4 border-top mt-auto">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-2 mb-2">
                        <i class="fas fa-bullhorn text-primary-custom"></i>
                        <span class="fw-bold text-dark">DesaKu</span>
                    </div>
                    <small class="text-muted">&copy; {{ date('Y') }} Layanan Pengaduan Masyarakat.</small>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item"><a href="#" class="text-muted text-decoration-none small">Kebijakan
                                Privasi</a></li>
                        <li class="list-inline-item"><a href="#" class="text-muted text-decoration-none small">Syarat &
                                Ketentuan</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>