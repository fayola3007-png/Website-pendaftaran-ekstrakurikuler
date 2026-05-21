<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
    content="width=device-width, initial-scale=1.0">

    <title>Pendaftaran Ekstrakurikuler</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet"
    href="assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark bg-gradient shadow-sm fixed-top py-3">

    <div class="container">

        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center" href="#">
            <i class="bi bi-stars"></i>
            Ekstrakurikuler SMA TRUNODJOYO
        </a>

        <button class="navbar-toggler"
        type="button"
        data-bs-toggle="collapse"
        data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse"
        id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a class="nav-link active fw-semibold px-3"
                    href="#Hero">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link fw-semibold px-3"
                    href="#Tentang">
                        Tentang
                    </a>
                </li>

                <li class="nav-item me-lg-3">
                    <a class="nav-link fw-semibold px-3"
                    href="#">
                        Kegiatan
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<section id="Hero" class="bg-dark bg-gradient text-white">

    <div class="container">

        <div class="row align-items-center min-vh-100 py-5">

            <div class="col-lg-6">

                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill mb-4">
                    Platform Ekstrakurikuler Modern
                </span>

                <h1 class="display-3 fw-bold lh-sm mt-3">
                    Temukan Tempat
                    Untuk Mengembangkan
                    Bakat dan Passionmu
                </h1>

                <p class="lead text-light opacity-75 mt-4">
                    Ekstrakurikuler menjadi tempat terbaik bagi siswa untuk mengembangkan minat, bakat, dan potensi diri sekaligus menambah pengalaman serta relasi baru di lingkungan sekolah. Melalui berbagai pilihan kegiatan yang seru, kreatif, dan bermanfaat, siswa dapat belajar bekerja sama, meningkatkan kepercayaan diri, melatih kedisiplinan, hingga meraih prestasi sesuai bidang yang diminati. Dengan mengikuti ekstrakurikuler, masa sekolah tidak hanya terasa lebih menyenangkan, tetapi juga menjadi kesempatan untuk menemukan kemampuan terbaik dalam diri dan menciptakan banyak pengalaman berharga bersama teman-teman.
                </p>

                <div class="mt-4 d-flex flex-wrap gap-3">

                    <a href="register.php"
                    class="btn btn-warning btn-lg rounded-pill px-4 fw-semibold">
                        Mulai Sekarang
                    </a>

                    <a href="login.php"
                    class="btn btn-outline-light btn-lg rounded-pill px-4 fw-semibold">
                        Login
                    </a>

                </div>

                <div class="d-flex gap-5 mt-5 flex-wrap">
                    <div>
                        <h2 class="fw-bold mb-0">
                            6+
                        </h2>
                        <small class="text-light opacity-75">
                            Ekstrakurikuler
                        </small>
                    </div>

                    <div>
                        <h2 class="fw-bold mb-0">
                            100+
                        </h2>
                        <small class="text-light opacity-75">
                            Siswa Aktif
                        </small>
                    </div>

                    <div>
                        <h2 class="fw-bold mb-0">
                            Modern
                        </h2>
                        <small class="text-light opacity-75">
                            System
                        </small>

                    </div>

                </div>

            </div>

            <div class="col-lg-6 text-center mt-5 mt-lg-0">

                <img src="https://cdn-icons-png.flaticon.com/512/4207/4207253.png"
                class="img-fluid"
                style="max-width: 500px;">

            </div>

        </div>

    </div>

</section>

<section id="Tentang" class="py-5 bg-body-tertiary">

    <div class="container py-5">

        <div class="text-center mb-5">

            <span class="badge bg-primary bg-gradient rounded-pill px-4 py-2 fs-6 shadow-sm">

        Keunggulan Ekstrakurikuler

            </span>

            <h2 class="fw-bold display-4 mt-4">

                Kenapa Harus Bergabung?

            </h2>

            <p class="text-muted mt-3 mx-auto"
            style="max-width:750px; line-height:1.9;">

                Bergabung dengan ekstrakurikuler membantu siswa
                mengembangkan bakat, menambah pengalaman,
                memperluas pertemanan, serta melatih rasa percaya diri
                dan kerja sama melalui kegiatan yang aktif,
                kreatif, dan menyenangkan.

            </p>

        </div>

        <div class="row align-items-center g-5">


            <div class="col-lg-5 text-center">

                <img src="https://cdn-icons-png.flaticon.com/512/4207/4207253.png"
                class="img-fluid"
                style="max-width:420px;">

            </div>

            <div class="col-lg-7">

                <div class="card border-0 shadow-sm rounded-5 mb-4 overflow-hidden">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-start">

                            <div class="feature-circle bg-primary bg-gradient me-4 flex-shrink-0">

                                <i class="bi bi-stars"></i>

                            </div>

                            <div>

                                <h4 class="fw-bold mb-3">

                                    Komunitas Aktif

                                </h4>

                                <p class="text-muted mb-0"
                                style="line-height:1.8;">

                                    Bergabung bersama komunitas aktif
                                    yang mendukung pengembangan bakat,
                                    kreativitas, komunikasi, dan kerja
                                    sama tim secara positif.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="card border-0 bg-dark text-white shadow rounded-5 mb-4 overflow-hidden">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-start">

                            <div class="feature-circle bg-warning text-dark me-4 flex-shrink-0">

                                <i class="bi bi-trophy-fill"></i>

                            </div>

                            <div>

                                <h4 class="fw-bold mb-3">

                                    Prestasi & Pengalaman

                                </h4>

                                <p class="opacity-75 mb-0"
                                style="line-height:1.8;">

                                    Tingkatkan kemampuan dan raih
                                    berbagai pengalaman berharga
                                    melalui kegiatan kompetitif,
                                    event, dan aktivitas kreatif.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="card border-0 shadow-sm rounded-5 overflow-hidden">

                    <div class="card-body p-4">

                        <div class="d-flex align-items-start">

                            <div class="feature-circle bg-success bg-gradient me-4 flex-shrink-0">

                                <i class="bi bi-lightning-charge-fill"></i>

                            </div>

                            <div>

                                <h4 class="fw-bold mb-3">

                                    Sistem Modern

                                </h4>

                                <p class="text-muted mb-0"
                                style="line-height:1.8;">

                                    Platform modern dan responsif
                                    yang memudahkan siswa mengakses
                                    informasi ekstrakurikuler kapan saja
                                    dengan tampilan yang nyaman.

                                </p>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

<section class="bg-primary bg-gradient text-white py-5">

    <div class="container text-center py-4">

        <h2 class="fw-bold display-6 mb-4">
            Yuk Bergabung Sekarang!
        </h2>

        <p class="lead opacity-75 mb-4">

            Temukan ekstrakurikuler favoritmu dan mulai perjalanan
            untuk mengembangkan potensi terbaikmu.

        </p>

        <a href="register.php"
        class="btn btn-warning btn-lg rounded-pill px-5 fw-semibold shadow-sm">

            Daftar Sekarang

        </a>

    </div>

</section>

<footer class="bg-dark text-white text-center py-4">

    <div class="container">

        <p class="mb-1 fw-semibold">
            © 2026 Sistem Pendaftaran Ekstrakurikuler
        </p>
    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>