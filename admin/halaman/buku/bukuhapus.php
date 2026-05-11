<?php

include "../../../koneksi.php";

$idbuku = $_GET['idbuku'];

$query = "DELETE from tbl_buku WHERE idbuku = $idbuku"; 
$run  = mysqli_query($conn, $query);

if ($run) {
        echo "<script>alert('Data Berhasil di Hapus!');</script>";
        header('Location: ../../index.php?page=buku');
    } else {
        echo "<script>alert('Data Gagal di Hapus!');</script>";
        header('Location: ../../index.php?page=buku');
    }   

?>