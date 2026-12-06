<?php
include "../koneksi.php";
if (isset($_POST['update'])) {
    $id_mapel = $_POST['id_mapel'];
    $kode_mapel = $_POST['kode_mapel'];
    $nama = $_POST['nama'];

    $query = mysqli_query($koneksi, "UPDATE mapel SET
        kode_mapel='$kode_mapel',
        nama='$nama'
        WHERE id_mapel='$id_mapel'
    ");
    if ($query) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal mengubah data: " . mysqli_error($koneksi);
    }
}
?>