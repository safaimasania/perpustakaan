<?php

include "../../../koneksi.php";

$nis =$_GET['nis'];

$query = "DELETE from tbl_siswa WHERE nis = '$nis'";
$run = mysqli_query($conn, $query);

if ($run) {
        echo "<script>alert('Data Berhasil dihapus');</script>";
        header ("Location: ../../index.php?page=siswa");
     } else {
        echo "<script>alert('Data Gagal dihapus');</script>";
        header ("Location: ../../index.php?page=siswa");
     }
    
?>