<?php
include 'koneksi.php';
session_start();

if ($_SESSION['user'] && $_SESSION['nik']) {
    $user = $_SESSION['user'];
    $nik = $_SESSION['nik'];

    $sql = "SELECT * FROM user WHERE user = '$user' AND nik = '$nik'";
    $result = mysqli_query($koneksi, $sql); 
    
} else {
    header('location:../login.php');

}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/mt_captcha/interceptor.js">
    </script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/turnstile/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/turnstile/hunter.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/amazon_waf/interceptor.js">
    </script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/yandex/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/lemin/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/arkoselabs/hunter.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/arkoselabs/interceptor.js">
    </script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/recaptcha/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/recaptcha/hunter.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/keycaptcha/hunter.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/hcaptcha/hunter.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/hcaptcha/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/geetest_v4/interceptor.js">
    </script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/geetest/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/communication_helpers.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/core_helpers.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/mt_captcha/interceptor.js">
    </script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/turnstile/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/turnstile/hunter.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/amazon_waf/interceptor.js">
    </script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/yandex/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/lemin/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/arkoselabs/hunter.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/arkoselabs/interceptor.js">
    </script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/recaptcha/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/recaptcha/hunter.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/keycaptcha/hunter.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/hcaptcha/hunter.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/hcaptcha/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/geetest_v4/interceptor.js">
    </script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/captcha/geetest/interceptor.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/communication_helpers.js"></script>
    <script src="chrome-extension://ifibfemgeogfhoebkmokieepdoobkbpo/content/core_helpers.js"></script>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Rental Mobil</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <captcha-widgets></captcha-widgets>
</head>

<body id="page-top">
    <captcha-widgets></captcha-widgets>




    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Rental Mobil</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="dasbor.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Interface
            </div>



            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Persetujuan</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Permintaan:</h6>
                        <a class="collapse-item" href="Persetujuan.php">Daftar Persetujuan</a>
                    </div>
                </div>
            </li>



















            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar 

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->


                        <!-- Nav Item - Alerts -->


                        <!-- Nav Item - Messages -->


                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">
                                    <?= htmlspecialchars($user) ?></span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">

                                <a class="dropdown-item" href="../logout.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid ">

                    <!-- Outer Row -->
                    <div class="row justify-content-center mt-0">

                        <div class="col-xl-8 col-lg-12 col-md-9 w-auto">

                            <div class="card o-hidden border-0 shadow-lg my-5">
                                <div class="card-body p-0">
                                    <!-- Nested Row within Card Body -->
                                    <div class="row">
                                        <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                                        <div class="col-lg-12">
                                            <div class="p-5 ">
                                                <div class="text-center">
                                                    <h4 class="h2 text-gray-900 mb-4">Form Pembayaran</h4>
                                                </div>
                                                <!-- Tombol Tambah -->
                                                <?php
include 'koneksi.php';

if (isset($_GET['id_bayar'])) {
    $id_bayar = $_GET['id_bayar'];
    
    $query = "SELECT t.*, m.nama AS nama_member, mb.nopol, k.denda, b.total_bayar, b.status, k.id_kembali, t.kekurangan
              FROM tbl_bayar b
              INNER JOIN tbl_kembali k ON b.id_kembali = k.id_kembali
              INNER JOIN tbl_transaksi t ON k.id_transaksi = t.id_transaksi
              INNER JOIN tbl_member m ON t.nik = m.nik
              INNER JOIN tbl_mobil mb ON t.nopol = mb.nopol
              WHERE b.id_bayar = '$id_bayar'";
    $result = mysqli_query($koneksi, $query);
    $data_transaksi = mysqli_fetch_assoc($result);
    
    if (!$data_transaksi) {
        echo "Data transaksi tidak ditemukan!";
        exit;
    }

    $total_bayar_sebelumnya = $data_transaksi['total_bayar'];
    $status = $data_transaksi['status'];
    $kekurangan = $data_transaksi['kekurangan'];
    $denda = $data_transaksi['denda'] ?? 0;
    $id_transaksi = $data_transaksi['id_transaksi'];
    
} else {
    echo "ID Bayar tidak diberikan!";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $total_bayar_input = $_POST['total_bayar'];

    // Hitung total bayar baru
    $total_bayar_baru = $total_bayar_sebelumnya + $total_bayar_input;
    
    // Hitung total yang harus dibayar
    $total_harus_dibayar = $kekurangan + $denda;

    // Tambahkan debugging untuk melihat nilai pembayaran
    echo "Total bayar sebelumnya: $total_bayar_sebelumnya <br>";
    echo "Total bayar input: $total_bayar_input <br>";
    echo "Total bayar baru: $total_bayar_baru <br>";
    echo "Total harus dibayar: $total_harus_dibayar <br>";

    // Periksa apakah sudah mencapai total bayar yang harus dibayar
    if (round($total_bayar_baru, 2) >= round($total_harus_dibayar, 2)) {
        $status = 'lunas';
        $total_bayar_baru = $total_harus_dibayar;
    }

    // Update data pembayaran di `tbl_bayar`
    $update_bayar = "UPDATE tbl_bayar 
                     SET tgl_bayar = NOW(), total_bayar = '$total_bayar_baru', status = '$status' 
                     WHERE id_bayar = '$id_bayar'";

    if (mysqli_query($koneksi, $update_bayar)) {
        if ($status === 'lunas') {
            $update_transaksi = "UPDATE tbl_transaksi SET status = 'selesai' WHERE id_transaksi = '$id_transaksi'";
            
            if (mysqli_query($koneksi, $update_transaksi)) {
                $nopol = $data_transaksi['nopol'];
                $update_status_mobil = "UPDATE tbl_mobil SET status = 'tersedia' WHERE nopol = '$nopol'";
                
                if (mysqli_query($koneksi, $update_status_mobil)) {
                    echo "<script>alert('Pembayaran berhasil, status transaksi diperbarui dan mobil tersedia kembali.'); window.location.href='dasbor.php';</script>";
                } else {
                    echo "Gagal memperbarui status mobil: " . mysqli_error($koneksi);
                }
            } else {
                echo "Gagal memperbarui status transaksi: " . mysqli_error($koneksi);
            }
        } else {
            echo "<script>alert('Pembayaran Anda berhasil, namun masih ada kekurangan. Silakan lanjutkan pembayaran.'); window.location.href='bayar.php?id_bayar=$id_bayar';</script>";
        }
    } else {
        echo "Pembayaran gagal: " . mysqli_error($koneksi);
    }
    exit;
}
?>




                                                <div class="container mt-4">
                                                    <form action="" method="POST">
                                                        <div class="form-group">
                                                            <label><b>Nama User:</b></label>
                                                            <span><?php echo $data_transaksi['nama_member'];  ?></span>
                                                            <input type="hidden" class="form-control" value="" readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label><b>Status Pembayaran:</b></label>
                                                            <span><?php echo ucfirst($data_transaksi['status']); ?></span>
                                                            <input type="hidden" class="form-control"
                                                                value="<?php echo $data_transaksi['status']; ?>"
                                                                readonly>
                                                        </div>

                                                        <div class="form-group">
                                                            <label><b>Nopol Mobil:</b></label>
                                                            <span><?php echo $data_transaksi['nopol']; ?></span>
                                                            <input type="hidden" class="form-control" value="" readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label><b>Tanggal Ambil:</b></label>
                                                            <span><?php echo $data_transaksi['tgl_ambil']; ?></span>
                                                            <input type="hidden" class="form-control" value="" readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label><b>Tanggal Kembali:</b></label>
                                                            <span><?php echo $data_transaksi['tgl_kembali']; ?></span>
                                                            <input type="hidden" class="form-control"
                                                                value="<?php echo $data_transaksi['tgl_kembali']; ?>"
                                                                readonly>
                                                        </div>



                                                        <div class="form-group">
                                                            <label><b>Denda:</b></label>
                                                            <span>Rp.<?php echo number_format($denda, 2, ',', '.') ; ?></span>
                                                            <input type="hidden" class="form-control" id="denda"
                                                                value="<?php echo $denda; ?>" readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label><b>Downpayment:</b></label>
                                                            <span>Rp.<?php echo number_format($data_transaksi['downpayment'], 2, ',', '.'); ?></span>
                                                            <input type="hidden" class="form-control" id="downpayment"
                                                                value="<?php echo $data_transaksi['downpayment']; ?>"
                                                                readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label><b>Total yang harus anda bayar:</b></label>
                                                            <span>Rp.<?php
                                                            $total_yang_harus_bayar = $data_transaksi['downpayment']+$data_transaksi['kekurangan'];
                                                            echo number_format( $total_yang_harus_bayar, 2, ',', '.'); ?></span>
                                                            <input type="hidden" class="form-control" id="downpayment"
                                                                value="<?php echo $data_transaksi['downpayment']+$data_transaksi['kekurangan']; ?>"
                                                                readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label><b>Total yang sudah anda bayar:</b> </label>
                                                            <span>Rp.<?php echo number_format($data_transaksi['total_bayar'] , 2, ',', '.'); ?></span>
                                                            <input type="hidden" class="form-control" id="kekurangan"
                                                                value="<?php $total = $data_transaksi['total_bayar']; ?>"
                                                                readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label><b>Kekurangan:</b> </label>
                                                            <span>Rp.<?php echo number_format($total_yang_harus_bayar-$total_bayar_sebelumnya, 2, ',', '.'); ?></span>
                                                            <input type="hidden" class="form-control" id="kekurangan"
                                                                value="<?php echo $data_transaksi['kekurangan']; ?>"
                                                                readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label><b>Pembayaran anda:</b></label>
                                                            <input type="text" class="form-control" id="inputTotalBayar"
                                                                name="total_bayar" oninput="cekStatus()">
                                                        </div>

                                                        <button type="submit" class="btn btn-primary">Bayar</button>
                                                    </form>
                                                </div>












                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright © Your Website 2020</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>







</body>

</html>