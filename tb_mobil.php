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
	echo "<script> alert('HALAMAN INI HANYA UNTUK petugas');window.location.href='login.php';</script>";
}

?>
<?php
                                                            if (isset($_POST['submit'])) {
                                                                include 'koneksi.php';

                                                                // Mengambil nilai dari form
                                                                $nopol = $_POST['nopol'];
                                                                $brand = $_POST['brand'];
                                                                $type = $_POST['type'];
                                                                $tahun = $_POST['tahun'];
                                                                $harga = $_POST['harga'];

                                                                // Mengambil informasi gambar
                                                                $foto = $_FILES['foto']['name'];
                                                                $target_dir_gambar = "img/";
                                                                $target_file_gambar = $target_dir_gambar . basename($foto);

                                                                // Pindahkan gambar yang di-upload ke folder target
                                                                if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file_gambar)) {
                                                                    // Simpan data ke database
                                                                    $sql = "INSERT INTO tbl_mobil VALUES ('$nopol', '$brand', '$type', '$tahun', '$harga', '$target_file_gambar', 'tersedia', null )";
                                                                    $query = mysqli_query($koneksi, $sql);

                                                                    if ($query) {
                                                                        echo "<script>alert('Data Mobil berhasil diinput'); window.location.href='tb_mobil.php';</script>";
                                                                    } else {
                                                                        echo "<script>alert('Gagal menginput data Mobil');</script>";
                                                                    }
                                                                }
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

    <title>Perpustakaan</title>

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
                <a class="nav-link" href="petugas/dasbor.php">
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
                        <a class="collapse-item" href="petugas/Persetujuan.php">Daftar Persetujuan</a>
                        <a class="collapse-item" href="petugas/laporan.php">Laporan</a>
                        <a class="collapse-item active" href="tb_mobil.php">Mobil</a>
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
                        <li class="nav-item dropdown no-arrow mx-1">

                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Alerts Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-primary">
                                            <i class="fas fa-file-alt text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 12, 2019</div>
                                        <span class="font-weight-bold">A new monthly report is ready to download!</span>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-donate text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 7, 2019</div>
                                        $290.29 has been deposited into your account!
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">December 2, 2019</div>
                                        Spending Alert: We've noticed unusually high spending for your account.
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
                            </div>
                        </li>

                        <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">

                            <!-- Dropdown - Messages -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                    Message Center
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_1.svg" alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div class="font-weight-bold">
                                        <div class="text-truncate">Hi there! I am wondering if you can help me with a
                                            problem I've been having.</div>
                                        <div class="small text-gray-500">Emily Fowler · 58m</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_2.svg" alt="...">
                                        <div class="status-indicator"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">I have the photos that you ordered last month, how
                                            would you like them sent to you?</div>
                                        <div class="small text-gray-500">Jae Chun · 1d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="img/undraw_profile_3.svg" alt="...">
                                        <div class="status-indicator bg-warning"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Last month's report looks great, I am very happy with
                                            the progress so far, keep up the good work!</div>
                                        <div class="small text-gray-500">Morgan Alvarez · 2d</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="dropdown-list-image mr-3">
                                        <img class="rounded-circle" src="https://source.unsplash.com/Mv9hjnEUHR4/60x60"
                                            alt="...">
                                        <div class="status-indicator bg-success"></div>
                                    </div>
                                    <div>
                                        <div class="text-truncate">Am I a good boy? The reason I ask is because someone
                                            told me that people say this to all dogs, even if they aren't good...</div>
                                        <div class="small text-gray-500">Chicken the Dog · 2w</div>
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="#">Read More Messages</a>
                            </div>
                        </li>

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

                                <a class="dropdown-item" href="logout.php">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container w-100 h-100">

                    <!-- Outer Row -->
                    <div class="row justify-content-center">

                        <div class="col-xl-10 col-lg-12 col-md-9">

                            <div class="card o-hidden border-0 shadow-lg my-5">
                                <div class="card-body p-0">
                                    <!-- Nested Row within Card Body -->
                                    <div class="row">
                                        <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
                                        <div class="col-lg-12">
                                            <div class="p-5">
                                                <div class="text-center">
                                                    <h1 class="h4 text-gray-900 mb-4">Daftar Mobil</h1>
                                                </div>
                                                <!-- Tombol Tambah -->
                                                <a href="#" class="btn btn-primary mb-2 ml-2" data-toggle="modal"
                                                    data-target="#tambahMobilModal">Tambah</a>

                                                <div class="table-responsive">
                                                    <?php
                                                        include 'koneksi.php';

                                                        // Tentukan jumlah buku per halaman
                                                        $limit = 3;

                                                        // Ambil halaman saat ini dari URL, jika tidak ada maka set default halaman 1
                                                        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;

                                                        // Hitung offset untuk query
                                                        $offset = ($page - 1) * $limit;

                                                        // Query untuk menghitung total jumlah buku
                                                        $total_mobil_query = "SELECT COUNT(*) as total FROM tbl_mobil";
                                                        $total_mobil_result = mysqli_query($koneksi, $total_mobil_query);
                                                        $total_mobil_row = mysqli_fetch_assoc($total_mobil_result);
                                                        $total_mobil = $total_mobil_row['total'];

                                                        // Hitung total halaman
                                                        $total_pages = ceil($total_mobil / $limit);

                                                        // Query untuk mengambil data buku dengan LIMIT dan OFFSET
                                                        $data = mysqli_query($koneksi, "SELECT * FROM tbl_mobil LIMIT $limit OFFSET $offset");
                                                        ?>

                                                    <div class="container mt-4">
                                                        <table class="table table-bordered  table-striped"
                                                            id="dataTable" width="100%" cellspacing="0">
                                                            <thead class="thead-dark">
                                                                <tr>
                                                                    <th>NO</th>
                                                                    <th>Nopol</th>
                                                                    <th>Brand</th>
                                                                    <th>Type</th>
                                                                    <th>Tahun</th>
                                                                    <th>Harga</th>
                                                                    <th>Foto</th>
                                                                    <th>Status</th>
                                                                    <th>Aksi</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                    $no = $offset + 1; // Mengatur nomor urut sesuai offset
                                                                    while($d = mysqli_fetch_array($data)) {
                                                                    ?>
                                                                <tr>
                                                                    <td><?php echo $no++; ?></td>
                                                                    <td><?php echo $d['nopol']; ?></td>
                                                                    <td><?php echo $d['brand']; ?></td>
                                                                    <td><?php echo $d['type']; ?></td>
                                                                    <td><?php echo $d['tahun']; ?></td>
                                                                    <td> Rp.<?php echo $d['harga']; ?></td>
                                                                    <td>
                                                                        <?php if (!empty($d['foto'])) { ?>
                                                                        <img src="<?php echo $d['foto']; ?>"
                                                                            alt="Cover Buku"
                                                                            style="width: 100px; height: auto;">
                                                                        <?php } else { ?>
                                                                        <img src="default.jpg"
                                                                            alt="Cover Tidak Tersedia"
                                                                            style="width: 100px; height: auto;">
                                                                        <?php } ?>
                                                                    </td>
                                                                    <td><?php echo $d['status']; ?></td>
                                                                    <td class="d-flex flex-column justify-content-center align-items-center"
                                                                        style="width: auto;">
                                                                        <a href="editmobil.php?nopol=<?php echo $d['nopol']; ?>"
                                                                            class="btn btn-primary mb-2"
                                                                            style="min-width: 80px;">EDIT</a>
                                                                        <?php if ($d['deleted_at'] == null) { ?>
                                                                        <a href="tb_mobil.php?nopol=<?php echo $d['nopol']; ?>"
                                                                            class="btn btn-danger"
                                                                            style="min-width: 80px;">HAPUS</a>
                                                                        <?php }
                                                                            else { ?>
                                                                        <a href="tb_mobil.php?kembalikan=<?php echo $d['nopol']; ?>"
                                                                            class="btn btn-warning"
                                                                            style="min-width: 80px;">KEMBALI</a>
                                                                        <?php } ?>
                                                                    </td>

                                                                </tr>
                                                                <?php } ?>
                                                            </tbody>
                                                        </table>
                                                        <?php
if (isset($_GET['nopol'])) {
    $nopol = $_GET['nopol'];

    // Cek apakah mobil tersedia dan tidak terhubung dengan transaksi apapun
    $sql_check = "SELECT nopol FROM tbl_mobil 
                  WHERE nopol = '$nopol' AND status = 'tersedia' 
                  AND NOT EXISTS (SELECT nopol FROM tbl_transaksi WHERE nopol = '$nopol')";
    
    $query_check = mysqli_query($koneksi, $sql_check);
    
    if (mysqli_num_rows($query_check) > 0) {
        // Update kolom deleted_at untuk melakukan soft delete
        $sql_delete = "UPDATE tbl_mobil SET deleted_at = NOW() WHERE nopol = '$nopol'";
        $query_delete = mysqli_query($koneksi, $sql_delete);

        if ($query_delete) {
            echo "<script>alert('Data mobil berhasil dihapus secara soft delete'); window.location.href='tb_mobil.php';</script>";
        } else {
            echo "<script>alert('Gagal melakukan soft delete pada mobil: " . mysqli_error($koneksi) . "');</script>";
        }
    } else {
        echo "<script>alert('Mobil tidak bisa dihapus karena masih terhubung dengan transaksi atau tidak tersedia.');</script>";
    }
}

if (isset($_GET["kembalikan"])) {
    $nopol = $_GET["kembalikan"];
    $sql_check = "SELECT nopol FROM tbl_mobil 
                  WHERE nopol = '$nopol' AND status = 'tersedia' 
                  AND NOT EXISTS (SELECT nopol FROM tbl_transaksi WHERE nopol = '$nopol')";
    
    $query_check = mysqli_query($koneksi, $sql_check);
    if (mysqli_num_rows($query_check) > 0) {
        $sql_update = "UPDATE tbl_mobil SET deleted_at = NULL WHERE nopol = '$nopol'";
        $query_update = mysqli_query($koneksi, $sql_update);
        if ($query_update) {
            echo "<script>alert('Mobil kembali ke database'); window.location.href='tb_mobil.php';</script>";
        } else {
            echo "<script>alert('Gagal kembalikan mobil: " . mysqli_error($koneksi) . "');</script>";
        }
    } else {
        echo "<script>alert('Mobil tidak tersedia'); window.location.href='tb_mobil.php';</script>";
    }
}
?>

                                                        <!-- Modal Tambah Mobil -->
                                                        <div class="modal fade" id="tambahMobilModal" tabindex="-1"
                                                            role="dialog" aria-labelledby="tambahMobilModalLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="tambahMobilModalLabel">Tambah Mobil</h5>
                                                                        <button type="button" class="close"
                                                                            data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <form method="POST"
                                                                            enctype="multipart/form-data">
                                                                            <div class="form-group">
                                                                                <input type="text" name="nopol"
                                                                                    class="form-control form-control-user"
                                                                                    id="nopol"
                                                                                    placeholder="Masukkan Nomor Polisi">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="text" name="brand"
                                                                                    class="form-control form-control-user"
                                                                                    id="brand"
                                                                                    placeholder="Masukkan brand">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="text" name="type"
                                                                                    class="form-control form-control-user"
                                                                                    id="type"
                                                                                    placeholder="Masukkan Type Mobil">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="number" name="tahun"
                                                                                    class="form-control form-control-user"
                                                                                    id="tahun"
                                                                                    placeholder="Masukkan Tahun keluaran">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="number" name="harga"
                                                                                    class="form-control form-control-user"
                                                                                    id="harga"
                                                                                    placeholder="Masukkan Harga sewa">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="file" name="foto"
                                                                                    class="form-control">
                                                                            </div>
                                                                            <button type="submit" name="submit"
                                                                                class="btn btn-primary btn-user btn-block">Input</button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <?php
                                                            if (isset($_POST['submit'])) {
                                                                include 'koneksi.php';

                                                                // Mengambil nilai dari form
                                                                $nopol = $_POST['nopol'];
                                                                $brand = $_POST['brand'];
                                                                $type = $_POST['type'];
                                                                $tahun = $_POST['tahun'];
                                                                $harga = $_POST['harga'];

                                                                // Mengambil informasi gambar
                                                                $foto = $_FILES['foto']['name'];
                                                                $target_dir_gambar = "img/";
                                                                $target_file_gambar = $target_dir_gambar . basename($foto);

                                                                // Pindahkan gambar yang di-upload ke folder target
                                                                if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file_gambar)) {
                                                                    // Simpan data ke database
                                                                    $sql = "INSERT INTO tbl_mobil VALUES ('$nopol', '$brand', '$type', '$tahun', '$harga', '$target_file_gambar', 'tersedia')";
                                                                    $query = mysqli_query($koneksi, $sql);

                                                                    if ($query) {
                                                                        echo "<script>alert('Data Mobil berhasil diinput'); window.location.href='tb_mobil.php';</script>";
                                                                    } else {
                                                                        echo "<script>alert('Gagal menginput data Mobil');</script>";
                                                                    }
                                                                }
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