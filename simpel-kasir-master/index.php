<?php
    // Menampilkan error jika ada masalah sistem (opsional saat debugging)
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    // Pemanggilan path yang aman di server hosting/Linux
    require_once __DIR__ . '/conf/init.php';
    
    // Cek status login
    cek();

    // Jika pengguna belum login atau session user kosong, arahkan ke halaman login
    if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id_bisnis'])) {
        header("Location: pages/login.php");
        exit();
    }

    // Ambil ID Bisnis dari sesi pengguna
    $id_bisnis = $_SESSION['user']['id_bisnis'];

    // Ambil data bisnis berdasarkan ID bisnis yang login
    $sql_bisnis = "SELECT nama_bisnis FROM bisnis WHERE id_bisnis = {$id_bisnis}";
    $res_bisnis = query($sql_bisnis);
    $bisnis = mysqli_fetch_assoc($res_bisnis);
    $nama_bisnis = $bisnis['nama_bisnis'] ?? 'Toko';  // Nama bisnis yang login

    $tahun = date('Y');
    $bulan = date('m');
    $tanggal = date('Y-m-d');

    // Query untuk menghitung total omset per bulan dan per hari
    $sql = "SELECT 
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 1 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS Jan,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 2 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS Feb,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 3 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS Mar,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 4 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS Apr,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 5 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS May,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 6 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS Jun,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 7 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS Jul,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 8 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS Aug,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 9 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS Sep,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 10 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS Okt,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 11 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS Nov,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = 12 AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS Des,
                (SELECT count(proid) 
                 FROM produk p 
                 WHERE p.id_bisnis = {$id_bisnis}) AS totalbarang,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE tratanggal = '{$tanggal}' AND t.id_bisnis = {$id_bisnis}) AS hari,
                (SELECT sum(tratotal) 
                 FROM transaksi t 
                 WHERE month(tratanggal) = {$bulan} AND year(tratanggal) = {$tahun} AND t.id_bisnis = {$id_bisnis}) AS bulan";

    // Eksekusi query untuk mendapatkan data transaksi
    $res = query($sql);
    $row = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Dashboard - KasirKu</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css?h=3c16114e461561544db42dd299b535e5">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.0/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.4.1/css/simple-line-icons.min.css">
    <link rel="stylesheet" href="assets/css/styles.min.css?h=d41d8cd98f00b204e9800998ecf8427e">
</head>

<body id="page-top">
    <div id="wrapper">
        <nav class="navbar navbar-dark align-items-start sidebar sidebar-dark accordion bg-gradient-primary p-0">
            <div class="container-fluid d-flex flex-column p-0">
                <a class="navbar-brand d-flex justify-content-center align-items-center sidebar-brand m-0" href="#">
                    <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-laugh-wink"></i></div>
                    <div class="sidebar-brand-text mx-3"><span><?= htmlspecialchars($nama_bisnis) ?> </span></div>
                </a>
                <hr class="sidebar-divider my-0">
                <ul class="nav navbar-nav text-light" id="accordionSidebar">
                    <li class="nav-item" role="presentation"><a class="nav-link active" href="index.php"><i class="fas fa-tachometer-alt" style="font-size: 20px;"></i><span style="margin-left: 10px;font-size: 18px;">Dashboard</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="pages/barang.php"><i class="icon-layers" style="font-size: 20px;"></i><span style="margin-left: 10px;font-size: 18px;">Data Barang</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="pages/penjualan.php"><i class="icon-basket" style="font-size: 20px;"></i><span style="margin-left: 10px;font-size: 18px;">Penjualan</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="pages/laporan.php"><i class="icon-list" style="font-size: 20px;"></i><span style="font-size: 18px;margin-left: 10px;">Laporan</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="pages/about.php"><i class="icon-info" style="font-size: 20px;"></i><span style="font-size: 18px;margin-left: 10px;">Tentang KasirKu</span></a></li>
                </ul>
                <div class="text-center d-none d-md-inline">
                    <div class="row">
                        <div class="col"><a href="pages/logout.php" class="btn btn-primary" style="background-color: #e74a3b;"><i class="icon-logout" style="margin-right: 10px;font-size: 18px;"></i>Logout</a></div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                <nav class="navbar navbar-light navbar-expand bg-white shadow mb-4 topbar static-top"></nav>
                <div class="container-fluid">
                    <div class="d-sm-flex justify-content-between align-items-center mb-4">
                        <h3 class="text-dark mb-0">Dashboard - <?= htmlspecialchars($nama_bisnis) ?></h3>
                    </div>
                    <!-- Start: Chart -->
                    <div class="row">
                        <div class="col-lg-7 col-xl-8">
                            <div class="card shadow mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <h6 class="text-primary font-weight-bold m-0">Grafik Omset</h6>
                                </div>
                                <div class="card-body">
                                    <div class="chart-area">
                                        <canvas id="omsetChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5 col-xl-4">
                            <div class="card shadow border-left-primary py-2">
                                <div class="card-body">
                                    <div class="row align-items-center no-gutters">
                                        <div class="col mr-2">
                                            <div class="text-uppercase text-primary font-weight-bold text-xs mb-1"><span>Jumlah produk</span></div>
                                            <div class="text-dark font-weight-bold h5 mb-0"><span><?= $row['totalbarang'] ?? 0 ?> Produk</span></div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-calendar fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="card shadow border-left-success py-2">
                                <div class="card-body">
                                    <div class="row align-items-center no-gutters">
                                        <div class="col mr-2">
                                            <div class="text-uppercase text-success font-weight-bold text-xs mb-1"><span>Omset hari ini</span></div>
                                            <div class="text-dark font-weight-bold h5 mb-0"><span>Rp <?= number_format($row['hari'] ?? 0, 2) ?></span></div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-dollar-sign fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                            <div class="card shadow border-left-info py-2">
                                <div class="card-body">
                                    <div class="row align-items-center no-gutters">
                                        <div class="col mr-2">
                                            <div class="text-uppercase text-info font-weight-bold text-xs mb-1"><span>Omset Bulan ini</span></div>
                                            <div class="row no-gutters align-items-center">
                                                <div class="col"><span>Rp <?= number_format($row['bulan'] ?? 0, 2) ?></span></div>
                                            </div>
                                        </div>
                                        <div class="col-auto"><i class="fas fa-clipboard-list fa-2x text-gray-300"></i></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <footer class="bg-white sticky-footer">
                <div class="container my-auto">
                    <div class="text-center my-auto copyright"><span>Copyright © KasirKu 2025</span></div>
                </div>
            </footer>
        </div><a class="border rounded d-inline scroll-to-top" href="#page-top"><i class="fas fa-angle-up"></i></a>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.min.js"></script>
    <script>
        var ctx = document.getElementById("omsetChart").getContext("2d");
        var omsetChart = new Chart(ctx, {
            type: "line",
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Okt", "Nov", "Des"],
                datasets: [{
                    label: "Omset",
                    data: [
                        <?= $row['Jan'] ?? 0 ?>,
                        <?= $row['Feb'] ?? 0 ?>,
                        <?= $row['Mar'] ?? 0 ?>,
                        <?= $row['Apr'] ?? 0 ?>,
                        <?= $row['May'] ?? 0 ?>,
                        <?= $row['Jun'] ?? 0 ?>,
                        <?= $row['Jul'] ?? 0 ?>,
                        <?= $row['Aug'] ?? 0 ?>,
                        <?= $row['Sep'] ?? 0 ?>,
                        <?= $row['Okt'] ?? 0 ?>,
                        <?= $row['Nov'] ?? 0 ?>,
                        <?= $row['Des'] ?? 0 ?>
                    ],
                    backgroundColor: "rgba(78, 115, 223, 0.05)",
                    borderColor: "rgba(78, 115, 223, 1)",
                    fill: true
                }]
            },
            options: {
                scales: {
                    xAxes: [{
                        gridLines: {
                            color: "rgb(234, 236, 244)",
                            zeroLineColor: "rgb(234, 236, 244)",
                            drawBorder: false,
                            drawTicks: false
                        },
                        ticks: {
                            fontColor: "#858796",
                            padding: 20
                        }
                    }],
                    yAxes: [{
                        gridLines: {
                            color: "rgb(234, 236, 244)",
                            zeroLineColor: "rgb(234, 236, 244)",
                            drawBorder: false,
                            drawTicks: false
                        },
                        ticks: {
                            fontColor: "#858796",
                            padding: 20
                        }
                    }]
                }
            }
        });
    </script>
    <script src="assets/js/script.min.js?h=b86d882c5039df370319ea6ca19e5689"></script>
</body>

</html>