<?php
include "../../../koneksi.php";
if (isset($_POST['tombolubah'])) {
    $nis = $_POST['nis'];
    $namasiswa = $_POST['namasiswa'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['hp'];

    $sql = "UPDATE tbl_siswa SET nis = '$nis', namasiswa = '$namasiswa', kelas = '$kelas', alamat = '$alamat', hp = '$hp'
            WHERE nis = '$nis'";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>alert('Data berhasil di Ubah!'); window.location.href='../../index.php?page=siswa';</script>";
    } else {
        echo "<script>alert('Data gagal di Ubah!'); window.location.href='../../index.php?page=siswa';</script>";
    }   
}

?>