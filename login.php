<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
    "SELECT * FROM users WHERE email='$email'");

    $data = mysqli_fetch_assoc($query);

    if($data){

        if(password_verify($password, $data['password'])){

            $_SESSION['login'] = true;
            $_SESSION['id'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['role'] = $data['role'];

            if($data['role'] == 'admin'){

                header("Location: dashboard_admin.php");

            } else {

                header("Location: dashboard_user.php");

            }

        } else {

            echo "
            <script>
                alert('Password salah!');
            </script>
            ";

        }

    } else {

        echo "
        <script>
            alert('Email tidak ditemukan!');
        </script>
        ";

    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
    href="assets/css/style.css">

</head>

<body class="bg-body-tertiary">

<div class="container">

    <div class="row justify-content-center align-items-center min-vh-100">

        <div class="col-md-7 col-lg-5">

            <div class="card border-0 shadow-lg rounded-5 overflow-hidden">

                <div class="bg-dark bg-gradient text-white text-center p-5">

                    <div class="mb-3">

                        <div class="bg-white text-dark rounded-circle d-inline-flex justify-content-center align-items-center shadow"
                        style="width:90px; height:90px;">

                            <i class="bi bi-person-lock fs-1"></i>

                        </div>

                    </div>

                    <h2 class="fw-bold">

                    Selamat Datang

                    </h2>

                    <p class="opacity-75 mb-0">
                        Login ke sistem pendaftaran ekstrakurikuler
                    </p>

                </div>

                <div class="card-body p-5">

                    <form method="POST">

                        <div class="mb-4">

                            <label class="form-label fw-semibold">
                                Email
                            </label>

                            <div class="input-group">

                                <span class="input-group-text rounded-start-pill bg-white">
                                    <i class="bi bi-envelope-fill"></i>
                                </span>

                                <input type="email"
                                name="email"
                                class="form-control rounded-end-pill py-2"
                                placeholder="Masukkan email"
                                required>

                            </div>

                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold">

                                Password

                            </label>

                            <div class="input-group">

                                <span class="input-group-text rounded-start-pill bg-white">
                                    <i class="bi bi-lock-fill"></i>
                                </span>

                                <input type="password"
                                name="password"
                                class="form-control rounded-end-pill py-2"
                                placeholder="Masukkan password"
                                required>

                            </div>

                        </div>

                        <button type="submit"
                        name="login"
                        class="btn btn-dark bg-gradient w-100 rounded-pill py-3 fw-semibold shadow-sm">
                            Login Sekarang
                        </button>

                    </form>

                    <div class="text-center mt-4">

                        <p class="mb-2">
                            Belum punya akun?
                            <a href="register.php"
                            class="fw-semibold text-decoration-none">
                                Registrasi
                            </a>

                        </p>

                        <a href="index.php"
                        class="text-muted text-decoration-none small">
                            ← Kembali ke halaman utama
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>