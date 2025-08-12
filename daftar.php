<?php
    if (isset($_POST['submit'])) {
    include 'koneksi.php';
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $telp = $_POST['telp'];
    $alamat = $_POST['alamat'];
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    $hash = password_hash($pass, PASSWORD_DEFAULT);


    $sql = "INSERT INTO tbl_member VALUES ( '$nik', '$nama', '$jk', '$telp', '$alamat', '$user', '$hash' )";
    $query = mysqli_query($koneksi, $sql);
    if ($query) {
        echo "<script>alert('Registrasi Berhasil.'); window.location.href='login.php';</script>";
    } else {
        header('Location: daftar.php');
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta http-equiv="x-ua-compatible" content="ie=edge" />
    <title>Daftar Rental Pin</title>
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
                            <div class="col-lg-12">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Daftar</h1>
                                    </div>
                                    <form class="user" method="POST">
                                        <div class="row">
                                            <div class="form-group mb-3 col-6 ">
                                                <input type="text" name="nik" class="form-control form-control-user"
                                                    id="exampleInputEmail" aria-describedby="emailHelp" required
                                                    placeholder="Masukkan nik..." />
                                            </div>
                                            <div class="form-group  col-6">
                                                <input type="text" name="nama" class="form-control form-control-user"
                                                    id="exampleInputUsername" aria-describedby="emailHelp" required
                                                    placeholder="Masukkan nama..." />
                                            </div>
                                            <div class="form-group mb-3 col-6">
                                                <select name="jk" class="form-control rounded-select" required
                                                    id="exampleInputUsername" aria-describedby="emailHelp">
                                                    <option value="" selected>Pilih Jenis Kelamin</option>
                                                    <option value="L">Laki-laki</option>
                                                    <option value="P">Perempuan</option>
                                                </select>
                                            </div>
                                            <div class="form-group  col-6">
                                                <input type="number" name="telp" class="form-control form-control-user"
                                                    id="exampleInputUsername" aria-describedby="emailHelp" required
                                                    placeholder="Masukkan Nomor Telepon..." />
                                            </div>
                                        </div>

                                        <div class="form-group mb-3">
                                            <input type="text-area" name="alamat" class="form-control form-control-user"
                                                id="exampleInputPassword" placeholder="Masukkan Alamat"
                                                required></input>
                                        </div>
                                        <div class="form-group mb-3">
                                            <input type="text" name="user" class="form-control form-control-user"
                                                id="exampleInputPassword" placeholder="Masukkan Username"
                                                required></input>
                                        </div>

                                        <div class="form-group mb-3">
                                            <input type="password" name="pass" class="form-control form-control-user"
                                                id="exampleInputPassword" placeholder="Masukkan Password"
                                                required></input>
                                        </div>

                                        <div class="form-group mb-3">

                                        </div>
                                        <button name="submit"
                                            class="btn btn-primary btn-block fa-lg gradient-custom-2 mb-3"
                                            type="submit">Daftar</button>

                                        <hr />
                                    </form>
                                    <div class="text-center">
                                        <a class="small" href="login.php">Sudah punya akun? Login</a>
                                    </div>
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