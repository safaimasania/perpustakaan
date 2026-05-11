<?php
include "../../../koneksi.php";
if (isset($_POST['Tombolubah'])) {
    $idpetugas = $_POST['idpetugas'];
    $namapetugas = $_POST['namapetugas'];
    $username = $_POST['username'];
    $hp = $_POST['hp'];

    $sql = "UPDATE tbl_petugas SET idpetugas = '$idpetugas', namapetugas = '$namapetugas', username = '$username', hp = '$hp'
            WHERE idpetugas = '$idpetugas'";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>alert('Data berhasil di Ubah!'); window.location.href='../../index.php?page=petugas';</script>";
    } else {
        echo "<script>alert('Data gagal di Ubah!'); window.location.href='../../index.php?page=petugas';</script>";
    }   
}

?>