<?php
session_start();

if ($_SESSION['lvl'] == "petugas") {	

// ############## INI ADALAH HALAMAN YANG DITAMPILKAN JIKA LOGIN BERHASIL ##########################
$lvl = $_SESSION['lvl'];
$user = $_SESSION['user'];



?>

<?php
}
else {
	// ############## INI ADALAH HALAMAN JIKA GAGAL DAN DIARAHKAN KE HALAMAN LOGIN ####################
	echo "<script> alert('HALAMAN INI HANYA UNTUK PETUGAS');window.location.href='../login.php';</script>";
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

    <title>Persetujuan Admin</title>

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
                    <span>dasbor</span></a>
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
                    <span>Fitur</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Permintaan:</h6>
                        <a class="collapse-item active" href="Persetujuan.php">Daftar Persetujuan</a>
                        <a class="collapse-item " href="laporan.php">Laporan</a>
                        <a class="collapse-item" href="../tb_mobil.php">Mobil</a>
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


                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">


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

                    <!-- Outer Row -->
                    <div class="row justify-content-center">

                        <div class="col-xl-12 col-lg-12 col-md-9 w-auto">

                            <div class="card o-hidden border-0 shadow-lg my-5">
                                <div class="card-body p-0">
                                    <!-- Nested Row within Card Body -->
                                    <div class="row">
                                        <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                                        <div class="col-lg-12">
                                            <div class="p-5 ">
                                                <div class="text-center">
                                                    <h1 class="h4 text-gray-900 mb-4">Daftar Persetujuan</h1>
                                                </div>
                                                <!-- Tombol Tambah -->
                                                <div class="table-responsive">
                                                    <?php
include '../koneksi.php';

// Tentukan jumlah transaksi per halaman
$limit = 3;

// Ambil halaman saat ini dari URL, jika tidak ada maka set default halaman 1
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// Hitung offset untuk query
$offset = ($page - 1) * $limit;

// Query untuk menghitung total jumlah transaksi dengan status 'booking' atau 'aprove'
$total_transaksi_query = "SELECT COUNT(*) as total FROM tbl_transaksi WHERE status IN ('booking', 'aprove')";
$total_transaksi_result = mysqli_query($koneksi, $total_transaksi_query);
$total_transaksi_row = mysqli_fetch_assoc($total_transaksi_result);
$total_transaksi = $total_transaksi_row['total'];

// Hitung total halaman
$total_pages = ceil($total_transaksi / $limit);

// Query untuk mengambil data transaksi dengan status tertentu menggunakan LEFT JOIN
$data = mysqli_query($koneksi, "
    SELECT tbl_transaksi.*, tbl_member.nama 
    FROM tbl_transaksi 
    LEFT JOIN tbl_member ON tbl_transaksi.nik = tbl_member.nik 
    WHERE tbl_transaksi.status IN ('booking', 'aprove', 'ambil', 'kembali') 
    LIMIT $limit OFFSET $offset
");?>

                                                    <div class="container mt-4">
                                                        <table
                                                            class="table table-bordered table-responsive-xl table-hover"
                                                            id="dataTable" width="100%" cellspacing="0">
                                                            <thead class="thead-dark">
                                                                <tr>
                                                                    <th>NO</th>
                                                                    <th>Nik</th>
                                                                    <th>Nama</th>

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
            ?>
                                                                <tr>
                                                                    <td><?php echo $no++; ?></td>
                                                                    <td><?php echo $d['nik']; ?></td>
                                                                    <td><?php echo $d['nama']; ?></td>
                                                                    <td><?php echo $d['nopol']; ?></td>
                                                                    <td><?php echo $d['tgl_booking']; ?></td>
                                                                    <td><?php echo $d['tgl_ambil']; ?></td>
                                                                    <td><?php echo $d['tgl_kembali']; ?></td>
                                                                    <td><?php 
                                                                    if ($d['supir'] == '1') {
                                                                        $supir = 'Ya';	
                                                                        echo $supir;
                                                                    } else {
                                                                        $supir = 'Tidak';
                                                                        echo $supir;
                                                                    }
                                                                    ?></td>
                                                                    <td><?php echo $d['total']; ?></td>
                                                                    <td><?php echo $d['downpayment']; ?></td>
                                                                    <td><?php echo $d['kekurangan']; ?></td>
                                                                    <td><?php echo $d['status']; ?></td>
                                                                    <td class="text-center">
                                                                        <?php if ($d['status'] == 'booking'): ?>
                                                                        <a href="persetujuan.php?action=aprove&id_transaksi=<?php echo $d['id_transaksi']; ?>"
                                                                            class="btn btn-success">Aprove</a>
                                                                        <?php elseif ($d['status'] == 'aprove'): ?>
                                                                        <a href="persetujuan.php?action=ambil&id_transaksi=<?php echo $d['id_transaksi']; ?>"
                                                                            class="btn btn-primary">Diambil</a>
                                                                        <?php elseif ($d['status'] == 'ambil'): ?>
                                                                        <a href="persetujuan.php?action=kembali&id_transaksi=<?php echo $d['id_transaksi']; ?>"
                                                                            class="btn btn-primary">Kembali</a>
                                                                        <?php elseif ($d['status'] == 'kembali'): ?>
                                                                        <a href="persetujuan.php?action=struk&id_transaksi=<?php echo $d['id_transaksi']; ?>"
                                                                            class="btn btn-primary">Buat struk</a>
                                                                        <?php endif; ?>
                                                                    </td>
                                                                </tr>
                                                                <?php } ?>
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <?php
// Logic untuk mengubah status menjadi 'aprove'
if (isset($_GET['id_transaksi']) && $_GET['action'] == 'aprove') {
    $id_transaksi = $_GET['id_transaksi'];

    // Ambil nopol dari tbl_transaksi
    $sql_get_nopol = "SELECT nopol FROM tbl_transaksi WHERE id_transaksi = '$id_transaksi'";
    $result_nopol = mysqli_query($koneksi, $sql_get_nopol);
    
    if ($result_nopol) {
        $row = mysqli_fetch_assoc($result_nopol);
        $nopol = $row['nopol']; // Ambil nopol dari hasil query
        
        // Update status tbl_transaksi
        $sql = "UPDATE tbl_transaksi SET status = 'aprove' WHERE id_transaksi = '$id_transaksi'";
        $query = mysqli_query($koneksi, $sql);

        if ($query) {
            // Update status tbl_mobil
            $sql_mobil = "UPDATE tbl_mobil SET status = 'tidak' WHERE nopol = '$nopol'";
            $query_mobil = mysqli_query($koneksi, $sql_mobil);

            if ($query_mobil) {
                echo "<script>alert('Transaksi berhasil di-aprove.'); window.location.href='persetujuan.php';</script>";
            } else {
                echo "<script>alert('Gagal meng-update status mobil: " . mysqli_error($koneksi) . "');</script>";
            }
        } else {
            echo "<script>alert('Gagal meng-aprove transaksi: " . mysqli_error($koneksi) . "');</script>";
        }
    } else {
        echo "<script>alert('Gagal mendapatkan nopol mobil: " . mysqli_error($koneksi) . "');</script>";
    }
}


// Logic untuk mengubah status menjadi 'ambil'
if (isset($_GET['id_transaksi']) && $_GET['action'] == 'ambil') {
    $id_transaksi = $_GET['id_transaksi'];
    $sql = "UPDATE tbl_transaksi SET status = 'ambil' WHERE id_transaksi = '$id_transaksi'";
    $query = mysqli_query($koneksi, $sql);
    if ($query) {
        echo "<script>alert('Transaksi berhasil diambil.'); window.location.href='persetujuan.php';</script>";
    } else {
        echo "<script>alert('Gagal mengambil transaksi.');</script>";
    }
}

// Logic untuk mengubah status menjadi 'kembali'
if (isset($_GET['id_transaksi']) && $_GET['action'] == 'kembali') {
    $id_transaksi = $_GET['id_transaksi'];
    $sql = "UPDATE tbl_transaksi SET status = 'kembali' WHERE id_transaksi = '$id_transaksi'";
    $query = mysqli_query($koneksi, $sql);
    if ($query) {
        echo "<script>alert('Transaksi berhasil di-kembali. mobil telah dikembalikan'); window.location.href='persetujuan.php';</script>";
    } else {
        echo "<script>alert('Gagal mengambil transaksi.');</script>";
    }
}

// Logic untuk mengubah status menjadi 'kembali'
if (isset($_GET['id_transaksi']) && $_GET['action'] == 'struk') {
    $id_transaksi = $_GET['id_transaksi'];
    echo "<script>window.location.href='struk.php?id_transaksi=$id_transaksi';</script>";
}

?>




                                                    <!-- Navigasi Pagination -->
                                                    <nav>
                                                        <ul class="pagination justify-content-center mt-4">
                                                            <?php if ($page > 1): ?>
                                                            <li class="page-item">
                                                                <a class="page-link"
                                                                    href="?page=<?php echo $page - 1; ?>"
                                                                    aria-label="Previous">
                                                                    <span aria-hidden="true">&laquo;</span>
                                                                </a>
                                                            </li>
                                                            <?php endif; ?>

                                                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                                            <li
                                                                class="page-item <?php if ($i == $page) echo 'active'; ?>">
                                                                <a class="page-link"
                                                                    href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                                            </li>
                                                            <?php endfor; ?>

                                                            <?php if ($page < $total_pages): ?>
                                                            <li class="page-item">
                                                                <a class="page-link"
                                                                    href="?page=<?php echo $page + 1; ?>"
                                                                    aria-label="Next">
                                                                    <span aria-hidden="true">&raquo;</span>
                                                                </a>
                                                            </li>
                                                            <?php endif; ?>
                                                        </ul>
                                                    </nav>
                                                </div>

                                                </ul>
                                                </nav>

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