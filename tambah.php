<?php
session_start();
include 'koneksi.php';

if(isset($_POST['submit'])){

    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $link = $_POST['link'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, 'uploads/'.$gambar);

    mysqli_query($conn,
    "INSERT INTO ekstrakurikuler
    VALUES(
    NULL,
    '$nama',
    '$deskripsi',
    '$link',
    '$gambar'
    )");

    echo "
    <script>
    alert('Data berhasil ditambahkan');
    window.location='dashboard_admin.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Tambah Data</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body class="p-5">

<div class="container">

<h2>Tambah Ekstrakurikuler</h2>

<form method="POST" enctype="multipart/form-data">

<input type="text"
name="nama"
class="form-control mb-3"
placeholder="Nama Ekstrakurikuler"
required>

<textarea
name="deskripsi"
class="form-control mb-3"
placeholder="Deskripsi"
required></textarea>

<input type="text"
name="link"
class="form-control mb-3"
placeholder="Link Google Form"
required>

<input type="file"
name="gambar"
class="form-control mb-3"
required>

<button class="btn btn-primary"
name="submit">
Tambah
</button>

</form>

</div>

</body>
</html>