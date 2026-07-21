<!-- 
    created by msaifa
    @ 2020
 -->
<?php
    $msg = "";
    require '../conf/init.php';
    cek(); // Mengecek apakah pengguna sudah login

    if (isset($_GET['i'])) {
        $proid = $_GET['i'];

        // Ambil ID Bisnis dari session pengguna yang sedang login
        $id_bisnis = $_SESSION['id_bisnis'];

        // Query untuk memastikan produk yang akan dihapus adalah milik bisnis yang login
        $sql_check = "SELECT * FROM produk WHERE proid = $proid AND id_bisnis = $id_bisnis";
        $res_check = query($sql_check);

        if (mysqli_num_rows($res_check) == 1) {
            // Jika produk milik bisnis yang login, lakukan penghapusan
            $sql = "DELETE FROM produk WHERE proid = $proid";
            
            if (query($sql)) {
                header("Location: {$base_url}pages/barang.php"); // Redirect ke halaman barang setelah berhasil
            } else {
                $msg = 'Gagal Menghapus Produk. Coba lagi!';
            }
        } else {
            // Jika produk tidak milik bisnis yang login, redirect ke halaman barang dengan pesan error
            $msg = 'Anda tidak memiliki akses untuk menghapus produk ini!';
            header("Location: {$base_url}pages/barang.php?msg=" . urlencode($msg));
        }
    } else {
        header("Location: {$base_url}pages/barang.php");
    }

        // Ambil ID Bisnis dari sesi pengguna
    $id_bisnis = $_SESSION['user']['id_bisnis'];
    
    $sql_bisnis = "SELECT nama_bisnis FROM bisnis WHERE id_bisnis = {$id_bisnis}";
    $res_bisnis = query($sql_bisnis);
    $bisnis = mysqli_fetch_assoc($res_bisnis);
    $nama_bisnis = $bisnis['nama_bisnis'];  // Nama bisnis yang login
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Page Not Found - KasirDanil</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">
    <link rel="stylesheet" href="assets/fonts/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/fonts/simple-line-icons.min.css">
    <link rel="stylesheet" href="assets/css/untitled.css">
</head>

<body id="page-top">
    <div id="wrapper">
        <nav class="navbar navbar-dark align-items-start sidebar sidebar-dark accordion bg-gradient-primary p-0">
            <div class="container-fluid d-flex flex-column p-0">
                <a class="navbar-brand d-flex justify-content-center align-items-center sidebar-brand m-0" href="#">
                    <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-laugh-wink"></i></div>
                    <div class="sidebar-brand-text mx-3"><span>KasirDanil</span></div>
                </a>
                <hr class="sidebar-divider my-0">
                <ul class="nav navbar-nav text-light" id="accordionSidebar">
                    <li class="nav-item" role="presentation"><a class="nav-link" href="../index.php"><i class="fas fa-tachometer-alt" style="font-size: 20px;"></i><span style="margin-left: 10px;font-size: 18px;">Dashboard</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="barang.php"><i class="icon-layers" style="font-size: 20px;"></i><span style="margin-left: 10px;font-size: 18px;">Data Barang</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="penjualan.php"><i class="icon-basket" style="font-size: 20px;"></i><span style="margin-left: 10px;font-size: 18px;">Penjualan</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="laporan.php"><i class="icon-list" style="font-size: 20px;"></i><span style="font-size: 18px;margin-left: 10px;">Laporan</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="about.php"><i class="icon-info" style="font-size: 20px;"></i><span style="font-size: 18px;margin-left: 10px;">Tentang KasirDanil</span></a></li>
                    <li class="nav-item" role="presentation"></li>
                </ul>
                <div class="text-center d-none d-md-inline">
                    <div class="row">
                        <div class="col"><a href="logout.php" class="btn btn-primary" style="background-color: #e74a3b;"><i class="icon-logout" style="margin-right: 10px;font-size: 18px;"></i>Logout</a></div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="d-flex flex-column" id="content-wrapper">
            <div id="content">
                <div class="container-fluid">
                    <div class="text-center mt-5">
                        <?php if ($msg): ?>
                            <p class="text-dark mb-5 lead"><?= $msg ?></p>
                        <?php else: ?>
                            <p class="text-dark mb-5 lead">Produk berhasil dihapus!</p>
                        <?php endif; ?>
                        <p class="text-black-50 mb-0">Kembali ke <a href="<?= $base_url ?>pages/barang.php">Data Barang</a></p>
                    </div>
                </div>
            </div>

            <footer class="bg-white sticky-footer">
                <div class="container my-auto">
                    <div class="text-center my-auto copyright"><span>Copyright © KasirDanil 2025</span></div>
                </div>
            </footer>
        </div><a class="border rounded d-inline scroll-to-top" href="#page-top"><i class="fas fa-angle-up"></i></a>
    </div>

    <script src="../assets/js/jquery.min.js"></script>
    <script src="../assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="../assets/js/chart.min.js"></script>
    <script src="../assets/js/bs-init.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.js"></script>
    <script src="../assets/js/theme.js"></script>
</body>

</html>
