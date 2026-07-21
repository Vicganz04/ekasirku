<!-- 
    created by msaifa
    @ 2020
 -->
<?php
    $msg = ""; // Tambahkan ini di awal sebelum $msg digunakan
    
    require '../conf/init.php';

    if (isset($_POST['simpan'])) {
        // Ambil data yang diinputkan oleh pengguna
        $username = $_POST['username'];
        $userpass = $_POST['userpass'];
        $nama_bisnis = $_POST['nama_bisnis'];
        $alamat_bisnis = $_POST['alamat_bisnis'];

        // Validasi input
        if (empty($username) || empty($userpass) || empty($nama_bisnis) || empty($alamat_bisnis)) {
            $msg = 'Harap masukkan data dengan benar';
        } else {
            // Masukkan data bisnis terlebih dahulu
            $sql_bisnis = "INSERT INTO bisnis (nama_bisnis, alamat_bisnis) VALUES ('$nama_bisnis', '$alamat_bisnis')";
            
            if (query($sql_bisnis)) {
                $id_bisnis = mysqli_insert_id($koneksi);  // Ambil id_bisnis yang baru saja ditambahkan

                // Masukkan data user dengan kaitkan ke bisnis yang baru
                $sql_user = "INSERT INTO user (username, userpass, id_bisnis) VALUES ('$username', '$userpass', $id_bisnis)";
                
                if (query($sql_user)) {
                    $msg = 'Registrasi Berhasil. Silakan Login!';
                    header("Location: login.php"); // Redirect ke halaman login
                } else {
                    $msg = 'Pendaftaran user gagal!';
                }
            } else {
                $msg = 'Pendaftaran bisnis gagal!';
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Registrasi - KasirKu</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css?h=3c16114e461561544db42dd299b535e5">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.12.0/css/all.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.4.1/css/simple-line-icons.min.css">
    <link rel="stylesheet" href="../assets/css/styles.min.css?h=d41d8cd98f00b204e9800998ecf8427e">
</head>

<body class="bg-gradient-primary">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-12 col-xl-10">
                <div class="card shadow-lg o-hidden border-0 my-5">
                    <div class="card-body p-0">
                        <div class="row">
                            <div class="col-lg-6 d-none d-lg-flex">
                                <div class="flex-grow-1 bg-login-image" style="background-image: url('../assets/img/kasir.jpg');"></div>
                            </div>
                            <div class="col-lg-6">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h4 class="text-dark mb-4">Registrasi Akun KasirKu</h4>
                                        <?= $msg ? '<h6 class="text-dark mb-4">' . $msg . '</h6>' : "" ?>
                                    </div>
                                    <form class="user" method="POST">
                                        <div class="form-group">
                                            <input class="form-control form-control-user" type="text" placeholder="Username" name="username" required>
                                        </div>
                                        <div class="form-group">
                                            <input class="form-control form-control-user" type="password" placeholder="Password" name="userpass" required>
                                        </div>
                                        <div class="form-group">
                                            <input class="form-control form-control-user" type="text" placeholder="Nama Bisnis" name="nama_bisnis" required>
                                        </div>
                                        <div class="form-group">
                                            <textarea class="form-control form-control-user" placeholder="Alamat Bisnis" name="alamat_bisnis" required></textarea>
                                        </div>
                                        <input class="btn btn-primary btn-block text-white btn-user" type="submit" name="simpan" value="Daftar">
                                        <hr>
                                    </form>
                                    <!-- Link ke halaman login jika sudah punya akun -->
                                    <div class="text-center">
                                        <a class="small" href="login.php">Sudah punya akun? Login di sini!</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.js"></script>
    <script src="../assets/js/script.min.js?h=b86d882c5039df370319ea6ca19e5689"></script>
</body>

</html>
