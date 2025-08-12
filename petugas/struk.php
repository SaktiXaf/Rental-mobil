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

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Dashboard</title>

    <!-- Custom fonts for this template-->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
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
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../index.php">
                <div class="sidebar-brand-icon rotate-n-15">
                    <i class="fas fa-laugh-wink"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Rental Mobil </div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="dasbor.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dasbor</span></a>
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
                        <a class="collapse-item" href="Persetujuan.php">Daftar Persetujuan</a>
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

                    <!-- Topbar Search -->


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
                <div class="container-fluid d-flex justify-content-center align-content-center ">

                    <?php 
include 'koneksi.php';
if (isset($_GET['id_transaksi'])) {
    $id_transaksi = $_GET['id_transaksi'];
    
    // Query untuk mengambil data transaksi
    $sql_transaksi = "SELECT * FROM tbl_transaksi WHERE id_transaksi = '$id_transaksi'";
    $data_transaksi = mysqli_query($koneksi, $sql_transaksi);
    $data = mysqli_fetch_array($data_transaksi);
    $downpayment = $data['downpayment'];
    // Query untuk mengambil data member
    $sql_member = "SELECT * FROM tbl_member WHERE nik = '{$data['nik']}'";
    $data_member = mysqli_query($koneksi, $sql_member);
    $data_member = mysqli_fetch_array($data_member);

    // Query untuk mengambil data mobil
    $sql_mobil = "SELECT * FROM tbl_mobil WHERE nopol = '{$data['nopol']}'";
    $data_mobil = mysqli_query($koneksi, $sql_mobil);
    $data_mobil = mysqli_fetch_array($data_mobil);

    // Ambil tanggal kembali yang seharusnya
    $tgl_kembali_asli = $data['tgl_kembali'];

    // Cek apakah sudah ada entry di tbl_kembali
    $sql_cek_kembali = "SELECT * FROM tbl_kembali WHERE id_transaksi = '$id_transaksi'";
    $data_cek_kembali = mysqli_query($koneksi, $sql_cek_kembali);
    $sudah_input = mysqli_num_rows($data_cek_kembali) > 0; // True jika sudah ada
    $data_kembali = mysqli_fetch_array($data_cek_kembali); // Data kembali jika sudah ada
}
?>

                    <div class="row w-100 d-flex justify-content-center">
                        <div class="card o-hidden border-0 shadow-lg my-5 w-50">
                            <div class="col-xl-12 col-lg-12">
                                <div class="card-body p-0">
                                    <div class="col-lg-12">
                                        <div class="p-5">
                                            <div class="text-center">
                                                <h1 class="h4 text-gray-900 mb-4">Input Struk Kembali</h1>
                                            </div>

                                            <form method="POST" action="">
                                                <div class="form-group">
                                                    <span>Id Transaksi:</span>
                                                    <input type="text" name="id_transaksi"
                                                        class="form-control form-control-user"
                                                        value="<?= $id_transaksi; ?>" readonly>
                                                </div>
                                                <div class="form-group">
                                                    <span>Nama Peminjam:</span>
                                                    <input type="text" class="form-control form-control-user"
                                                        value="<?= $data_member['nama']; ?>" disabled>
                                                </div>
                                                <div class="form-group">
                                                    <span>Mobil:</span>
                                                    <input type="text" class="form-control form-control-user"
                                                        value="<?= $data_mobil['brand']; ?>" disabled>
                                                </div>
                                                <div class="form-group">
                                                    <span>Tanggal kembali oleh user:</span>
                                                    <input type="date" class="form-control form-control-user"
                                                        value="<?= $tgl_kembali_asli; ?>" readonly>
                                                </div>
                                                <div class="form-group">
                                                    <span>Tanggal dikembalikan:</span>
                                                    <input type="date" id="tgl_kembali_input" name="tgl_kembali"
                                                        class="form-control form-control-user"
                                                        <?= $sudah_input ? 'value="'.$data_kembali['tgl_kembali'].'" readonly' : 'required onchange="hitungDenda();"' ?>>
                                                </div>
                                                <div class="form-group">
                                                    <span>Denda Keterlambatan:</span>
                                                    <input type="number" id="denda_keterlambatan"
                                                        class="form-control form-control-user"
                                                        value="<?= $sudah_input ? $data_kembali['denda'] : ''; ?>"
                                                        readonly>
                                                </div>
                                                <div class="form-group">
                                                    <span>Kondisi Mobil:</span>
                                                    <input type="text" name="kondisi_mobil"
                                                        class="form-control form-control-user"
                                                        <?= $sudah_input ? 'value="'.$data_kembali['kondisi_mobil'].'" readonly' : 'required'; ?>>
                                                </div>
                                                <div class="form-group">
                                                    <span>Denda Kondisi:</span>
                                                    <input type="number" id="denda_kondisi" name="denda_kondisi"
                                                        class="form-control form-control-user"
                                                        <?= $sudah_input ? 'value="'.$data_kembali['denda'].'" readonly' : 'oninput="hitungTotalDenda();" required'; ?>>
                                                </div>
                                                <div class="form-group">
                                                    <span>Total Denda:</span>
                                                    <input type="number" id="total_denda" name="denda"
                                                        class="form-control form-control-user"
                                                        value="<?= $sudah_input ? $data_kembali['denda'] : ''; ?>"
                                                        readonly>
                                                </div>
                                                <button type="submit" name="submit"
                                                    class="btn btn-primary btn-user btn-block"
                                                    <?= $sudah_input ? 'disabled' : ''; ?>>
                                                    <?= $sudah_input ? 'Anda sudah mengisi form ini' : 'Input'; ?>
                                                </button>
                                            </form>

                                            <script>
                                            const tglKembaliAsli = new Date("<?= $tgl_kembali_asli; ?>");

                                            function hitungDenda() {
                                                const tglKembaliInput = new Date(document.getElementById(
                                                    "tgl_kembali_input").value);
                                                const dendaPerHari = 100000; // Denda keterlambatan per hari

                                                const selisihHari = Math.ceil((tglKembaliInput - tglKembaliAsli) / (
                                                    1000 * 60 * 60 * 24));
                                                const dendaKeterlambatan = selisihHari > 0 ? selisihHari *
                                                    dendaPerHari : 0;
                                                document.getElementById("denda_keterlambatan").value =
                                                    dendaKeterlambatan;

                                                hitungTotalDenda();
                                            }

                                            function hitungTotalDenda() {
                                                const dendaKeterlambatan = parseInt(document.getElementById(
                                                    "denda_keterlambatan").value) || 0;
                                                const dendaKondisi = parseInt(document.getElementById("denda_kondisi")
                                                    .value) || 0;
                                                const totalDenda = dendaKeterlambatan + dendaKondisi;
                                                document.getElementById("total_denda").value = totalDenda;
                                            }
                                            </script>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>











                    <?php 
                        if (isset($_POST['submit'])) {
                            include 'koneksi.php';

                            $id_transaksi = $_POST['id_transaksi'];
                            $tgl_kembali = $_POST['tgl_kembali'];
                            $kondisi_mobil = $_POST['kondisi_mobil'];
                            $denda = $_POST['denda'];
                            $tgl_bayar = date('Y-m-d'); // Tanggal bayar otomatis hari ini
                            $total_bayar = 0; // Total bayar sama dengan total denda
                            $status = 'belum lunas';

                            // Mulai transaksi
                            mysqli_begin_transaction($koneksi);

                            try {
                                // Insert ke tbl_kembali
                                $sql_insert_kembali = "INSERT INTO tbl_kembali (id_transaksi, tgl_kembali, kondisi_mobil, denda)
                                                       VALUES ('$id_transaksi', '$tgl_kembali', '$kondisi_mobil', '$denda')";
                                $result_insert_kembali = mysqli_query($koneksi, $sql_insert_kembali);

                                if (!$result_insert_kembali) {
                                    throw new Exception("Error inserting into tbl_kembali: " . mysqli_error($koneksi));
                                }

                                // Ambil id_kembali yang baru dibuat
                                $id_kembali = mysqli_insert_id($koneksi);

                                // Insert ke tbl_bayar
                                $sql_insert_bayar = "INSERT INTO tbl_bayar (id_kembali, tgl_bayar, total_bayar, status)
                                                     VALUES ('$id_kembali', '$tgl_bayar', '$total_bayar', '$status')";
                                $result_insert_bayar = mysqli_query($koneksi, $sql_insert_bayar);

                                if (!$result_insert_bayar) {
                                    throw new Exception("Error inserting into tbl_bayar: " . mysqli_error($koneksi));
                                }

                                // Commit transaksi
                                mysqli_commit($koneksi);
                                
                                // Redirect ke halaman struk
                                echo "<script> alert('Data Berhasil di Input');window.location.href='struk.php?id_transaksi=$id_transaksi';</script>";

                            } catch (Exception $e) {
                                // Rollback jika terjadi kesalahan
                                mysqli_rollback($koneksi);
                                echo "Gagal menyimpan data: " . $e->getMessage();
                            }
                        }
                        ?>
                </div>
            </div>
            <footer class="sticky-footer d-flex ">
                <div class="container my-auto d-flex justify-content-between">
                    <div class="copyright my-auto">
                        <span>CopyKanan © Aplikasi Rental Mobil (UK)</span>
                    </div>
                    <div class="copyright my-auto">
                        <span>By: ME</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>








    </div> <!-- Footer -->

    <!-- End of Fo
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top" style="display: none;">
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

    <!-- Page level plugins -->
    <script src="vendor/chart.js/Chart.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="js/demo/chart-area-demo.js"></script>
    <script src="js/demo/chart-pie-demo.js"></script>





</body>

</html>