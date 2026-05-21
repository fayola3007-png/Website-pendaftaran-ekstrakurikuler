<?php
session_start();
include 'koneksi.php';

if($_SESSION['role'] != 'admin'){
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

    <title>Dashboard Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <link rel="stylesheet"
    href="assets/css/style.css">

</head>

<body class="bg-body-tertiary">

<div class="d-flex">

    <div class="bg-dark text-white p-4 shadow-lg"
    style="width:280px; min-height:100vh;">

        <div class="text-center mb-5">

            <div class="bg-white text-dark rounded-circle d-inline-flex justify-content-center align-items-center mb-3"
            style="width:85px; height:85px;">
                <i class="bi bi-person-workspace fs-1"></i>
            </div>

            <h3 class="fw-bold">
                Admin Panel
            </h3>

            <p class="opacity-75 small">
                Sistem Ekstrakurikuler
            </p>

        </div>

        <div class="d-grid gap-3">

            <a href="dashboard_admin.php"
            class="btn btn-light rounded-pill text-start fw-semibold">

                <i class="bi bi-house-door-fill me-2"></i>
                Dashboard
            </a>

            <a href="tambah.php"
            class="btn btn-warning rounded-pill text-start fw-semibold">
                <i class="bi bi-plus-circle-fill me-2"></i>
                Tambah Data
            </a>

            <a href="logout.php"
            class="btn btn-danger rounded-pill text-start fw-semibold">
                <i class="bi bi-box-arrow-right me-2"></i>
                Logout
            </a>

        </div>

    </div>

    <div class="w-100 p-4">

        <div class="card border-0 shadow-sm rounded-5 mb-4">

            <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap">

                <div>

                    <h2 class="fw-bold mb-1">
                        Dashboard Admin
                    </h2>

                    <p class="text-muted mb-0">
                        Kelola data ekstrakurikuler dengan mudah
                    </p>

                </div>
            </div>

        </div>

        <div class="card border-0 shadow-sm rounded-5">

            <div class="card-body p-4">

                <div class="table-responsive">

                    <table class="table align-middle table-hover">

                        <thead class="table-dark">

                            <tr>

                                <th>No</th>
                                <th>Nama</th>
                                <th>Deskripsi</th>
                                <th>Gambar</th>
                                <th class="text-center">
                                    Aksi
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php
                        $no=1;
                        while($d=mysqli_fetch_array($data)):
                        ?>

                            <tr>

                                <td class="fw-semibold">
                                    <?= $no++; ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= $d['nama_ekstra']; ?>
                                </td>

                                <td style="max-width:300px;">

                                    <?= $d['deskripsi']; ?>

                                </td>

                                <td>

                                    <img src="uploads/<?= $d['gambar']; ?>"
                                    class="rounded-4 shadow-sm"
                                    width="110"
                                    height="80"
                                    style="object-fit:cover;">

                                </td>

                                <td class="text-center">

                                    <a href="edit.php?id=<?= $d['id']; ?>"
                                    class="btn btn-warning btn-sm rounded-pill px-3">
                                        <i class="bi bi-pencil-fill"></i>
                                        Edit
                                    </a>
                                    <a href="hapus.php?id=<?= $d['id']; ?>"
                                    class="btn btn-danger btn-sm rounded-pill px-3"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">

                                        <i class="bi bi-trash-fill"></i>

                                        Hapus

                                    </a>

                                </td>

                            </tr>

                        <?php endwhile; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>