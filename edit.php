<?php
session_start();
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,
"SELECT * FROM ekstrakurikuler WHERE id='$id'");

$d = mysqli_fetch_assoc($data);

if(isset($_POST['submit'])){

    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $link = $_POST['link'];

    mysqli_query($conn,
    "UPDATE ekstrakurikuler SET
    nama_ekstra='$nama',
    deskripsi='$deskripsi',
    link_gform='$link'
    WHERE id='$id'");

    echo "
    <script>
    alert('Data berhasil diupdate');
    window.location='dashboard_admin.php';
    </script>";
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Data</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body class="p-5">

<div class="container">

<h2>Edit Data</h2>

<form method="POST">

<input type="text"
name="nama"
class="form-control mb-3"
value="<?= $d['nama_ekstra']; ?>">

<textarea
name="deskripsi"
class="form-control mb-3"><?= $d['deskripsi']; ?></textarea>

<input type="text"
name="link"
class="form-control mb-3"
value="<?= $d['link_gform']; ?>">

<button class="btn btn-warning"
name="submit">
Update
</button>

</form>

</div>

</body>
</html>