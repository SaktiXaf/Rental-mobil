<?php
include 'koneksi.php';
session_start();

if ($_SESSION['user'] && $_SESSION['nik']) {
    $user = $_SESSION['user'];
    $nik = $_SESSION['nik'];

    $sql = "SELECT * FROM user WHERE user = '$user' AND nik = '$nik'";
    $result = mysqli_query($koneksi, $sql);


     // Mengambil data mobil dari tbl_mobil
     $sql_mobil = "SELECT * FROM tbl_mobil WHERE status = 'tersedia' and deleted_at is null";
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

    <title>Dasbor Member</title>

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

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Rental Mobil </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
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
                        <a class="collapse-item" href="tabel_transaksi.php">Tabel Transaksi</a>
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
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search"
                        method="GET" action="">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" name="cari"
                                placeholder="Cari Tipe" aria-label="Search" aria-describedby="basic-addon2"
                                value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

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
                                <span class="mr-2 d-none d-lg-inline text-gray-900 large">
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
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>

                    </div>

                    <!-- Content Row -->


                    <!-- Content Row -->

                    <div class="row">

                        <!-- Area Chart -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <!-- Card Header - Dropdown -->
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Dashboard</h6>
                                    <h2 class="sticky-header text-dark mt-2">Halo, Selamat Datang
                                        <?php echo htmlspecialchars($user) ?></h2>
                                </div>
                                <!-- Card Body -->

                                <?php
                                    include 'koneksi.php';

                                    // Tentukan berapa banyak data yang ingin ditampilkan per halaman
                                    $perPage = 3;

                                    // Dapatkan nomor halaman saat ini dari parameter URL, default adalah 1
                                    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

                                    // Tentukan dari data ke berapa yang akan diambil berdasarkan halaman saat ini
                                    $start = ($page > 1) ? ($page * $perPage) - $perPage : 0;

                                    // Query untuk mengambil data mobil dengan limitasi pagination
                                    $sql = "SELECT * FROM tbl_mobil WHERE status in ('tersedia' , 'tidak') and deleted_at is null LIMIT $start, $perPage";
                                    $result_mobil = mysqli_query($koneksi, $sql);

                                   // Query untuk mengambil transaksi terakhir pengguna jika ada
$sql_transaksi = "SELECT * FROM tbl_transaksi WHERE nik = '$nik' AND status IN ('booking','aprove', 'ambil' , 'kembali') ORDER BY id_transaksi DESC LIMIT 1";
$result_transaksi = mysqli_query($koneksi, $sql_transaksi);
$result_transaksi = mysqli_fetch_assoc($result_transaksi);

                                    if(isset($_GET['cari'])) {
                                        $cari = $_GET['cari'];
                                        $sql_mobil = "SELECT * FROM tbl_mobil WHERE status = 'tersedia' AND brand LIKE '%".$cari."%'";
                                        $result_mobil = mysqli_query($koneksi, $sql_mobil);}
                                
                                     if (!$result_mobil) {
                                        die("Query Error: " . mysqli_error($koneksi));
                                    }

                                    // Hitung total mobil untuk menentukan jumlah halaman
                                    $total_mobil = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tbl_mobil");
                                    $total_mobil_row = mysqli_fetch_assoc($total_mobil);
                                    $totalPages = ceil($total_mobil_row['total'] / $perPage);
?>


                                <!-- Modal Bootstrap -->
                                <div class="modal fade" id="mobilModal" tabindex="-1" role="dialog"
                                    aria-labelledby="mobilModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="mobilModalLabel">Detail Mobil</h5>
                                                <button type="button" class="close" data-dismiss="modal"
                                                    aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body text-gray-900 large">
                                                <!-- Konten modal diisi secara dinamis -->
                                                <div class=" text-center">
                                                    <img id="modal-foto" src="" class="img-fluid mb-3"
                                                        alt="Foto Mobil" />
                                                </div>
                                                <p><strong>Brand:</strong> <span id="modal-brand"></span></p>
                                                <p><strong>Tipe:</strong> <span id="modal-type"></span></p>
                                                <p><strong>Nopol:</strong> <span id="modal-nopol"></span></p>
                                                <p><strong>Tahun:</strong> <span id="modal-tahun"></span></p>
                                                <p><strong>Harga:</strong> Rp <span id="modal-harga"></span></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Menampilkan daftar mobil dengan tombol "Lihat" -->
                                <div class="card-body">
                                    <div class="chart">
                                        <div class="row">
                                            <?php while ($row = mysqli_fetch_assoc($result_mobil)) { ?>
                                            <div class="col-md-4">
                                                <div class="card mb-4 shadow-sm">
                                                    <img src="../<?php echo $row['foto']; ?>" class="card-img-top"
                                                        alt="Foto Mobil">
                                                    <div class="card-body ">
                                                        <h5 class="card-title text-gray-900 large"">
                                                            <?php echo $row['brand'] . ' ' . $row['type']; ?></h5>
                                                        <p class=" card-text text-gray-900 large">
                                                            <strong>Nopol:</strong> <?php echo $row['nopol']; ?><br>
                                                            <strong>Tahun:</strong> <?php echo $row['tahun']; ?><br>
                                                            <strong>Harga:</strong> Rp
                                                            <?php echo number_format($row['harga'], 2, ',', '.'),"/hari" ; ?>
                                                            <div class="button-wrap mt-2">
                                                                <!-- Tombol "Lihat" akan memicu modal -->
                                                                <button class="btn btn-primary" onclick="showMobilDetail(
                                    '<?php echo $row['foto']; ?>',
                                    '<?php echo $row['brand']; ?>',
                                    '<?php echo $row['type']; ?>',
                                    '<?php echo $row['nopol']; ?>',
                                    '<?php echo $row['tahun']; ?>',

                                        '<?php echo number_format($row['harga'], 2, ',', '.'); ?>'
                                    )" data-toggle="modal" data-target="#mobilModal">Lihat</button>

                                                                <?php 
                                // Logika Tombol Pinjam
                                if ($row['status'] == 'tersedia') {
                                    // Jika mobil tersedia, tampilkan tombol pinjam
                                    echo "<button class='btn btn-warning' onclick=\"pinjamMobil('{$row['nopol']}')\">Pinjam</button>";
                                } elseif ($result_transaksi && $result_transaksi['nopol'] == $row['nopol']) {
                                    // Jika tidak tersedia dan dipinjam oleh user ini, tetap tampilkan tombol pinjam
                                    echo "<button class='btn btn-success' onclick=\"pinjamMobil('{$row['nopol']}')\">Pinjam</button>";
                                } else {
                                    // Jika tidak tersedia dan bukan milik user ini, tampilkan tidak tersedia
                                    echo "<button class='btn btn-danger disabled'>Tidak Tersedia</button>";
                                }
                                ?>

                                                            </div>
                                                            </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php } ?>
                                        </div>

                                        <!-- Pagination -->
                                        <nav aria-label="Page navigation">
                                            <ul class="pagination justify-content-center">
                                                <!-- Tombol "Sebelumnya" -->
                                                <li class="page-item <?php if ($page <= 1) { echo 'disabled'; } ?>">
                                                    <a class="page-link"
                                                        href="<?php if ($page > 1) { echo "?page=" . ($page - 1); } ?>"><span>
                                                            < </span></a>
                                                </li>

                                                <!-- Link ke setiap halaman -->
                                                <?php for ($i = 1; $i <= $totalPages; $i++) { ?>
                                                <li class="page-item <?php if ($page == $i) { echo 'active'; } ?>">
                                                    <a class="page-link"
                                                        href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                                </li>
                                                <?php } ?>

                                                <!-- Tombol "Selanjutnya" -->
                                                <li
                                                    class="page-item <?php if ($page >= $totalPages) { echo 'disabled'; } ?>">
                                                    <a class="page-link"
                                                        href="<?php if ($page < $totalPages) { echo "?page=" . ($page + 1); } ?>"><span>
                                                            > </span></a>
                                                </li>
                                            </ul>
                                        </nav>

                                    </div>
                                </div>

                                <script>
                                // Fungsi untuk menampilkan modal dengan informasi mobil yang sesuai
                                function showMobilDetail(foto, brand, type, nopol, tahun, harga) {
                                    document.getElementById('modal-foto').src = '../' + foto;
                                    document.getElementById('modal-brand').textContent = brand;
                                    document.getElementById('modal-type').textContent = type;
                                    document.getElementById('modal-nopol').textContent = nopol;
                                    document.getElementById('modal-tahun').textContent = tahun;
                                    document.getElementById('modal-harga').textContent = harga;
                                }
                                // Fungsi untuk mengarahkan user ke halaman pinjam_mobil.php dengan nopol sebagai parameter
                                function pinjamMobil(nopol) {
                                    window.location.href = 'pinjam_mobil.php?nopol=' + nopol;
                                }
                                </script>
                            </div>
                        </div>
                    </div>


                    <!-- Pie Chart -->

                </div>


                <!-- Footer -->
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

                <!-- End of Footer -->

            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- End of Main Content -->



    </div>
    <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top" style="display: none;">
        <i class="fas fa-angle-up"></i>
    </a>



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