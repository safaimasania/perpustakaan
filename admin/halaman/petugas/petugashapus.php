<?php

include "../../../koneksi.php";

$idpetugas =$_GET['idpetugas'];

$query = "DELETE from tbl_petugas WHERE idpetugas = '$idpetugas'";
$run = mysqli_query($conn, $query);

if ($run) {
        echo "<script>alert('Data Berhasil dihapus');</script>";
        header ("Location: ../../index.php?page=petugas");
     } else {
        echo "<script>alert('Data Gagal dihapus');</script>";
        header ("Location: ../../index.php?page=petugas");
     }
    
?>