<?php
include "../koneksi.php";
$nip = $_POST['nip'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$query = mysqli_query($koneksi,"INSERT INTO guru (nip,nama,alamat) VALUES ('$nip','$nama','$alamat')");

if($query){
    header('location:index.php');
    exit;
}else{
    echo "Error: " . mysqli_error($koneksi);
}
?>