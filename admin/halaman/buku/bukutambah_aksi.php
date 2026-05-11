<?php
include "../../../koneksi.php";

if (isset($_POST['tomboltambah'])) {

    $idbuku = $_POST['idbuku'];
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];

    $sql = "INSERT INTO tbl_buku (idbuku, judul, pengarang, penerbit)
            VALUES ('$idbuku', '$judul', '$pengarang', '$penerbit')";

    $query = mysqli_query($conn, $sql);

    if ($query) {
        header('Location: ../../index.php?page=buku&pesan=berhasil');
        exit;
    } else {
        echo "ERROR: " . mysqli_error($conn);
    }
}
?>