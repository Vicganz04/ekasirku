<?php
    $msg = "";
    if (!isset($_SESSION["cart"])) {
        $_SESSION["cart"] = [];  // Memastikan cart diinisialisasi jika belum ada
    }
    
    require('../conf/init.php');
    cek();
    $tanggal = date("Y-m-d");
    $trapelanggan = isset($_POST['trapelanggan']) ? $_POST['trapelanggan'] : "";
    $metode_pembayaran = isset($_POST['metode_pembayaran']) ? $_POST['metode_pembayaran'] : "";  // Ambil pilihan metode pembayaran

    if (isset($_POST['simpan'])){
        $cart = $_SESSION['cart'];
        $trafaktur = getFaktur();  // Ambil nomor faktur
        $user = $_SESSION['user'];
        $userid = $user['userid'];
        $id_bisnis = $user['id_bisnis']; // Pastikan mengambil id_bisnis dari session
        $err = 0;
        $grandtotal = 0;

        start(); // Mulai transaksi

        if (empty($trapelanggan)) {
            $msg = 'Harap masukkan data dengan benar';
        } else if (count($cart) == 0) {
            $msg = 'Keranjang Kosong';
        } else if (empty($metode_pembayaran)) {  // Validasi jika metode pembayaran tidak dipilih
            $msg = 'Harap pilih metode pembayaran';
        } else {
            // Masukkan transaksi utama ke dalam tabel 'transaksi' terlebih dahulu
            $sql_transaksi = "INSERT INTO transaksi (trafaktur, tratanggal, trapelanggan, tratotal, userid, id_bisnis, metode_pembayaran) 
                              VALUES ('$trafaktur', '$tanggal', '$trapelanggan', 0, $userid, $id_bisnis, '$metode_pembayaran')";
            if (!query($sql_transaksi)) {
                $msg = 'Gagal menyimpan transaksi utama';
                rollback();
                exit;
            }

            // Masukkan detail transaksi ke dalam tabel 'transaksi_detail'
            foreach ($cart as $item) {
                $proid = $item['proid'];
                $harga = $item['proharga'];
                $jumlah = $item['jumlah'];
                $subtotal = $harga * $jumlah;  // Menghitung subtotal untuk setiap item

                // Masukkan detail transaksi ke dalam transaksi_detail
                $sql_detail = "INSERT INTO transaksi_detail (trafaktur, proid, tdjumlah, tdharga, tdsubtotal, id_bisnis)
                               VALUES ('$trafaktur', $proid, $jumlah, $harga, $subtotal, $id_bisnis)";
                if (!query($sql_detail)) {
                    $err += 1;
                }
                $grandtotal += $subtotal;
            }

            // Update total transaksi setelah memasukkan detail
            $sql_update_total = "UPDATE transaksi SET tratotal = $grandtotal WHERE trafaktur = '$trafaktur'";
            if (!query($sql_update_total)) {
                $msg = 'Gagal memperbarui total transaksi';
                rollback();
                exit;
            }

            // Jika tidak ada error, commit transaksi
            if ($err == 0) {
                commit();
                unset($_SESSION['cart']);
                $msg = 'Penjualan Berhasil disimpan';
            } else {
                rollback();
                $msg = 'Gagal menyimpan transaksi detail';
            }
        }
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
    <title>Penjualan - <?= $nama_bisnis ?></title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css?h=3c16114e461561544db42dd299b535e5">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.0/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.4.1/css/simple-line-icons.min.css">
    <link rel="stylesheet" href="../assets/css/styles.min.css?h=d41d8cd98f00b204e9800998ecf8427e">
</head>

<body id="page-top">
    <div id="wrapper">
        <nav class="navbar navbar-dark align-items-start sidebar sidebar-dark accordion bg-gradient-primary p-0">
            <div class="container-fluid d-flex flex-column p-0">
                <a class="navbar-brand d-flex justify-content-center align-items-center sidebar-brand m-0" href="#">
                    <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-laugh-wink"></i></div>
                    <div class="sidebar-brand-text mx-3"><span><?= $nama_bisnis ?></span></div>
                </a>
                <hr class="sidebar-divider my-0">
                <ul class="nav navbar-nav text-light" id="accordionSidebar">
                    <li class="nav-item" role="presentation"><a class="nav-link" href="../index.php"><i class="fas fa-tachometer-alt" style="font-size: 20px;"></i><span style="margin-left: 10px;font-size: 18px;">Dashboard</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link active" href="penjualan.php"><i class="icon-basket" style="font-size: 20px;"></i><span style="margin-left: 10px;font-size: 18px;">Penjualan</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="barang.php"><i class="icon-layers" style="font-size: 20px;"></i><span style="margin-left: 10px;font-size: 18px;">Data Barang</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="laporan.php"><i class="icon-list" style="font-size: 20px;"></i><span style="font-size: 18px;margin-left: 10px;">Laporan</span></a></li>
                    <li class="nav-item" role="presentation"><a class="nav-link" href="about.php"><i class="icon-info" style="font-size: 20px;"></i><span style="font-size: 18px;margin-left: 10px;">Tentang KasirKu</span></a></li>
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
                <nav class="navbar navbar-light navbar-expand bg-white shadow mb-4 topbar static-top"></nav>
                <div class="container-fluid">
                    <h3 class="text-dark mb-4">Penjualan</h3>
                    <?= $msg ? '<h6 class="text-dark mb-4">'.$msg.'</h6>' : "" ?>
                    <form method="POST">
                        <div class="row">
                            <div class="col">
                                <div class="card shadow">
                                    <div class="card-header py-3">
                                        <p class="text-primary m-0 font-weight-bold">Detail Penjualan</p>
                                    </div>
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="address"><strong>Nama Pelanggan</strong><br></label>
                                            <input class="form-control" type="text" placeholder="Nama Pelanggan" value="<?= $trapelanggan ?>" name="trapelanggan">
                                        </div>
                                        <div class="form-row">
                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="city"><strong>No Faktur</strong></label>
                                                    <input class="form-control" type="text" name="trafaktur" disabled value="<?= getFaktur() ?>">
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="form-group">
                                                    <label for="country"><strong>Tanggal</strong></label>
                                                    <input class="form-control" type="text" disabled value="<?= $tanggal ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="metode_pembayaran"><strong>Metode Pembayaran</strong><br></label>
                                            <select class="form-control" name="metode_pembayaran">
                                                <option value="Cash" <?= $metode_pembayaran == 'Cash' ? 'selected' : '' ?>>Cash</option>
                                                <option value="QRIS" <?= $metode_pembayaran == 'QRIS' ? 'selected' : '' ?>>QRIS</option>
                                                <option value="Kartu Debit" <?= $metode_pembayaran == 'Kartu Debit' ? 'selected' : '' ?>>Kartu Debit</option>
                                                <option value="Transfer Bank" <?= $metode_pembayaran == 'Transfer Bank' ? 'selected' : '' ?>>Transfer Bank</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card">
                                    <div class="card-header py-3">
                                        <p class="text-primary m-0 font-weight-bold">Data Keranjang</p>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>Produk</th>
                                                        <th>Jumlah</th>
                                                        <th>Harga</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $cart = $_SESSION['cart'];
                                                    $total = 0;

                                                    if ($cart) {
                                                        foreach ($cart as $i => $val) {
                                                            ?>
                                                            <tr>
                                                                <td><?= $val['pronama'] ?></td>
                                                                <td><?= number_format($val['jumlah'], 2) ?></td>
                                                                <td><?= number_format($val['proharga'], 2) ?></td>
                                                                <td><a href="penjualan-hapus.php?p=<?= $val['proid']?>" class="btn btn-primary" style="background-color: #e74a3b;">Hapus</a></td>
                                                            </tr>
                                                            <?php
                                                            $total += $val['proharga'] * $val['jumlah'];
                                                        }
                                                    }
                                                    ?>
                                                    <tr></tr>
                                                </tbody>
                                                <tfoot>
                                                    <tr>
                                                        <td>Jumlah Pembelanjaan : <?= number_format($total, 2) ?></td>
                                                    </tr>
                                                </tfoot>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" style="margin-top: 10px;">
                                    <div class="col"><a href="penjualan-pilih.php" class="btn btn-primary" style="width: 100%;background-color: #36b9cc;">Pilih Produk</a></div>
                                    <div class="col"><input class="btn btn-primary" type="submit" style="width: 100%;background-color: #1cc88a;" name="simpan" value="Simpan" /></div>
                                </div>
                            </div>
                        </div>
                    </form>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.js"></script>
    <script src="../assets/js/script.min.js?h=b86d882c5039df370319ea6ca19e5689"></script>
</body>

</html>
