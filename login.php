<?php


include 'koneksi.php';
session_start(); // Pastikan sesi dimulai di awal skrip

if (isset($_POST['login'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];

    // Periksa apakah user dan pass tidak kosong
    if (!empty($user) && !empty($pass)) {
        // Cek login untuk admin dan petugas
        $query = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE user='$user'");
        $data = mysqli_fetch_array($query);
        $cekdata = mysqli_num_rows($query);

        if ($cekdata > 0) {
            $hash = $data['pass'];
            // Cek password yang di-hash
            if (password_verify($pass, $hash)) {
                // Set sesi dan arahkan pengguna berdasarkan level
                $_SESSION['lvl'] = $data['lvl'];
                $_SESSION['user'] = $data['user'];
                $_SESSION['id_user'] = $data['id_user'];

                if ($data['lvl'] == "admin") {
                    header('location:dasbor.php');
                } elseif ($data['lvl'] == "petugas") {
                    header('location:./petugas/dasbor.php');
                } else {
                    echo "<script>alert('Login gagal: role tidak ditemukan');</script>";
                }
            } else {
                echo "<script>alert('Login gagal: password tidak sesuai');</script>";
            }
        } 
        
        else {
            // Jika login admin/petugas gagal, cek login untuk user di tbl_member
            $query_member = mysqli_query($koneksi, "SELECT * FROM tbl_member WHERE user='$user'");
            $data_member = mysqli_fetch_array($query_member);
            $cekdata_member = mysqli_num_rows($query_member);

            if ($cekdata_member > 0) {
                $hash_member = $data_member['pass'];
                // Cek password yang di-hash
                if (password_verify($pass, $hash_member)) {
                    // Set sesi dan arahkan pengguna ke dashboard user
                    $_SESSION['user'] = $data_member['user'];
                    $_SESSION['nik'] = $data_member['nik'];

                    header('location:./user/dasbor.php');
                } else {
                    echo "<script>alert('Login gagal: password tidak sesuai');</script>";
                }
            } else {
                echo "<script>alert('Login gagal: username tidak ditemukan');</script>";
            }
        }
    } else {
        echo "<script>alert('Harap isi Username dan Password');</script>";
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Login Rental Pin</title>
    <!-- MDB icon -->
    <link rel="icon" href="img/mdb-favicon.ico" type="image/x-icon" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.2/css/all.css" />
    <!-- Google Fonts Roboto -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" />
    <!-- MDB -->
    <link rel="stylesheet" href="css/bootstrap-login-form.min.css" />

</head>

<body>
    <!-- Start your project here-->

    <style>
    .gradient-custom-2 {
        /* fallback for old browsers */
        background: #fccb90;

        /* Chrome 10-25, Safari 5.1-6 */
        background: -webkit-linear-gradient(to right, #001F3F, #3A6D8C);

        /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */
        background: linear-gradient(to right, #001F3F, #3A6D8C);
    }

    @media (min-width: 768px) {
        .gradient-form {
            height: 100vh !important;
        }
    }

    @media (min-width: 769px) {
        .gradient-custom-2 {
            border-top-right-radius: .3rem;
            border-bottom-right-radius: .3rem;
        }
    }
    </style>
    <section class="h-100 gradient-form"
        style="background:linear-gradient(to left, #001121, #001F3F, #3A6D8C, #6a9ab0);">
        <div class="container py-5 h-100">
            <div class="row d-flex justify-content-center align-items-center h-100">
                <div class="col-xl-10">
                    <div class="card rounded-3 text-black">
                        <div class="row g-0">
                            <div class="col-lg-6">
                                <div class="card-body p-md-5 mx-md-4">

                                    <div class="text-center">

                                        <h4 class="mt-1 mb-5 pb-1">Login </h4>
                                    </div>

                                    <form method="post">
                                        <p>Silahkan login dengan akun anda</p>

                                        <div class="form-outline mb-4">
                                            <input type="text" name="user" id="form2Example11" class="form-control"
                                                placeholder="Masukkan Username" />
                                            <label class="form-label" for="form2Example11">Username</label>
                                        </div>

                                        <div class="form-outline mb-4">
                                            <input type="password" name="pass" id="form2Example22"
                                                class="form-control" />
                                            <label class="form-label" for="form2Example22">Password</label>
                                        </div>

                                        <div class="text-center pt-1 mb-5 pb-1">
                                            <button name="login"
                                                class="btn btn-primary btn-block fa-lg gradient-custom-2 mb-3"
                                                type="submit">Log in</button>

                                        </div>



                                    </form>
                                    <div class="d-flex align-items-center justify-content-center pb-4">
                                        <p class="mb-0 me-2">Belum Punya akun?</p>
                                        <a href="daftar.php" class="btn btn-primary btn-hover">Daftar
                                            sekarang</a>
                                    </div>

                                </div>
                            </div>
                            <div class="col-lg-6 d-flex align-items-center gradient-custom-2">
                                <div class="text-white px-3 py-4 p-md-5 mx-md-4">
                                    <h4 class="mb-4">Selamat datang di Rental Pin</h4>
                                    <p class="small mb-0">Siap untuk menjelajahi jalanan dengan kendaraan impian Anda?
                                        Masuklah ke akun Anda dan temukan pengalaman rental mobil yang mudah dan
                                        menyenangkan!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End your project here-->

    <!-- MDB -->
    <script type="text/javascript" src="js/mdb.min.js"></script>
    <!-- Custom scripts -->
    <script type="text/javascript"></script>
</body>

</html>