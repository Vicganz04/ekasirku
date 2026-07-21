<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>e-KasirKu - Aplikasi Kasir Digital</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://kit.fontawesome.com/a076d05399.js" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f5f5;
        }

        /* Navbar Style */
        .navbar {
            background-color: #2575fc;
        }

        .navbar .navbar-brand {
            color: white;
            font-weight: bold;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            color: white;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 4rem;
            margin-bottom: 20px;
        }

        .hero-section p {
            font-size: 1.5rem;
            margin-bottom: 30px;
        }

        .btn-main {
            margin: 10px;
            padding: 15px 30px;
            font-size: 1.2rem;
            color: white;
            border-radius: 5px;
            text-decoration: none;
        }

        .btn-login {
            background-color: #2575fc;
        }

        .btn-register {
            background-color: #6a11cb;
        }

        /* Features Section */
        .features-section {
            background-color: #fff;
            padding: 50px 0;
        }

        .features-section h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 40px;
        }

        .feature-card {
            background-color: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
        }

        .feature-card i {
            font-size: 2.5rem;
            color: #2575fc;
            margin-bottom: 20px;
        }

        /* Testimonials Section */
        .testimonials-section {
            background-color: #2575fc;
            color: white;
            padding: 50px 0;
        }

        .testimonials-section h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 40px;
        }

        .testimonial-card {
            background-color: #fff;
            color: #2575fc;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin: 20px;
        }

        /* Footer */
        .footer {
            text-align: center;
            background-color: #2575fc;
            color: white;
            padding: 20px 0;
        }

        .footer p {
            margin: 0;
        }

        .social-icons a {
            margin: 0 10px;
            color: white;
            font-size: 1.5rem;
        }

        .features-section img {
            width: 100%;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Section styling */
        .cta-section {
            background-color: #6a11cb;
            color: white;
            padding: 60px 0;
        }

        .cta-section h2 {
            font-size: 2.5rem;
        }

        .cta-button {
            background-color: #2575fc;
            padding: 15px 30px;
            font-size: 1.2rem;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <a class="navbar-brand" href="#">e-KasirKu</a>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div>
            <h1>Selamat Datang di e-KasirKu!</h1>
            <p>Aplikasi kasir yang sederhana, cepat, dan mudah digunakan untuk mengelola bisnis Anda.</p>
            <a href="pages/login.php" class="btn-main btn-login">Login</a>
            <a href="pages/register.php" class="btn-main btn-register">Daftar</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2>Fitur Utama Kami</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-cash-register"></i>
                        <h4>Manajemen Penjualan</h4>
                        <p>Kelola transaksi penjualan dengan mudah, dari transaksi harian hingga laporan bulanan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-boxes"></i>
                        <h4>Kelola Stok Barang</h4>
                        <p>Pantau dan kelola stok barang secara real-time dengan fitur manajemen inventaris yang terintegrasi.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-chart-line"></i>
                        <h4>Laporan Keuangan</h4>
                        <p>Analisis omset dan laporan keuangan secara otomatis dengan grafik dan statistik yang mudah dibaca.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="cta-section text-center">
        <h2>Mulai Bisnis Anda dengan e-KasirKu</h2>
        <a href="pages/register.php" class="cta-button">Daftar Sekarang</a>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials-section">
        <div class="container">
            <h2>Testimonial Pengguna</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p>"e-KasirKu sangat membantu saya dalam mengelola penjualan dan stok barang. Aplikasi ini sangat mudah digunakan!"</p>
                        <p>- John Doe, Pemilik Toko Elektronik</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p>"Dengan e-KasirKu, saya bisa melihat laporan penjualan dan keuangan saya setiap saat. Sangat praktis!"</p>
                        <p>- Jane Smith, Pemilik Kafe</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <p>"Aplikasi ini membantu saya mengelola bisnis dengan lebih efisien. Terima kasih e-KasirKu!"</p>
                        <p>- Robert Lee, Pemilik Toko Buku</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 e-KasirKu - Semua hak cipta dilindungi</p>
        <div class="social-icons">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>

</body>

</html>
