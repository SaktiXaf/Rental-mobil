<?php
include 'koneksi.php';
session_start();

if ($_SESSION['user'] && $_SESSION['nik']) {
    $user = $_SESSION['user'];
    $nik = $_SESSION['nik'];

    $sql = "SELECT * FROM user WHERE user = '$user' AND nik = '$nik'";
    $result = mysqli_query($koneksi, $sql);

    $sql_member = "SELECT * FROM tbl_member WHERE nik = '$nik'";
    $result_member = mysqli_query($koneksi, $sql_member);
    $row_member = mysqli_fetch_assoc($result_member);
    $nama = $row_member['nama'];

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

    <title>PInjam Mobil</title>


    <link rel="stylesheet" href="css/pinjammobil.css">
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

            <!-- Nav Item - Pages Collapse Menu -->


            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUtilities"
                    aria-expanded="true" aria-controls="collapseUtilities">
                    <i class="fas fa-fw fa-table"></i>
                    <span>Tabel:</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Tabel</h6>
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



                    <!-- Content Row -->
                    <!-- Style tambahan jika perlu untuk membatasi lebar gambar -->
                    <style>
                    .img-fluid {
                        max-width: 100%;
                        height: auto;
                    }
                    </style>

                    <!-- Content Row -->

                    <div class="row">
                        <!-- Area Chart -->
                        <div class="col-xl-12 col-lg-12">
                            <div class="card shadow mb-4">
                                <form action="pinjam_mobil.php" method="POST">
                                    <div class="card-header py-3">
                                        <h6 class="m-0 font-weight-bold text-primary">Pinjam Mobil</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <div class="row">
                                                <div class="col-md-6">


                                                    <?php 
    if (isset($_GET['nopol'])) {
        $nopol = $_GET['nopol'];
        // Query untuk mengambil detail mobil
        $query_mobil = mysqli_query($koneksi, "SELECT * FROM tbl_mobil WHERE nopol = '$nopol'");
        $data_mobil = mysqli_fetch_array($query_mobil);
    ?>
                                                    <div class="gambar-mobil card shadow-sm mt-1">
                                                        <!-- Menampilkan gambar mobil dengan ukuran setengah dari row -->
                                                        <img src="../<?php echo $data_mobil['foto']; ?>"
                                                            alt="Foto Mobil" class="img-fluid w-100">
                                                        <input type="hidden" id="harga_mobil"
                                                            value="<?= $data_mobil['harga']; ?>">
                                                        <!-- Hidden input untuk harga mobil -->
                                                    </div>
                                                    <div class="deskripsi-mobil card shadow-sm mt-3">
                                                        <div class="card-body">
                                                            <h1 class="card-title"><?= $data_mobil['brand']; ?></h1>
                                                            <p class="card-text">
                                                                <strong>Harga:
                                                                    <?= number_format($data_mobil['harga'], 0, ',', '.'); ?>/hari</strong>
                                                            </p>
                                                            <p class="card-text">
                                                                <strong>Tipe: <?= $data_mobil['type']; ?></strong>
                                                            </p>
                                                            <p class="card-text">
                                                                <strong>Tahun: <?= $data_mobil['tahun']; ?></strong>
                                                            </p>
                                                        </div>
                                                    </div>
                                                    <?php } ?>
                                                </div>










                                                <?php
// Query untuk memeriksa status transaksi
$sql_transaksi = "SELECT * FROM tbl_transaksi WHERE nopol = '$nopol' AND nik = '$nik' ORDER BY id_transaksi DESC LIMIT 1";
$query_transaksi = mysqli_query($koneksi, $sql_transaksi);
$data_transaksi = mysqli_fetch_array($query_transaksi);

// Cek apakah ada entry di tbl_bayar yang statusnya 'belum lunas'
if ($data_transaksi) {
    $id_transaksi = $data_transaksi['id_transaksi'];
    $sql_bayar = "SELECT * FROM tbl_bayar WHERE id_kembali IN (SELECT id_kembali FROM tbl_kembali WHERE id_transaksi = '$id_transaksi') AND status = 'belum lunas'";
    $query_bayar = mysqli_query($koneksi, $sql_bayar);
}

// Cek apakah ada entry di tbl_transaksi

            if ($data_transaksi && $data_transaksi['status'] !== 'selesai') {   
    
    // Cek apakah status transaksi tidak kosong
    
?>
                                                <!-- ini adalah form yang akan ditampilkan jika tidak ada entry transaksi sama sekali atau jika ada transaksi tetapi statusnya kosong yang berarti sudah selesai -->
                                                <div class="col-md-6">
                                                    <!-- Form dengan data dari tabel transaksi -->
                                                    <div class="form-group">
                                                        <label>Nopol</label>
                                                        <input type="text" name="nopol" class="form-control"
                                                            value="<?= $nopol ?>" readonly>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Nama anggota</label>
                                                        <input type="text" name="nik" class="form-control" readonly
                                                            value="<?= $nama; ?>">
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Tgl Pinjam</label>
                                                        <input type="date" name="tgl_booking" class="form-control"
                                                            id="tgl_booking" required onchange="hitungTotal()"
                                                            value="<?= isset($data_transaksi['tgl_booking']) ? $data_transaksi['tgl_booking'] : ''; ?>"
                                                            <?= isset($data_transaksi) ? 'disabled' : ''; ?>>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Tgl Kembali</label>
                                                        <input type="date" name="tgl_kembali" class="form-control"
                                                            id="tgl_kembali" required onchange="hitungTotal()"
                                                            value="<?= isset($data_transaksi['tgl_kembali']) ? $data_transaksi['tgl_kembali'] : ''; ?>"
                                                            <?= isset($data_transaksi) ? 'disabled' : ''; ?>>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Supir</label>
                                                        <select name="supir" class="form-control" id="supir"
                                                            onchange="hitungTotal()"
                                                            <?= isset($data_transaksi) ? 'disabled' : ''; ?>>
                                                            <option value="0"
                                                                <?= (isset($data_transaksi) && $data_transaksi['supir'] == 0) ? 'selected' : ''; ?>>
                                                                Tanpa Supir</option>
                                                            <option value="1"
                                                                <?= (isset($data_transaksi) && $data_transaksi['supir'] == 1) ? 'selected' : ''; ?>>
                                                                Dengan Supir</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Downpayment</label>
                                                        <input type="number" name="downpayment" class="form-control"
                                                            id="downpayment" required onchange="hitungTotal()"
                                                            value="<?= isset($data_transaksi['downpayment']) ? $data_transaksi['downpayment'] : ''; ?>"
                                                            <?= isset($data_transaksi) ? 'disabled' : ''; ?>>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Total</label>
                                                        <input type="number" name="total" class="form-control"
                                                            id="total" readonly
                                                            value="<?= isset($data_transaksi['total']) ? $data_transaksi['total'] : ''; ?>"
                                                            <?= isset($data_transaksi) ? 'disabled' : ''; ?>>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Kekurangan</label>
                                                        <input type="number" name="kekurangan" class="form-control"
                                                            id="kekurangan" readonly
                                                            value="<?= isset($data_transaksi['kekurangan']) ? $data_transaksi['kekurangan'] : ''; ?>"
                                                            <?= isset($data_transaksi) ? 'disabled' : ''; ?>>
                                                    </div>

                                                    <?php 
    
// Query untuk memeriksa status transaksi
$sql_transaksi = "SELECT * FROM tbl_transaksi WHERE nopol = '$nopol' AND nik = '$nik' ORDER BY id_transaksi DESC LIMIT 1";
$query_transaksi = mysqli_query($koneksi, $sql_transaksi);
$data_transaksi = mysqli_fetch_array($query_transaksi);

  // Cek apakah ada entry di tbl_bayar yang statusnya 'belum lunas'
  $id_transaksi = $data_transaksi['id_transaksi'];
  $sql_bayar = "SELECT * FROM tbl_bayar WHERE id_kembali IN (SELECT id_kembali FROM tbl_kembali WHERE id_transaksi = '$id_transaksi') AND status = 'belum lunas'";
  $query_bayar = mysqli_query($koneksi, $sql_bayar);
  

// Cek apakah ada entry di tbl_transaksi
if ($data_transaksi) {
    // Cek status transaksi dan tampilkan tombol yang sesuai
    if ($data_transaksi['status'] == 'booking') {
        echo '<div class="form-group">
                <a href="persetujuan.php?action=aprove&id_transaksi=' . $data_transaksi['id_transaksi'] . '" class="btn btn-success disabled">Tunggu petugas menyetujui</a>
              </div>';
    } elseif ($data_transaksi['status'] == 'aprove') {
        echo '<div class="form-group">
                <a href="persetujuan.php?action=ambil&id_transaksi=' . $data_transaksi['id_transaksi'] . '" class="btn btn-primary disabled">Silahkan ambil mobil pinjaman anda</a>
              </div>';
    } elseif ($data_transaksi['status'] == 'ambil') {
        echo '<div class="form-group">
                <a href="persetujuan.php?action=kembali&id_transaksi=' . $data_transaksi['id_transaksi'] . '" class="btn btn-primary disabled">Kembalikan mobil tepat waktu</a>
              </div>';
    } elseif ($data_transaksi['status'] == 'kembali' && $query_bayar->num_rows == 0) {
        echo '<div class="form-group">
                <a href="persetujuan.php?action=struk&id_transaksi=' . $data_transaksi['id_transaksi'] . '" class="btn btn-primary disabled">Tunggu petugas membuatkan anda setruk</a>
              </div>';
    }

  
    if (mysqli_num_rows($query_bayar) > 0) {
        $data_bayar = mysqli_fetch_array($query_bayar);
        $id_bayar = $data_bayar['id_bayar']; // Ambil id_bayar dari data_bayar
        // Tampilkan tombol bayar
        echo '<div class="form-group">
        <div class="mb-3 btn btn-success disabled">Silahkan Bayar semua tagihan anda:</div> <br>
                <a href="bayar.php?id_bayar=' . $id_bayar . '" class="btn btn-warning">Bayar</a>
              </div>';
              echo $data_bayar['status'];
    }
} else {
    // Jika tidak ada transaksi, tampilkan tombol pinjam
    echo '<div class="form-group">
            <input type="submit" name="pinjam" class="btn btn-primary" value="Pinjam">
          </div>';
}

}    elseif(mysqli_num_rows($query_transaksi) == 0)     {?>
                                                    <div class="col-md-6">
                                                        <!-- Form dengan data dari tabel transaksi -->
                                                        <div class="form-group">
                                                            <label>Nopol</label>
                                                            <input type="text" name="nopol" class="form-control"
                                                                value="<?= $nopol ?>" readonly>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Nama anggota</label>
                                                            <input type="text" name="nik" class="form-control" readonly
                                                                value="<?= $nama; ?>">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Tgl Pinjam</label>
                                                            <input type="date" name="tgl_booking" class="form-control"
                                                                id="tgl_booking" required onchange="hitungTotal()"
                                                                value="">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Tgl Kembali</label>
                                                            <input type="date" name="tgl_kembali" class="form-control"
                                                                id="tgl_kembali" required onchange="hitungTotal()"
                                                                value="">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Supir</label>
                                                            <select name="supir" class="form-control" id="supir"
                                                                onchange="hitungTotal()">
                                                                <option value="0">
                                                                    Tanpa Supir</option>
                                                                <option value="1">
                                                                    Dengan Supir</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Downpayment</label>
                                                            <input type="number" name="downpayment" class="form-control"
                                                                id="downpayment" required onchange="hitungTotal()"
                                                                value="">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Total</label>
                                                            <input type="number" name="total" class="form-control"
                                                                id="total" readonly value="">
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Kekurangan</label>
                                                            <input type="number" name="kekurangan" class="form-control"
                                                                id="kekurangan" readonly value="">
                                                        </div>
                                                        <div class="form-group">
                                                            <input type="submit" name="pinjam" class="btn btn-primary"
                                                                value="Pinjam">
                                                        </div>


                                                        <?php }
            
 else{ ?>
                                                        <div class="col-md-6">
                                                            <!-- Form dengan data dari tabel transaksi -->
                                                            <div class="form-group">
                                                                <label>Nopol</label>
                                                                <input type="text" name="nopol" class="form-control"
                                                                    value="<?= $nopol ?>" readonly>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Nama anggota</label>
                                                                <input type="text" name="nik" class="form-control"
                                                                    readonly value="<?= $nama; ?>">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Tgl Pinjam</label>
                                                                <input type="date" name="tgl_booking"
                                                                    class="form-control" id="tgl_booking" required
                                                                    onchange="hitungTotal()" value="">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Tgl Kembali</label>
                                                                <input type="date" name="tgl_kembali"
                                                                    class="form-control" id="tgl_kembali" required
                                                                    onchange="hitungTotal()" value="">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Supir</label>
                                                                <select name="supir" class="form-control" id="supir"
                                                                    onchange="hitungTotal()">
                                                                    <option value="0">
                                                                        Tanpa Supir</option>
                                                                    <option value="1">
                                                                        Dengan Supir</option>
                                                                </select>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Downpayment</label>
                                                                <input type="number" name="downpayment"
                                                                    class="form-control" id="downpayment" required
                                                                    onchange="hitungTotal()" value="">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Total</label>
                                                                <input type="number" name="total" class="form-control"
                                                                    id="total" readonly value="">
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Kekurangan</label>
                                                                <input type="number" name="kekurangan"
                                                                    class="form-control" id="kekurangan" readonly
                                                                    value="">
                                                            </div>
                                                            <div class="form-group">
                                                                <input type="submit" name="pinjam"
                                                                    class="btn btn-primary" value="Pinjam">
                                                            </div>

                                                            <?php }
    ?>
                                                        </div>




                                                        <script>
                                                        function hitungTotal() {
                                                            const hargaMobil = parseFloat(document.getElementById(
                                                                    'harga_mobil')
                                                                .value);
                                                            const tglPinjam = new Date(document.getElementById(
                                                                    'tgl_booking')
                                                                .value);
                                                            const tglKembali = new Date(document.getElementById(
                                                                    'tgl_kembali')
                                                                .value);
                                                            const supir = document.getElementById('supir').value;
                                                            const downpayment = parseFloat(document.getElementById(
                                                                    'downpayment')
                                                                .value) || 0;

                                                            // Menghitung selisih hari peminjaman
                                                            const selisihHari = (tglKembali - tglPinjam) / (1000 * 60 *
                                                                60 *
                                                                24);

                                                            // Jika tanggal kembali lebih kecil dari tanggal pinjam, set selisih hari ke 0
                                                            const totalHari = selisihHari > 0 ? selisihHari : 0;

                                                            // Menghitung total biaya peminjaman
                                                            let total = hargaMobil * totalHari;

                                                            // Menambahkan biaya supir jika dipilih
                                                            if (supir == "1") {
                                                                total += 100000 * totalHari; // Tambahkan 100k per hari
                                                            }

                                                            // Update nilai total dan kekurangan
                                                            document.getElementById('total').value = total.toFixed(2);
                                                            document.getElementById('kekurangan').value = (total -
                                                                    downpayment)
                                                                .toFixed(
                                                                    2);
                                                        }
                                                        </script>

                                                    </div>
                                                </div>
                                </form>

                                <?php
        if (isset($_POST['pinjam'])) {
            // Ambil data dari form
            $nopol = $_POST['nopol'];
            $tgl_booking = $_POST['tgl_booking'];
            $tgl_kembali = $_POST['tgl_kembali'];
            $supir = $_POST['supir'];
            $total = $_POST['total'];
            $downpayment = $_POST['downpayment'];
            $kekurangan = $_POST['kekurangan'];
            
            // Query untuk memasukkan data ke tabel tbl_transaksi
            $query_insert = "INSERT INTO tbl_transaksi (nik, nopol, tgl_booking, tgl_ambil, tgl_kembali, supir, total, downpayment, kekurangan, status) 
                            VALUES ('$nik', '$nopol', '$tgl_booking', NOW(), '$tgl_kembali', '$supir', '$total', '$downpayment', '$kekurangan', 'booking')";

            // Eksekusi query
            if (mysqli_query($koneksi, $query_insert)) {
                echo "<script>alert('mobil telah dipinjam, tunggu untuk konfirmasi');window.location.href='pinjam_mobil.php?nopol=$nopol';</script>";
                // Redirect atau aksi lain setelah berhasil insert
            } else {
                echo "Error: " . mysqli_error($koneksi);
            }
        }
        ?>















                            </div>
                        </div>
                    </div>



                    <!-- Footer -->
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

                    <!-- End of Footer -->

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->



        </div>
        <!-- End of Content Wrapper -->

    </div>
    <! <!-- Bootstrap core JavaScript-->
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