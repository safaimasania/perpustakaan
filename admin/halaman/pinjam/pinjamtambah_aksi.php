<?php
include '../../../koneksi.php';
if (isset($_POST['TombolTambah'])) {
    $petugas = $_POST['petugas'];
    $siswa = $_POST['idsiswa'];
    $buku = $_POST['idbuku'];


    $sql = "INSERT INTO tbl_peminjam (idpetugas, idsiswa, idbuku)
    VALUE ('$petugas', '$siswa', '$buku')";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>alert('Data berhasil disimpan!');</script>";
        header('Location: ../../index.php?page=pinjam');
    } else {
        echo "<script>alert('Data gagal disimpan!');</script>";
        header('Location: ../../index.php?page=pinjamtambah');
    }   
}

?>