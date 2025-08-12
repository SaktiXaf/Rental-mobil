<?php
session_start();

if ($_SESSION['lvl'] == "admin") {	

// ############## INI ADALAH HALAMAN YANG DITAMPILKAN JIKA LOGIN BERHASIL ##########################
$lvl = $_SESSION['lvl'];
$user = $_SESSION['user'];

?>

<?php
}
else {
	// ############## INI ADALAH HALAMAN JIKA GAGAL DAN DIARAHKAN KE HALAMAN LOGIN ####################
	echo "<script> alert('HALAMAN INI HANYA UNTUK ADMIN');window.location.href='login.php';</script>";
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
                    <span>Tabel</span>
                </a>
                <div id="collapseUtilities" class="collapse" aria-labelledby="headingUtilities"
                    data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Tabel:</h6>
                        <a class="collapse-item " href="tb_petugas.php">Tabel Petugas</a>
                        <a class="collapse-item active" href="tb_pengguna.php">Tabel Pengguna</a>
                        <a class="collapse-item " href="laporan.php">Laporan</a>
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
                        <li class="nav-item dropdown no-arrow mx-1">


                        </li>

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
                                                    <h1 class="h4 text-gray-900 mb-4">Pengguna</h1>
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
                                                        $total_member_query = "SELECT COUNT(*) as total FROM tbl_member";
                                                        $total_member_result = mysqli_query($koneksi, $total_member_query);
                                                        $total_member_row = mysqli_fetch_assoc($total_member_result);
                                                        $total_member = $total_member_row['total'];

                                                        // Hitung total halaman
                                                        $total_pages = ceil($total_member / $limit);

                                                        // Query untuk mengambil data buku dengan LIMIT dan OFFSET
                                                        $data = mysqli_query($koneksi, "SELECT * FROM tbl_member LIMIT $limit OFFSET $offset");
                                                        ?>

                                                    <div class="container mt-4">
                                                        <table class="table table-bordered table-hover" id="dataTable"
                                                            width="100%" cellspacing="0">
                                                            <thead class="thead-dark">
                                                                <tr>
                                                                    <th>NO</th>
                                                                    <th>Nik</th>
                                                                    <th>Nama</th>
                                                                    <th>Jenis Kelamin</th>
                                                                    <th>No Telepon</th>
                                                                    <th>Alamat</th>
                                                                    <th>Username</th>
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
                                                                    <td><?php echo $d['nik']; ?></td>
                                                                    <td><?php echo $d['nama']; ?></td>
                                                                    <td><?php echo $d['jk']; ?></td>
                                                                    <td><?php echo $d['telp']; ?></td>
                                                                    <td><?php echo $d['alamat']; ?></td>
                                                                    <td><?php echo $d['user']; ?></td>
                                                                    <td class="d-flex flex-column justify-content-center align-items-center"
                                                                        style="width: auto;">
                                                                        <a href="hapus.php?nik=<?php echo $d['nik']; ?>"
                                                                            class="btn btn-danger"
                                                                            style="min-width: 80px;">HAPUS</a>
                                                                    </td>

                                                                </tr>
                                                                <?php } ?>
                                                            </tbody>
                                                        </table>


                                                        <!-- Modal Tambah Mobil -->
                                                        <div class="modal fade" id="tambahMobilModal" tabindex="-1"
                                                            role="dialog" aria-labelledby="tambahMobilModalLabel"
                                                            aria-hidden="true">
                                                            <div class="modal-dialog" role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title"
                                                                            id="tambahMobilModalLabel">
                                                                            Tambah User
                                                                        </h5>
                                                                        <button type="button" class="close"
                                                                            data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <form method="POST"
                                                                            enctype="multipart/form-data">
                                                                            <div class="form-group">
                                                                                <input type="number" name="nik"
                                                                                    class="form-control form-control-user"
                                                                                    id="user"
                                                                                    placeholder="Masukkan Nik">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="text" name="nama"
                                                                                    class="form-control form-control-user"
                                                                                    id="user"
                                                                                    placeholder="Masukkan Nama">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <select name="jk"
                                                                                    class="form-control rounded-select"
                                                                                    id="">
                                                                                    <option value="" selected>Pilih
                                                                                        Jenis Kelamin</option>
                                                                                    <option value="L">Laki-Laki
                                                                                    </option>
                                                                                    <option value="P">Perempuan
                                                                                    </option>
                                                                                </select>
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="number" name="telp"
                                                                                    class="form-control form-control-user"
                                                                                    id="user"
                                                                                    placeholder="Masukkan Nomor telepon">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="text" name="alamat"
                                                                                    class="form-control form-control-user"
                                                                                    id="user"
                                                                                    placeholder="Masukkan Alamat">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="text" name="user"
                                                                                    class="form-control form-control-user"
                                                                                    id="user"
                                                                                    placeholder="Masukkan Username">
                                                                            </div>
                                                                            <div class="form-group">
                                                                                <input type="password" name="pass"
                                                                                    class="form-control form-control-user"
                                                                                    id="pass"
                                                                                    placeholder="Masukkan Password">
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
                                                                $nik = $_POST['nik'];
                                                                $nama = $_POST['nama'];
                                                                $jk = $_POST['jk'];
                                                                $telp = $_POST['telp'];
                                                                $alamat = $_POST['alamat'];
                                                                $user = $_POST['user'];
                                                                $pass = $_POST['pass'];

                                                                // Enkripsi password menggunakan password_hash
                                                                $hashedPassword = password_hash($pass, PASSWORD_BCRYPT);

                                                                // Simpan data ke database dengan password yang sudah di-hash
                                                                $sql = "INSERT INTO tbl_member VALUES ($nik, '$nama', '$jk', '$telp', '$alamat', '$user', '$hashedPassword')";
                                                                $query = mysqli_query($koneksi, $sql);

                                                                if ($query) {
                                                                    echo "<script>alert('Data user berhasil diinput'); window.location.href='tb_pengguna.php';</script>";
                                                                } else {
                                                                    echo "<script>alert('Gagal menginput data user');</script>";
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