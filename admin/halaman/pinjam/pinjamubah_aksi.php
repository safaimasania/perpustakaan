<?php
include '../../../koneksi.php';
if (isset($_POST['TombolUbah'])) {
    $idpinjam = isset($_POST['idpinjam']) ? (int) $_POST['idpinjam'] : 0;
    $petugas = isset($_POST['idpetugas']) ? (int) $_POST['idpetugas'] : 0;
    $siswa = isset($_POST['idsiswa']) ? (int) $_POST['idsiswa'] : 0;
    $buku = isset($_POST['idbuku']) ? (int) $_POST['idbuku'] : 0;

    $sql = "UPDATE tbl_peminjam SET idpetugas = '$petugas', idsiswa = '$siswa', idbuku = '$buku' WHERE idpinjam = '$idpinjam'";
    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>alert('Data berhasil diubah!'); window.location='../../index.php?page=pinjam';</script>";
    } else {
        echo "<script>alert('Data gagal diubah!'); window.location='../../index.php?page=pinjamubah&idpinjam=$idpinjam';</script>";
    }
}
?>