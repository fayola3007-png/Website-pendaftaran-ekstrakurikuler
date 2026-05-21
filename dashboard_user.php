<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['login'])){
    header("Location: login.php");
}

$data = mysqli_query($conn,
"SELECT * FROM ekstrakurikuler");
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Dashboard User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
    href="assets/css/style.css">

</head>

<body class="bg-body-tertiary">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark bg-gradient shadow-sm py-3">

    <div class="container">

        <a class="navbar-brand fw-bold fs-4"
        href="dashboard_user.php">

            <i class="bi bi-mortarboard-fill me-2"></i>

            Ekstrakurikuler

        </a>

        <div class="ms-auto">

            <a href="logout.php"
            class="btn btn-danger rounded-pill px-4 fw-semibold">

                <i class="bi bi-box-arrow-right me-1"></i>

                Logout

            </a>

        </div>

    </div>

</nav>

<div class="container py-5">

    <div class="card border-0 shadow-sm rounded-5 mb-5">

        <div class="card-body p-5">

            <div class="row align-items-center">

                <div class="col-lg-8">

                    <span class="badge bg-primary rounded-pill px-3 py-2 mb-3">

                        Dashboard User

                    </span>

                    <h2 class="fw-bold mb-3">

                        Selamat Datang,
                        <?= $_SESSION['nama']; ?> 👋

                    </h2>

                    <p class="text-muted mb-0">

                        Temukan ekstrakurikuler terbaik sesuai
                        minat dan bakatmu.

                    </p>

                </div>

                <div class="col-lg-4 text-center mt-4 mt-lg-0">

                    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                    class="img-fluid"
                    style="max-width:180px;">

                </div>

            </div>

        </div>

    </div>

    <div class="row justify-content-center mb-5">

        <div class="col-lg-6">

            <div class="input-group shadow-sm">

                <span class="input-group-text bg-white border-0 rounded-start-pill px-4">

                    <i class="bi bi-search"></i>

                </span>

                <input type="text"
                id="searchInput"
                class="form-control border-0 rounded-end-pill py-3"
                placeholder="Cari ekstrakurikuler...">

            </div>

        </div>

    </div>

    <div class="row g-4"
    id="ekstraContainer">

        <?php while($d = mysqli_fetch_array($data)) : ?>

        <div class="col-md-6 col-lg-4 extra-card">

            <div class="card border-0 shadow-sm rounded-5 h-100 overflow-hidden">

                <img src="uploads/<?= $d['gambar']; ?>"
                class="card-img-top"
                style="height:230px; object-fit:cover;">

                <div class="card-body p-4 d-flex flex-column">

                    <div class="mb-3">

                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">

                            Ekstrakurikuler

                        </span>

                    </div>

                    <h4 class="fw-bold">

                        <?= $d['nama_ekstra']; ?>

                    </h4>

                    <p class="text-muted mt-3 flex-grow-1">

                        <?= $d['deskripsi']; ?>

                    </p>

                    <a href="<?= $d['link_gform']; ?>"
                    target="_blank"
                    class="btn btn-dark bg-gradient rounded-pill w-100 py-2 fw-semibold mt-3">

                        <i class="bi bi-box-arrow-up-right me-1"></i>

                        Daftar Sekarang

                    </a>

                </div>

            </div>

        </div>

        <?php endwhile; ?>

    </div>

</div>

<footer class="bg-dark text-white text-center py-4 mt-5">

    <div class="container">

        <p class="mb-1 fw-semibold">
            © 2026 Sistem Pendaftaran Ekstrakurikuler
        </p>

        <small class="opacity-75">
            Dashboard User
        </small>

    </div>

</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/script.js"></script>

</body>
</html>