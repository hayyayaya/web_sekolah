<?php
include "../koneksi.php";
$kode_mapel = $_POST['kode_mapel'];
$nama = $_POST['nama'];
$query = mysqli_query($koneksi,"INSERT INTO mapel (kode_mapel,nama) VALUES ('$kode_mapel','$nama')");
if($query){
    header('location:index.php');
    exit;
}else{
    echo "Gagal menyimpan: " . mysqli_error($koneksi);
}
?>