<?php
session_start();
if($_SESSION['status']<>"sukses"){
    header('location:logout.php');
    exit;
}
include "../nav.html";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mapel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">

    <h2>Tambah Mapel</h2>

    <form action="simpan.php" method="post">

        <label>Kode Mapel</label>
        <input type="text" name="kode_mapel" class="form-control" maxlength="1" required>
        <br>

        <label>Nama Mapel</label>
        <input type="text" name="nama" class="form-control" required>
        <br>

        <button type="submit" class="btn btn-primary">
            Simpan
        </button>

        <a href="index.php" class="btn btn-secondary"
        onclick="return confirm('Apakah Anda Yakin Ingin Kembali?')">
            Kembali
        </a>

    </form>
</div>
</body>
</html>