<?php
include 'koneksi.php';
session_start();

if ($_SESSION['user'] && $_SESSION['nik']) {
    $user = $_SESSION['user'];
    $nik = $_SESSION['nik'];

    $sql = "SELECT * FROM user WHERE user = '$user' AND nik = '$nik'";
    $result = mysqli_query($koneksi, $sql);


     // Mengambil data mobil dari tbl_mobil
     $sql_mobil = "SELECT * FROM tbl_mobil WHERE status = 'tersedia'";
     $result_mobil = mysqli_query($koneksi, $sql_mobil);

     
    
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

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Tabel Transaksi</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap"
        rel="stylesheet">



    <!-- Custom styles for this template-->
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

    <style type="text/css">
    /* Chart.js */
    @keyframes chartjs-render-animation {
        from {
            opacity: .99
        }

        to {
            opacity: 1
        }
    }

    .chartjs-render-monitor {
        animation: chartjs-render-animation 1ms
    }

    .chartjs-size-monitor,
    .chartjs-size-monitor-expand,
    .chartjs-size-monitor-shrink {
        position: absolute;
        direction: ltr;
        left: 0;
        top: 0;
        right: 0;
        bottom: 0;
        overflow: hidden;
        pointer-events: none;
        visibility: hidden;
        z-index: -1
    }

    .chartjs-size-monitor-expand>div {
        position: absolute;
        width: 1000000px;
        height: 1000000px;
        left: 0;
        top: 0
    }

    .chartjs-size-monitor-shrink>div {
        position: absolute;
        width: 200%;
        height: 200%;
        left: 0;
        top: 0
    }
    </style>
    <captcha-widgets></captcha-widgets>
</head>

<body class="bg-gray-900" id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../index.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Rental Mobil </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item ">
                <a class="nav-link " href="dasbor.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dasbor</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Interface
            </div>

            <!-- Nav Item - Pages Collapse Menu -->


            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Tabel</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Tabel:</h6>
                        <a class="collapse-item active" href="tabel_transaksi.php">Tabel Transaksi</a>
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

                    <!-- Topbar Search -->


                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                        <li class="nav-item dropdown no-arrow d-sm-none">
                            <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-search fa-fw"></i>
                            </a>
                            <!-- Dropdown - Messages -->
                            <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in"
                                aria-labelledby="searchDropdown">
                                <form class="form-inline mr-auto w-100 navbar-search">
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light border-0 small"
                                            placeholder="Search for..." aria-label="Search"
                                            aria-describedby="basic-addon2">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" type="button">
                                                <i class="fas fa-search fa-sm"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </li>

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

                                <form action="" method="post">
                                    <button class="dropdown-item" name="logout">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        Logout
                                    </button>
                                </form>
                                <?php 
    if (isset($_POST['logout'])) {
        session_destroy();
        echo "<script>alert('Anda telah logout');window.location.href='../login.php';</script>";
    }
?>

                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Tabel transaksi</h1>

                    </div>

                    <!-- Content Row -->


                    <!-- Content Row -->

                    <div class="row ">

                        <!-- Area Chart -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Tabel Transaksi</h6>
                                    <h2 class="sticky-header mt-2">Ini adalah tabel transaksi anda!</h2>
                                </div>
                                <!-- Card Body -->
                                <div class="table-responsive container-fluid">
                                    <?php
include 'koneksi.php';

// Tentukan jumlah transaksi per halaman
$limit = 5;

// Ambil halaman saat ini dari URL, jika tidak ada maka set default halaman 1
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Hitung offset untuk query
$offset = ($page - 1) * $limit;

// Query untuk menghitung total jumlah transaksi dengan status 'booking' atau 'aprove'
$total_transaksi_query = "SELECT COUNT(*) as total FROM tbl_transaksi WHERE status IN ('booking', 'aprove','diambil','kembali', 'selesai')";
$total_transaksi_result = mysqli_query($koneksi, $total_transaksi_query);
$total_transaksi_row = mysqli_fetch_assoc($total_transaksi_result);
$total_transaksi = $total_transaksi_row['total'];

// Hitung total halaman
$total_pages = ceil($total_transaksi / $limit);

// Query untuk mengambil data transaksi dengan status 'booking' atau 'aprove' dengan LIMIT dan OFFSET
$data = mysqli_query($koneksi, "SELECT * FROM tbl_transaksi WHERE  nik = '$nik' LIMIT $limit OFFSET $offset");
?>

                                    <div class="container mt-4 p-0">
                                        <table class="table table-bordered table-responsive-xl table-hover"
                                            id="dataTable" width="100%" cellspacing="0">
                                            <thead class="text-light bg-gray-700">
                                                <tr>
                                                    <th>NO</th>
                                                    <th>Nik</th>
                                                    <th>Nopol</th>
                                                    <th>Tanggal Booking</th>
                                                    <th>Tanggal Ambil</th>
                                                    <th>Tanggal Kembali</th>
                                                    <th>Supir</th>
                                                    <th>Total</th>
                                                    <th>Downpayment</th>
                                                    <th>Kekurangan</th>
                                                    <th>Status</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
$no = $offset + 1; // Mengatur nomor urut sesuai offset
while ($d = mysqli_fetch_array($data)) {
    // Ambil id_transaksi dari transaksi saat ini
    $id_transaksi = $d['id_transaksi'];

    // Inisialisasi $data_bayar sebagai null
    $data_bayar = null;
    
    // Query untuk mengecek apakah ada entry di tbl_kembali terkait id_transaksi
    $sql_kembali = "SELECT id_kembali FROM tbl_kembali WHERE id_transaksi = '$id_transaksi' LIMIT 1";
    $query_kembali = mysqli_query($koneksi, $sql_kembali);
    $data_kembali = mysqli_fetch_assoc($query_kembali);

    if ($data_kembali) {
        // Ambil id_kembali dari hasil query
        $id_kembali = $data_kembali['id_kembali'];

        // Query untuk cek tbl_bayar terkait id_kembali
        $sql_bayar = "SELECT * FROM tbl_bayar WHERE id_kembali = '$id_kembali' AND status IN ('lunas', 'belum lunas') LIMIT 1";
        $query_bayar = mysqli_query($koneksi, $sql_bayar);
        $data_bayar = mysqli_fetch_assoc($query_bayar);
    }
?>
                                                <tr>
                                                    <td><?php echo $no++; ?></td>
                                                    <td><?php echo $d['nik']; ?></td>
                                                    <td><?php echo $d['nopol']; ?></td>
                                                    <td><?php echo $d['tgl_booking']; ?></td>
                                                    <td><?php echo $d['tgl_ambil']; ?></td>
                                                    <td><?php echo $d['tgl_kembali']; ?></td>
                                                    <td><?php echo ($d['supir'] == '1') ? 'Ya' : 'Tidak'; ?></td>
                                                    <td><?php echo $d['total']; ?></td>
                                                    <td><?php echo $d['downpayment']; ?></td>
                                                    <td><?php echo $d['kekurangan']; ?></td>
                                                    <td><?php echo $d['status']; ?></td>

                                                    <td class="text-center">
                                                        <?php 
            // Cek berbagai kondisi status transaksi
            if ($d['status'] == 'booking'): ?>
                                                        <button class="btn btn-danger disabled">Tunggu Persetujuan
                                                            admin</button>

                                                        <?php elseif ($d['status'] == 'aprove'): ?>
                                                        <button class=" btn btn-primary disabled">Silahkan ambil mobil
                                                            anda</button>

                                                        <?php elseif ($d['status'] == 'ambil'): ?>
                                                        <button class=" btn btn-primary disabled">Kembalikan mobil tepat
                                                            waktu</button>

                                                        <?php elseif ($d['status'] == 'kembali'): ?>
                                                        <?php if ($data_bayar): ?>
                                                        <!-- Jika sudah ada entry di tbl_bayar dengan status belum lunas -->
                                                        <?php if ($data_bayar['status'] == 'belum lunas'): ?>
                                                        <a href="bayar.php?id_bayar=<?php echo $data_bayar['id_bayar']; ?>"
                                                            class="btn btn-warning">Bayar</a>
                                                        <?php else: ?>
                                                        <button class=" btn btn-primary disabled">Tunggu petugas membuat
                                                            struk anda</button>
                                                        <?php endif; ?>
                                                        <?php else: ?>
                                                        <button class=" btn btn-primary disabled">Tunggu petugas membuat
                                                            struk anda</button>
                                                        <?php endif; ?>

                                                        <?php elseif ($d['status'] == 'selesai'): ?>
                                                        <button class="btn btn-success disabled">Transaksi ini telah
                                                            selesai</button>
                                                        <?php endif; ?>
                                                    </td>
                                                </tr>
                                                <?php 
}
?>

                                            </tbody>
                                        </table>
                                        <div class="d-flex justify-content-center mt-4">
                                            <nav>
                                                <ul class="pagination">
                                                    <?php
            // Tampilkan tombol "Previous" jika halaman lebih besar dari 1
            if ($page > 1) {
                echo '<li class="page-item"><a class="page-link" href="?page='.($page - 1).'">Previous</a></li>';
            }

            // Loop untuk membuat link halaman
            for ($i = 1; $i <= $total_pages; $i++) {
                if ($i == $page) {
                    echo '<li class="page-item active"><span class="page-link">'.$i.'</span></li>';
                } else {
                    echo '<li class="page-item"><a class="page-link" href="?page='.$i.'">'.$i.'</a></li>';
                }
            }

            // Tampilkan tombol "Next" jika halaman kurang dari total halaman
            if ($page < $total_pages) {
                echo '<li class="page-item"><a class="page-link" href="?page='.($page + 1).'">Next</a></li>';
            }
            ?>
                                                </ul>
                                            </nav>
                                        </div>

                                    </div>


                                </div>
                            </div>
                            <footer class="sticky-footer d-flex ">
                                <div class="container my-auto d-flex justify-content-between">
                                    <div class="copyright my-auto">
                                        <span>CopyKanan © Aplikasi Rental Mobil (UK)</span>
                                    </div>
                                    <div class="copyright my-auto">
                                        <span>By: me</span>
                                    </div>
                                </div>
                            </footer>
                        </div>


                        <!-- Pie Chart -->

                    </div>

                    <!-- Footer -->

                    <!-- End of Footer -->


                </div>

                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->



        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->


    <!-- Bootstrap core JavaScript-->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>



</body>

</html>