<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di VoltPay</title>
    <!-- Bootstrap CSS (CDN) -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome CDN for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        html, body {
            height: 100%; /* Membuat html dan body mengisi tinggi penuh viewport */
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .navbar {
            /* KOREKSI: Mengubah warna background navbar agar lebih sesuai vibe listrik */
            background-color: #00bfff; /* Warna biru yang lebih cerah */
        }
        .navbar-brand, .nav-link {
            color: white !important;
        }
        .hero-section {
            /* Mengubah background dengan gambar SUTET yang diunggah */
            background: linear-gradient(to right, rgba(0, 198, 255, 0.8), rgba(0, 114, 255, 0.8)), /* Gradien biru elektrik dengan opasitas */
                        url('{{ asset('storage/Sutet-1.jpg') }}'); /* Menggunakan gambar Sutet-1.jpg yang diunggah */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            color: white;
            padding: 80px 0;
            text-align: center;
            margin-bottom: 40px;
            min-height: 60vh; /* Membuat hero section mengambil minimal 60% tinggi viewport */
            display: flex; /* Menggunakan flexbox untuk centering konten */
            align-items: center; /* Centering vertikal */
            justify-content: center; /* Centering horizontal */
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .card-header {
            background-color: #e9ecef;
            border-bottom: 1px solid #dee2e6;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
        }
        .btn-custom {
            background-color: #007bff;
            color: white;
            border-radius: 8px;
            padding: 10px 20px;
            font-size: 1.1em;
            transition: background-color 0.3s ease;
        }
        .btn-custom:hover {
            background-color: #0056b3;
            color: white;
        }
        .form-control {
            border-radius: 8px;
        }
        .description-section {
            padding: 20px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            margin-bottom: 40px;
        }
        .feature-list {
            list-style: none;
            padding: 0;
            text-align: left;
            width: 100%;
            margin-top: 20px;
        }
        .feature-list li {
            margin-bottom: 10px;
            font-size: 1.1em;
            position: relative;
            padding-left: 25px;
            opacity: 0; /* Awalnya sembunyikan untuk animasi */
            transform: translateY(20px); /* Awalnya geser ke bawah untuk animasi */
            animation: fadeInSlideUp 0.6s ease-out forwards; /* Animasi saat load */
            transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease; /* KOREKSI: Tambah transisi untuk background-color */
            background-color: transparent; /* KOREKSI: Default background transparan */
            padding-top: 5px;
            padding-bottom: 5px;
            border-radius: 5px;
        }
        .feature-list li:hover {
            transform: translateY(-3px); /* Sedikit naik saat hover */
            box-shadow: 0 6px 12px rgba(0,0,0,0.15); /* Bayangan lebih dalam saat hover */
            background-color: rgba(0, 123, 255, 0.05); /* KOREKSI: Warna background saat hover */
        }
        .feature-list li::before {
            content: "✓";
            color: #28a745;
            position: absolute;
            left: 0;
            font-weight: bold;
        }
        /* Delay animasi untuk setiap item */
        .feature-list li:nth-child(1) { animation-delay: 0.1s; }
        .feature-list li:nth-child(2) { animation-delay: 0.2s; }
        .feature-list li:nth-child(3) { animation-delay: 0.3s; }
        .feature-list li:nth-child(4) { animation-delay: 0.4s; }
        .feature-list li:nth-child(5) { animation-delay: 0.5s; }


        @keyframes fadeInSlideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .footer-info {
            text-align: center;
            padding: 15px;
            margin-top: 40px;
            background-color: #e9ecef;
            color: #495057;
            border-top: 1px solid #dee2e6;
            font-size: 0.9em;
        }
        .social-icons a {
            color: #495057;
            font-size: 1.5em;
            margin: 0 8px;
            transition: color 0.3s ease;
        }
        .social-icons a:hover {
            color: #007bff;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">VoltPay</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.login') }}">Login Admin</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.login') }}">Login Pelanggan</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="container">
            <h1>Selamat Datang di VoltPay</h1>
            <p class="lead">Solusi Pembayaran Listrik Anda yang Mudah dan Cepat</p>
        </div>
    </div>

    <div class="container-fluid"> <!-- Menggunakan container-fluid untuk lebar penuh -->
        {{-- Bagian Deskripsi VoltPay (atas) --}}
        <div class="row justify-content-center">
            <div class="col-lg-10 mb-4"> <!-- Kolom lebih lebar untuk konten utama -->
                <div class="description-section">
                    <h3>Tentang VoltPay</h3>
                    <p class="lead">VoltPay adalah platform inovatif yang dirancang untuk mempermudah manajemen dan pembayaran tagihan listrik pascabayar Anda.</p>
                    <p>Kami berkomitmen untuk menyediakan layanan terbaik agar Anda dapat:</p>
                    <div class="row w-100 justify-content-center">
                        <ul class="feature-list col-md-6">
                            <li>Melihat riwayat penggunaan listrik bulanan dengan jelas.</li>
                            <li>Memantau status tagihan Anda secara real-time.</li>
                            <li>Melakukan pembayaran dengan mudah, cepat, dan aman.</li>
                        </ul>
                        <ul class="feature-list col-md-6">
                            <li>Mendapatkan notifikasi tagihan terbaru langsung ke perangkat Anda.</li>
                            <li>Mengakses informasi tarif dan daya listrik dengan transparan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bagian Ajakan Daftar/Login (bawah) --}}
        <div class="row justify-content-center">
            <div class="col-lg-10 mb-4"> <!-- Kolom lebih lebar untuk konten utama -->
                <div class="card">
                    <div class="card-header text-center">
                        <h4>Mulai Kelola Tagihan Anda</h4>
                    </div>
                    <div class="card-body text-center">
                        <p class="lead">Daftar sekarang untuk menikmati semua kemudahan yang ditawarkan VoltPay!</p>
                        <p>Proses pendaftaran cepat dan mudah, hanya butuh beberapa langkah.</p>
                        <a href="{{ route('pelanggan.register') }}" class="btn btn-custom btn-block mb-3">Daftar Sekarang</a>
                        
                        <hr>
                        <p class="mt-3">Sudah punya akun?</p>
                        <a href="{{ route('pelanggan.login') }}" class="btn btn-outline-primary btn-block">Login di sini!</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (CDN) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    {{-- Informasi Tambahan di Bagian Bawah Halaman --}}
    <footer class="footer-info">
        <div class="container">
            <p><strong>VoltPay by Sabila Aulia Zahra</strong></p>
            <p>NIM: 17220470</p>
            <p>Universitas Bina Sarana Informatika</p>
            <div class="social-icons mt-3">
                <a href="https://wa.me/6285215391575" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="https://www.instagram.com/sabilaauliazr/" target="_blank" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="https://www.linkedin.com/in/sabila-aulia-zahra//" target="_blank" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </footer>
</body>
</html>
